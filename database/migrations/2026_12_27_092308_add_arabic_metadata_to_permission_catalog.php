<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permissions', function (Blueprint $table): void {
            $table->string('label')->after('name');
            $table->string('module')->index()->after('label');
            $table->text('description')->nullable()->after('module');
        });

        Schema::table('roles', function (Blueprint $table): void {
            $table->string('label')->after('name');
            $table->text('description')->nullable()->after('label');
        });
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table): void {
            $table->dropColumn(['label', 'description']);
        });

        Schema::table('permissions', function (Blueprint $table): void {
            $table->dropIndex(['module']);
            $table->dropColumn(['label', 'module', 'description']);
        });
    }
};
