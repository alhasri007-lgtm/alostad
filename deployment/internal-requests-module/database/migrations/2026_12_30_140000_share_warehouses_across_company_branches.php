<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table): void {
            $table->unique(['id', 'company_id'], 'branches_id_company_unique');
        });

        Schema::table('warehouses', function (Blueprint $table): void {
            $table->unique(['id', 'company_id'], 'warehouses_id_company_unique');
        });

        Schema::create('branch_warehouse', function (Blueprint $table): void {
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('company_id');
            $table->unique(['branch_id', 'warehouse_id']);
            $table->foreign(['branch_id', 'company_id'], 'branch_warehouse_branch_company_foreign')
                ->references(['id', 'company_id'])->on('branches')->cascadeOnDelete();
            $table->foreign(['warehouse_id', 'company_id'], 'branch_warehouse_warehouse_company_foreign')
                ->references(['id', 'company_id'])->on('warehouses')->cascadeOnDelete();
        });

        foreach (DB::table('warehouses')->whereNotNull('branch_id')->orderBy('id')->get(['id', 'branch_id', 'company_id']) as $warehouse) {
            DB::table('branch_warehouse')->insertOrIgnore([
                'branch_id' => $warehouse->branch_id,
                'warehouse_id' => $warehouse->id,
                'company_id' => $warehouse->company_id,
            ]);
        }

        Schema::table('warehouses', function (Blueprint $table): void {
            $table->dropForeign(['branch_id']);
            $table->dropIndex('warehouses_company_id_branch_id_index');
            $table->dropColumn('branch_id');
        });
    }

    public function down(): void
    {
        Schema::table('warehouses', function (Blueprint $table): void {
            $table->foreignId('branch_id')->nullable()->after('company_id')->constrained()->nullOnDelete();
            $table->index(['company_id', 'branch_id']);
        });

        foreach (DB::table('branch_warehouse')->orderBy('branch_id')->get(['warehouse_id', 'branch_id']) as $assignment) {
            DB::table('warehouses')->where('id', $assignment->warehouse_id)->whereNull('branch_id')
                ->update(['branch_id' => $assignment->branch_id]);
        }

        Schema::dropIfExists('branch_warehouse');

        Schema::table('warehouses', function (Blueprint $table): void {
            $table->dropUnique('warehouses_id_company_unique');
        });

        Schema::table('branches', function (Blueprint $table): void {
            $table->dropUnique('branches_id_company_unique');
        });
    }
};
