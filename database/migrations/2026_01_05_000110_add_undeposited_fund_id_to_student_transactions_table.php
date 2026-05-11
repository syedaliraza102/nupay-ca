<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('student_transactions', 'school_undeposited_fund_id')) {
                $table->unsignedBigInteger('school_undeposited_fund_id')->nullable()->after('invoice_student_id');
                $table->index('school_undeposited_fund_id', 'st_udep_fund_idx');
                $table->foreign('school_undeposited_fund_id', 'st_udep_fund_fk')
                    ->references('id')
                    ->on('school_undeposited_funds')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('student_transactions', 'school_undeposited_fund_id')) {
                $table->dropForeign('st_udep_fund_fk');
                $table->dropIndex('st_udep_fund_idx');
                $table->dropColumn('school_undeposited_fund_id');
            }
        });
    }
};


