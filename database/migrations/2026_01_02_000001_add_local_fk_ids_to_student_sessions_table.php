<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_sessions', function (Blueprint $table) {
            if (!Schema::hasColumn('student_sessions', 'school_session_id')) {
                $table->foreignId('school_session_id')
                    ->nullable()
                    ->after('external_session_id')
                    ->constrained('school_sessions')
                    ->nullOnDelete();
                $table->index('school_session_id');
            }

            if (!Schema::hasColumn('student_sessions', 'school_class_id')) {
                $table->foreignId('school_class_id')
                    ->nullable()
                    ->after('external_class_id')
                    ->constrained('school_classes')
                    ->nullOnDelete();
                $table->index('school_class_id');
            }

            if (!Schema::hasColumn('student_sessions', 'school_section_id')) {
                $table->foreignId('school_section_id')
                    ->nullable()
                    ->after('external_section_id')
                    ->constrained('school_sections')
                    ->nullOnDelete();
                $table->index('school_section_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('student_sessions', 'school_section_id')) {
                $table->dropConstrainedForeignId('school_section_id');
            }
            if (Schema::hasColumn('student_sessions', 'school_class_id')) {
                $table->dropConstrainedForeignId('school_class_id');
            }
            if (Schema::hasColumn('student_sessions', 'school_session_id')) {
                $table->dropConstrainedForeignId('school_session_id');
            }
        });
    }
};


