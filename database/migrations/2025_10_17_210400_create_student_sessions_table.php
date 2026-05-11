<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedBigInteger('external_student_session_id');
            $table->unsignedBigInteger('external_class_id')->nullable();
            $table->string('class_name')->nullable();
            $table->unsignedBigInteger('external_section_id')->nullable();
            $table->string('section_name')->nullable();
            $table->unsignedBigInteger('external_session_id')->nullable();
            $table->string('session_name')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'student_id']);
            $table->index('external_student_session_id');
            $table->index('external_class_id');
            $table->index('external_section_id');
            $table->index('external_session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_sessions');
    }
};


