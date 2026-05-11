<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_undeposited_funds', function (Blueprint $table) {
            if (!Schema::hasColumn('school_undeposited_funds', 'status')) {
                $table->string('status', 20)->default('undeposited')->after('notes');
            }
        });

        // Backfill status from old boolean if present
        if (Schema::hasColumn('school_undeposited_funds', 'is_deposited')) {
            DB::table('school_undeposited_funds')
                ->where('is_deposited', true)
                ->update(['status' => 'deposited']);
            DB::table('school_undeposited_funds')
                ->where('is_deposited', false)
                ->update(['status' => 'undeposited']);
        }

        Schema::table('school_undeposited_funds', function (Blueprint $table) {
            if (Schema::hasColumn('school_undeposited_funds', 'is_deposited')) {
                $table->dropColumn('is_deposited');
            }
        });
    }

    public function down(): void
    {
        // Re-add boolean
        Schema::table('school_undeposited_funds', function (Blueprint $table) {
            if (!Schema::hasColumn('school_undeposited_funds', 'is_deposited')) {
                $table->boolean('is_deposited')->default(false)->after('notes');
            }
        });

        if (Schema::hasColumn('school_undeposited_funds', 'status')) {
            DB::table('school_undeposited_funds')
                ->where('status', 'deposited')
                ->update(['is_deposited' => true]);
        }

        Schema::table('school_undeposited_funds', function (Blueprint $table) {
            if (Schema::hasColumn('school_undeposited_funds', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};


