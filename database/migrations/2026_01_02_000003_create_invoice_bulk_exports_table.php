<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_bulk_exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('status')->default('queued'); // queued|processing|ready|failed
            $table->string('filter_status')->nullable(); // all|unpaid|partially-paid|paid
            $table->boolean('include_student_balance')->default(false);
            $table->text('note')->nullable();

            $table->unsignedInteger('total')->nullable();
            $table->unsignedInteger('processed')->default(0);
            $table->string('file_path')->nullable(); // storage disk path
            $table->text('error')->nullable();

            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'invoice_id']);
            $table->index(['school_id', 'created_by']);
            $table->index(['status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_bulk_exports');
    }
};


