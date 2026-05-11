<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_undeposited_deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('reference_code', 64)->unique();
            $table->string('currency', 10);
            $table->decimal('total_amount', 12, 2);
            $table->unsignedInteger('total_items');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('school_undeposited_deposit_items', function (Blueprint $table) {
            $table->id();
            // Use explicit short FK names (MySQL identifier length limit)
            $table->unsignedBigInteger('school_undeposited_deposit_id');
            $table->unsignedBigInteger('school_undeposited_fund_id');
            $table->timestamps();

            $table->unique(
                ['school_undeposited_deposit_id', 'school_undeposited_fund_id'],
                'udep_deposit_items_unique'
            );
            // A fund should belong to at most one generated banking code (until deposit is confirmed)
            $table->unique(['school_undeposited_fund_id'], 'udep_fund_once_unique');

            $table->foreign('school_undeposited_deposit_id', 'udep_items_deposit_fk')
                ->references('id')
                ->on('school_undeposited_deposits')
                ->onDelete('cascade');

            $table->foreign('school_undeposited_fund_id', 'udep_items_fund_fk')
                ->references('id')
                ->on('school_undeposited_funds')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_undeposited_deposit_items');
        Schema::dropIfExists('school_undeposited_deposits');
    }
};


