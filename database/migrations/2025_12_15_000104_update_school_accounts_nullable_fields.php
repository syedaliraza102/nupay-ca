<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_accounts', function (Blueprint $table) {
            $table->string('account_number')->nullable()->change();
            $table->string('bank_name')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('school_accounts', function (Blueprint $table) {
            $table->string('account_number')->nullable(false)->change();
            // bank_name was already nullable originally; no change required on down
        });
    }
};


