<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_accounts', function (Blueprint $table) {
            $table->dateTime('last_bank_sync_at')->nullable()->after('account_password');
            $table->index('last_bank_sync_at');
        });
    }

    public function down(): void
    {
        Schema::table('school_accounts', function (Blueprint $table) {
            $table->dropIndex(['last_bank_sync_at']);
            $table->dropColumn(['last_bank_sync_at']);
        });
    }
};
