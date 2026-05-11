<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_undeposited_deposits', function (Blueprint $table) {
            if (!Schema::hasColumn('school_undeposited_deposits', 'total_paid')) {
                $table->decimal('total_paid', 15, 2)->default(0)->after('total_amount');
                $table->decimal('remaining_amount', 15, 2)->default(0)->after('total_paid');
                $table->decimal('overpaid_amount', 15, 2)->default(0)->after('remaining_amount');
                $table->string('status')->default('unpaid')->after('overpaid_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('school_undeposited_deposits', function (Blueprint $table) {
            if (Schema::hasColumn('school_undeposited_deposits', 'total_paid')) {
                $table->dropColumn(['total_paid', 'remaining_amount', 'overpaid_amount', 'status']);
            }
        });
    }
};


