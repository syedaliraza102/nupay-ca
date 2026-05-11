<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('transaction_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('invoice_student_id')->nullable()->constrained('invoice_students')->cascadeOnDelete();
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('type')->nullable();
            $table->timestamps();

            $table->index('student_id');
            $table->index('transaction_id');
            $table->index('invoice_student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_transactions');
    }
};


