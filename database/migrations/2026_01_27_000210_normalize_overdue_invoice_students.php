<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('invoice_students')
            ->where('payment_status', 'overdue')
            ->update(['payment_status' => 'unpaid']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op: legacy "overdue" status is deprecated in favor of real-time checks.
    }
};
