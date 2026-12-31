<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

    public function down(): void
    {
        Schema::dropIfExists('company_request_replies');
    }
};
