<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->nullable()->constrained('schools')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('type');
            $table->text('description')->nullable();
            $table->boolean('is_admin_default')->default(false);
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index('school_id');
            $table->index('type');
            $table->index('created_by');
            $table->index('is_admin_default');
            $table->index('is_default');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};


