<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'school_term_id')) {
                $table->foreignId('school_term_id')
                    ->nullable()
                    ->after('school_id')
                    ->constrained('school_terms')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'school_term_id')) {
                $table->dropConstrainedForeignId('school_term_id');
            }
        });
    }
};


