<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_expenses', function (Blueprint $table) {
            $table->decimal('original_amount', 15, 2)->nullable()->after('amount');
            $table->decimal('fx_rate', 20, 8)->nullable()->after('original_amount');
            $table->string('fx_from_code', 3)->nullable()->after('fx_rate');
            $table->string('fx_to_code', 3)->nullable()->after('fx_from_code');
            $table->date('fx_used_date')->nullable()->after('fx_to_code');
        });
    }

    public function down(): void
    {
        Schema::table('school_expenses', function (Blueprint $table) {
            $table->dropColumn([
                'original_amount',
                'fx_rate',
                'fx_from_code',
                'fx_to_code',
                'fx_used_date',
            ]);
        });
    }
};
