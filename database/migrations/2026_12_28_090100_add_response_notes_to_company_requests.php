<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('company_requests', 'response_notes')) {
            Schema::table('company_requests', function (Blueprint $table): void {
                $table->text('response_notes')->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('company_requests', 'response_notes')) {
            Schema::table('company_requests', fn (Blueprint $table) => $table->dropColumn('response_notes'));
        }
    }
};
