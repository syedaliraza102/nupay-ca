<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_transaction', function (Blueprint $table) {
            if (!Schema::hasColumn('school_transaction', 'student_id')) {
                $table->foreignId('student_id')->nullable()->after('transaction_id')->constrained()->cascadeOnDelete();
                $table->index('student_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('school_transaction', function (Blueprint $table) {
            if (Schema::hasColumn('school_transaction', 'student_id')) {
                $table->dropConstrainedForeignId('student_id');
                $table->dropIndex(['student_id']);
            }
        });
    }
};


