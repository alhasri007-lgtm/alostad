<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table): void {
            $table->dropUnique(['code']);
            $table->unique(['company_id', 'code']);
        });

        Schema::table('warehouses', function (Blueprint $table): void {
            $table->dropUnique(['code']);
            $table->unique(['company_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::table('warehouses', function (Blueprint $table): void {
            $table->dropUnique(['company_id', 'code']);
            $table->unique(['code']);
        });

        Schema::table('branches', function (Blueprint $table): void {
            $table->dropUnique(['company_id', 'code']);
            $table->unique(['code']);
        });
    }
};
