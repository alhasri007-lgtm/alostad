<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('company_request_replies');
        Schema::dropIfExists('company_requests');
    }

    public function down(): void
    {
        if (! Schema::hasTable('company_requests')) {
            Schema::create('company_requests', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('company_id')->constrained()->cascadeOnDelete();
                $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('assigned_to')->constrained('users')->restrictOnDelete();
                $table->string('title');
                $table->text('description');
                $table->text('response_notes')->nullable();
                $table->string('status', 20)->default('open')->index();
                $table->json('attachments')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->index(['company_id', 'status']);
                $table->index(['branch_id', 'status']);
            });
        }

        if (! Schema::hasTable('company_request_replies')) {
            Schema::create('company_request_replies', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('company_request_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->text('body');
                $table->json('attachments')->nullable();
                $table->timestamps();
                $table->index('company_request_id');
            });
        }
    }
};
