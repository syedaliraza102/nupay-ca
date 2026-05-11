<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_income_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('school_income_id')->constrained('school_incomes')->cascadeOnDelete();
            $table->string('path'); // public/attachments/{schoolId}/income/{file}
            $table->string('original_name');
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'school_income_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_income_attachments');
    }
};


