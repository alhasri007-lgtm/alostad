<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->change();
        });

        Schema::create('branch_employee', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['employee_id', 'branch_id']);
        });

        Schema::create('employee_warehouse', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['employee_id', 'warehouse_id']);
        });

        // Backfill existing single branch_id assignments into branch_employee.
        $existing = DB::table('employees')
            ->whereNotNull('branch_id')
            ->select('id as employee_id', 'branch_id')
            ->get();

        if ($existing->isNotEmpty()) {
            $now = now();
            DB::table('branch_employee')->insert(
                $existing->map(fn ($row) => [
                    'employee_id' => $row->employee_id,
                    'branch_id' => $row->branch_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all()
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_warehouse');
        Schema::dropIfExists('branch_employee');
    }
};
