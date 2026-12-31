<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_daily_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->date('report_date')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'report_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_daily_reports');
    }
};
