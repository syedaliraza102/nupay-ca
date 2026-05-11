<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('invoice_students', function (Blueprint $table) {
            $table->decimal('remaining_amount', 10, 2)->default(0)->after('total_paid');
            $table->decimal('overpaid_amount', 10, 2)->default(0)->after('remaining_amount');
            $table->string('payment_status')->default('unpaid')->after('overpaid_amount');

            $table->index(['payment_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoice_students', function (Blueprint $table) {
            $table->dropIndex(['payment_status']);
            $table->dropColumn(['remaining_amount', 'overpaid_amount', 'payment_status']);
        });
    }
};
