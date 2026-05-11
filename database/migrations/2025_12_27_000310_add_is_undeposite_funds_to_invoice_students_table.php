<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoice_students', function (Blueprint $table) {
            if (!Schema::hasColumn('invoice_students', 'is_undeposite_funds')) {
                $table->boolean('is_undeposite_funds')->default(false)->after('payment_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoice_students', function (Blueprint $table) {
            if (Schema::hasColumn('invoice_students', 'is_undeposite_funds')) {
                $table->dropColumn('is_undeposite_funds');
            }
        });
    }
};


