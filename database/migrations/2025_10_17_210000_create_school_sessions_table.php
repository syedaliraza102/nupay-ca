<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->unsignedBigInteger('external_id');
            $table->string('name');
            $table->boolean('is_active')->nullable();
            $table->timestamps();

            $table->index('name');
            $table->index('external_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_sessions');
    }
};


