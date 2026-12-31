<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branch_users', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->unique(['user_id', 'branch_id']);
            $table->index(['branch_id', 'user_id']);
        });

        Schema::create('branch_user_roles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('branch_user_id')->constrained('branch_users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['branch_user_id', 'role_id']);
        });

        DB::table('users')
            ->whereNotNull('branch_id')
            ->orderBy('id')
            ->eachById(function (object $user): void {
                DB::table('branch_users')->insertOrIgnore([
                    'user_id' => $user->id,
                    'branch_id' => $user->branch_id,
                    'is_default' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        DB::table('employees')
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->whereNotNull('employees.branch_id')
            ->select('users.id as user_id', 'employees.branch_id', 'users.branch_id as user_branch_id')
            ->orderBy('users.id')
            ->get()
            ->each(function (object $employee): void {
                DB::table('branch_users')->insertOrIgnore([
                    'user_id' => $employee->user_id,
                    'branch_id' => $employee->branch_id,
                    'is_default' => $employee->user_branch_id === null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });

        $operationalRoleIds = DB::table('roles')
            ->whereNotIn('name', ['system-admin', 'super_admin'])
            ->pluck('id');

        foreach ($operationalRoleIds as $roleId) {
            $assignments = DB::table('model_has_roles')
                ->join('users', 'users.id', '=', 'model_has_roles.model_id')
                ->leftJoin('employees', 'employees.user_id', '=', 'users.id')
                ->join('branch_users', function ($join): void {
                    $join->on('branch_users.user_id', '=', 'users.id')
                        ->whereRaw('branch_users.branch_id = COALESCE(users.branch_id, employees.branch_id)');
                })
                ->where('model_has_roles.model_type', 'App\\Models\\User')
                ->where('model_has_roles.role_id', $roleId)
                ->select('branch_users.id as branch_user_id')
                ->distinct()
                ->get();

            foreach ($assignments as $assignment) {
                DB::table('branch_user_roles')->insertOrIgnore([
                    'branch_user_id' => $assignment->branch_user_id,
                    'role_id' => $roleId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        if ($operationalRoleIds->isNotEmpty()) {
            DB::table('model_has_roles')
                ->whereIn('role_id', $operationalRoleIds)
                ->where('model_type', 'App\\Models\\User')
                ->whereIn('model_id', DB::table('branch_users')->select('user_id'))
                ->delete();
        }
    }

    public function down(): void
    {
        DB::table('branch_user_roles')
            ->join('branch_users', 'branch_users.id', '=', 'branch_user_roles.branch_user_id')
            ->select('branch_users.user_id', 'branch_user_roles.role_id')
            ->get()
            ->each(function (object $assignment): void {
                DB::table('model_has_roles')->insertOrIgnore([
                    'role_id' => $assignment->role_id,
                    'model_type' => 'App\\Models\\User',
                    'model_id' => $assignment->user_id,
                ]);
            });

        Schema::dropIfExists('branch_user_roles');
        Schema::dropIfExists('branch_users');
    }
};
