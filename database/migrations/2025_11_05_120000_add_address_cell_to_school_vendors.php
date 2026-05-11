<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_vendors', function (Blueprint $table) {
            $table->string('address')->nullable()->after('description');
            $table->string('cell_number', 50)->nullable()->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('school_vendors', function (Blueprint $table) {
            $table->dropColumn(['address', 'cell_number']);
        });
    }
};


