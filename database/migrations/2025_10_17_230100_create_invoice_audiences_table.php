<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_audiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('school_session_id')->nullable()->constrained('school_sessions')->nullOnDelete();
            $table->foreignId('school_class_id')->nullable()->constrained('school_classes')->nullOnDelete();
            $table->foreignId('school_section_id')->nullable()->constrained('school_sections')->nullOnDelete();
            $table->timestamps();

            $table->index(['invoice_id','school_id']);
            $table->index(['school_id','school_session_id']);
            $table->index(['school_id','school_class_id']);
            $table->index(['school_id','school_section_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_audiences');
    }
};


