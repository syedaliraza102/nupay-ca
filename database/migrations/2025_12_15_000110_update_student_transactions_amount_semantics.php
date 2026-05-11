<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('student_transactions', 'original_amount')) {
            Schema::table('student_transactions', function (Blueprint $table) {
                $table->decimal('original_amount', 15, 2)->nullable()->after('amount');
            });
        }
        if (!Schema::hasColumn('student_transactions', 'currency')) {
            $after = Schema::hasColumn('student_transactions', 'original_amount') ? 'original_amount' : 'amount';
            Schema::table('student_transactions', function (Blueprint $table) use ($after) {
                $table->string('currency', 10)->nullable()->after($after);
            });
        }
        if (Schema::hasColumn('student_transactions', 'applied_amount')) {
            Schema::table('student_transactions', function (Blueprint $table) {
                $table->dropColumn('applied_amount');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('student_transactions', 'applied_amount')) {
            Schema::table('student_transactions', function (Blueprint $table) {
                $table->decimal('applied_amount', 15, 2)->nullable()->after('amount');
            });
        }
        if (Schema::hasColumn('student_transactions', 'original_amount')) {
            Schema::table('student_transactions', function (Blueprint $table) {
                $table->dropColumn('original_amount');
            });
        }
        if (Schema::hasColumn('student_transactions', 'currency')) {
            Schema::table('student_transactions', function (Blueprint $table) {
                $table->dropColumn('currency');
            });
        }
    }
};


