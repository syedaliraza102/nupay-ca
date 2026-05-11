<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_expenses', function (Blueprint $table) {
            $table->dropColumn('bank');
        });
    }

    public function down(): void
    {
        Schema::table('school_expenses', function (Blueprint $table) {
            $table->string('bank')->nullable()->after('status');
        });
    }
};
