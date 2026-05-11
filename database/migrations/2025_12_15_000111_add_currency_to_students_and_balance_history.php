<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('students', 'currency')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('currency', 10)->nullable()->after('balance');
            });
        }
        if (!Schema::hasColumn('student_balance_history', 'currency')) {
            Schema::table('student_balance_history', function (Blueprint $table) {
                $table->string('currency', 10)->nullable()->after('amount');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('students', 'currency')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('currency');
            });
        }
        if (Schema::hasColumn('student_balance_history', 'currency')) {
            Schema::table('student_balance_history', function (Blueprint $table) {
                $table->dropColumn('currency');
            });
        }
    }
};


