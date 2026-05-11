<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_transactions', function (Blueprint $table) {
            $table->string('method_type')->nullable()->after('type');
            $table->dateTime('payment_date')->nullable()->after('method_type');
            $table->index('method_type');
            $table->index('payment_date');
        });
    }

    public function down(): void
    {
        Schema::table('student_transactions', function (Blueprint $table) {
            $table->dropIndex(['method_type']);
            $table->dropIndex(['payment_date']);
            $table->dropColumn(['method_type', 'payment_date']);
        });
    }
};


