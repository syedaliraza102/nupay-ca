<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_accounts', function (Blueprint $table) {
            $table->string('account_show_name')->nullable()->after('bank_name');
            $table->foreignId('currency_id')->nullable()->after('account_show_name')->constrained('currencies')->nullOnDelete();
            $table->index('currency_id');
        });
    }

    public function down(): void
    {
        Schema::table('school_accounts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('currency_id');
            $table->dropColumn('account_show_name');
        });
    }
};


