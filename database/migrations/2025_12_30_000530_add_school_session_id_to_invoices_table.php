<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'school_session_id')) {
                $table->foreignId('school_session_id')
                    ->nullable()
                    ->after('school_term_id')
                    ->constrained('school_sessions')
                    ->nullOnDelete();
                $table->index('school_session_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'school_session_id')) {
                $table->dropConstrainedForeignId('school_session_id');
            }
        });
    }
};


