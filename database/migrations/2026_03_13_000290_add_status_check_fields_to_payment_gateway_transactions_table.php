<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_gateway_transactions', function (Blueprint $table) {
            $table->dateTime('last_status_check_at')->nullable()->after('error_message');
            $table->dateTime('next_status_check_at')->nullable()->after('last_status_check_at');
            $table->index('next_status_check_at');
        });
    }

    public function down(): void
    {
        Schema::table('payment_gateway_transactions', function (Blueprint $table) {
            $table->dropIndex(['next_status_check_at']);
            $table->dropColumn(['last_status_check_at', 'next_status_check_at']);
        });
    }
};
