<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_incomes', function (Blueprint $table) {
            // original amount paid in transaction currency
            $table->decimal('original_amount', 15, 2)->nullable()->after('amount');
        });

        // Drop applied_amount now that semantics moved
        Schema::table('school_incomes', function (Blueprint $table) {
            if (Schema::hasColumn('school_incomes', 'applied_amount')) {
                $table->dropColumn('applied_amount');
            }
        });
    }

    public function down(): void
    {
        // Recreate applied_amount and try to best-effort revert
        Schema::table('school_incomes', function (Blueprint $table) {
            $table->decimal('applied_amount', 15, 2)->nullable()->after('amount');
        });

        Schema::table('school_incomes', function (Blueprint $table) {
            $table->dropColumn('original_amount');
        });
    }
};


