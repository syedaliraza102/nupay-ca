<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_expenses', function (Blueprint $table) {
            $table->foreignId('school_account_id')
                ->nullable()
                ->after('transaction_id')
                ->constrained('school_accounts')
                ->nullOnDelete();
            $table->index('school_account_id');
        });
    }

    public function down(): void
    {
        Schema::table('school_expenses', function (Blueprint $table) {
            $table->dropForeign(['school_account_id']);
            $table->dropIndex(['school_account_id']);
            $table->dropColumn('school_account_id');
        });
    }
};
