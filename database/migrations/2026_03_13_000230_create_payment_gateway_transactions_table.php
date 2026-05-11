<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_gateway_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_student_id')->constrained('invoice_students')->cascadeOnDelete();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('provider')->default('smile');
            $table->string('order_reference');
            $table->decimal('amount', 12, 2);
            $table->string('currency_code')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('status')->default('initiated');
            $table->string('redirect_url')->nullable();
            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->json('result_payload')->nullable();
            $table->timestamps();

            $table->index(['invoice_student_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_gateway_transactions');
    }
};
