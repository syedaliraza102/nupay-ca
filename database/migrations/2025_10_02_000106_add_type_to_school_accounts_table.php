<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_accounts', function (Blueprint $table) {
            $table->string('type')->default('primary')->after('bank_name');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::table('school_accounts', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropColumn('type');
        });
    }
};


