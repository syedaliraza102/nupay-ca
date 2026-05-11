<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('account_number')->nullable()->after('currency');
            $table->string('bank_name')->nullable()->after('account_number');
            $table->index('account_number');
            $table->index('bank_name');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['account_number']);
            $table->dropIndex(['bank_name']);
            $table->dropColumn(['account_number', 'bank_name']);
        });
    }
};


