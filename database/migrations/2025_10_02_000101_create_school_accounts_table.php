<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->string('account_number');
            $table->string('bank_name')->nullable();
            $table->timestamps();

            $table->index('school_id');
            $table->index('account_number');
            $table->index('bank_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_accounts');
    }
};


