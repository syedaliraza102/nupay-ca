<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->unsignedBigInteger('external_id');
            $table->string('name');
            $table->timestamps();

            $table->index(['school_id', 'school_class_id']);
            $table->index('name');
            $table->index('external_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_sections');
    }
};


