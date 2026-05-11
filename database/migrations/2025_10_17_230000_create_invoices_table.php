<?php

use App\Models\Invoice;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('title');
            $table->string('code');
            $table->text('description')->nullable();
            $table->string('status')->default(Invoice::STATUS_ACTIVE);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->string('currency')->default('USD');
            $table->date('due_date')->nullable();
            $table->timestamps();

            $table->index('school_id');
            $table->unique('code');
            $table->index(['school_id','code']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};


