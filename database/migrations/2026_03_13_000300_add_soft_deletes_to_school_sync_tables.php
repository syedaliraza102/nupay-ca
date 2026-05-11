<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('school_sessions', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('school_terms', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('school_classes', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('school_sections', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('school_sessions', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('school_terms', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('school_classes', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('school_sections', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
