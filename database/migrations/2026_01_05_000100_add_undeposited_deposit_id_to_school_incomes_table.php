<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_incomes', function (Blueprint $table) {
            if (!Schema::hasColumn('school_incomes', 'school_undeposited_deposit_id')) {
                $table->unsignedBigInteger('school_undeposited_deposit_id')->nullable()->after('invoice_student_id');
                $table->index('school_undeposited_deposit_id', 'si_udep_dep_idx');
                $table->foreign('school_undeposited_deposit_id', 'si_udep_dep_fk')
                    ->references('id')
                    ->on('school_undeposited_deposits')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('school_incomes', function (Blueprint $table) {
            if (Schema::hasColumn('school_incomes', 'school_undeposited_deposit_id')) {
                $table->dropForeign('si_udep_dep_fk');
                $table->dropIndex('si_udep_dep_idx');
                $table->dropColumn('school_undeposited_deposit_id');
            }
        });
    }
};


