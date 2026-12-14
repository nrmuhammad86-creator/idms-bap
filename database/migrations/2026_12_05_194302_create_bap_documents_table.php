<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bap_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('bap_number')->unique();
            $table->string('bap_type');
            $table->string('title');
            $table->string('sop_code')->nullable();
            $table->string('file_path')->nullable();
            $table->json('matched_keywords')->nullable();
            $table->enum('verification_status', ['pending', 'verified', 'needs_review'])->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bap_documents');
    }
};