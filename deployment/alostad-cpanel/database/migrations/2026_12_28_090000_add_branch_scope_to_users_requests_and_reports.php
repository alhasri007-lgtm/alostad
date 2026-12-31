<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('branch_id')->nullable()->after('password')->constrained()->nullOnDelete();
        });
        Schema::table('company_requests', function (Blueprint $table): void {
            $table->foreignId('branch_id')->nullable()->after('company_id')->constrained()->nullOnDelete();
            $table->text('response_notes')->nullable()->after('description');
            $table->index(['branch_id', 'status']);
        });
        Schema::table('company_daily_reports', function (Blueprint $table): void {
            $table->foreignId('branch_id')->nullable()->after('company_id')->constrained()->nullOnDelete();
            $table->json('attachments')->nullable()->after('report_date');
            $table->string('status', 30)->default('submitted')->after('attachments');
            $table->index(['branch_id', 'report_date']);
        });
    }

    public function down(): void
    {
        Schema::table('company_daily_reports', function (Blueprint $table): void {
            $table->dropIndex(['branch_id', 'report_date']);
            $table->dropConstrainedForeignId('branch_id');
            $table->dropColumn(['attachments', 'status']);
        });
        Schema::table('company_requests', function (Blueprint $table): void {
            $table->dropIndex(['branch_id', 'status']);
            $table->dropConstrainedForeignId('branch_id');
            $table->dropColumn('response_notes');
        });
        Schema::table('users', fn (Blueprint $table) => $table->dropConstrainedForeignId('branch_id'));
    }
};
