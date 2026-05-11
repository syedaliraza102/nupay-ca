<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('name')->nullable()->change();

            $table->string('slug')->nullable()->after('name');
            $table->string('base_url')->nullable()->after('slug');
            $table->string('sch_address')->nullable()->after('base_url');
            $table->string('admin_email')->nullable()->after('sch_address');
            $table->unsignedInteger('total_students')->nullable()->after('admin_email');

            $table->unique('base_url');
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropUnique(['base_url']);
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'base_url', 'sch_address', 'admin_email', 'total_students']);
        });
    }
};


