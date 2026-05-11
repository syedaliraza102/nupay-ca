<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('school_account_id');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('school_account_id')->references('id')->on('school_accounts')->cascadeOnDelete();
            $table->unique(['user_id', 'school_account_id'], 'account_users_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_users');
    }
};


