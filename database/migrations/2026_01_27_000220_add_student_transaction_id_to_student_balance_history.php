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
        Schema::table('student_balance_history', function (Blueprint $table) {
            $table->foreignId('student_transaction_id')
                ->nullable()
                ->constrained('student_transactions')
                ->nullOnDelete()
                ->after('transaction_id');
            $table->index('student_transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_balance_history', function (Blueprint $table) {
            $table->dropForeign(['student_transaction_id']);
            $table->dropIndex(['student_transaction_id']);
            $table->dropColumn('student_transaction_id');
        });
    }
};
