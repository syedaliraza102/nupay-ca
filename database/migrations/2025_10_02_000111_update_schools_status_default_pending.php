<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Set default to 'pending'
        Schema::table('schools', function (Blueprint $table) {
            $table->string('status')->default(\App\Models\School::STATUS_PENDING)->change();
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('status')->default(\App\Models\School::STATUS_ACTIVE)->change();
        });
    }
};


