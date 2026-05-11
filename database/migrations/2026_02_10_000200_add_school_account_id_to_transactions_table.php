<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'school_account_id')) {
                $table->foreignId('school_account_id')
                    ->nullable()
                    ->after('bank_name')
                    ->constrained('school_accounts')
                    ->cascadeOnDelete();
                $table->index('school_account_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'school_account_id')) {
                $table->dropForeign(['school_account_id']);
                $table->dropIndex(['school_account_id']);
                $table->dropColumn('school_account_id');
            }
        });
    }
};
