<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currency_daily_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('currency_id')->constrained('currencies')->cascadeOnDelete();
            $table->foreignId('base_currency_id')->constrained('currencies')->cascadeOnDelete();
            $table->foreignId('school_id')->nullable()->constrained('schools')->cascadeOnDelete();
            $table->date('rate_date');
            // units of this currency per 1 unit of base currency (e.g., 18 ZiG per 1 USD)
            $table->decimal('units_per_base', 18, 8);
            $table->timestamps();

            $table->unique(['currency_id', 'base_currency_id', 'school_id', 'rate_date'], 'curr_daily_rates_unique');
            $table->index('rate_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currency_daily_rates');
    }
};


