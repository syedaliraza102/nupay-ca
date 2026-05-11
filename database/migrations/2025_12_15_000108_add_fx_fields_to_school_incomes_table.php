<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_incomes', function (Blueprint $table) {
            $table->decimal('applied_amount', 15, 2)->nullable()->after('amount'); // amount applied in invoice currency (if linked)
            $table->decimal('fx_rate', 18, 8)->nullable()->after('applied_amount');
            $table->string('fx_from_code', 10)->nullable()->after('fx_rate');
            $table->string('fx_to_code', 10)->nullable()->after('fx_from_code');
            $table->date('fx_used_date')->nullable()->after('fx_to_code');
            $table->index(['fx_from_code', 'fx_to_code'], 'school_incomes_fx_codes_idx');
            $table->index('fx_used_date', 'school_incomes_fx_date_idx');
        });
    }

    public function down(): void
    {
        Schema::table('school_incomes', function (Blueprint $table) {
            $table->dropIndex('school_incomes_fx_codes_idx');
            $table->dropIndex('school_incomes_fx_date_idx');
            $table->dropColumn(['applied_amount', 'fx_rate', 'fx_from_code', 'fx_to_code', 'fx_used_date']);
        });
    }
};


