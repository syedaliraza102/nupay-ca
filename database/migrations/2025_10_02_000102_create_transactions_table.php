<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Transaction as TransactionModel;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference');
            $table->string('type');
            $table->string('method');
            $table->string('currency', 10);
            $table->decimal('amount', 15, 2);
            $table->string('reason')->nullable();
            $table->string('status')->default(TransactionModel::STATUS_RECEIVED);
            $table->string('actor')->default(TransactionModel::ACTOR_AUTOMATIC);
            $table->timestamps();

            // Indexes for common filters and lookups
            $table->index('reference');
            $table->index('type');
            $table->index('method');
            $table->index('currency');
            $table->index('status');
            $table->index('actor');
            $table->index('amount');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};


