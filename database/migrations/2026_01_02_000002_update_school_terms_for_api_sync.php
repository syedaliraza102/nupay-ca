<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_terms', function (Blueprint $table) {
            if (!Schema::hasColumn('school_terms', 'external_id')) {
                $table->unsignedBigInteger('external_id')->nullable()->after('id');
                $table->index(['school_id', 'external_id'], 'school_terms_school_external_idx');
            }


           $table->dropUnique('school_terms_name_unique');


        });
    }

    public function down(): void
    {
            if (Schema::hasColumn('school_terms', 'external_id')) {
                $table->dropIndex('school_terms_school_external_idx');
                $table->dropColumn('external_id');
            }
    }
};


