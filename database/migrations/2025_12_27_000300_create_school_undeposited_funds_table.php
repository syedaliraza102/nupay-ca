<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_undeposited_funds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('invoice_student_id')->constrained('invoice_students')->cascadeOnDelete();
            $table->foreignId('school_account_id')->constrained('school_accounts')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 10);
            $table->dateTime('received_at')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_deposited')->default(false);
            $table->dateTime('deposited_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_undeposited_funds');
    }
};


