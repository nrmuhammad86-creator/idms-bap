<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bap_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bap_document_id')->constrained('bap_documents')->cascadeOnDelete();
            $table->string('item_name');
            $table->enum('requirement_type', ['mandatory', 'optional', 'na'])->default('mandatory');
            $table->boolean('is_fulfilled')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bap_checklist_items');
    }
};