<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_incomes', function (Blueprint $table) {
            if (!Schema::hasColumn('school_incomes', 'type')) {
                $table->string('type')->default('auto')->after('source');
            }
        });
    }

    public function down(): void
    {
        Schema::table('school_incomes', function (Blueprint $table) {
            if (Schema::hasColumn('school_incomes', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};

