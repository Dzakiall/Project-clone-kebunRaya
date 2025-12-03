<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
            $table->string('transaction_code')->unique();
            $table->integer('quantity');
            $table->decimal('total_price', 12, 2);
            $table->date('visit_date');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'waiting_verification', 'paid', 'cancelled', 'expired', 'used'])->default('pending');
            $table->string('payment_method')->nullable();
            $table->string('payment_proof')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();

            $table->index('transaction_code');
            $table->index(['user_id', 'status']);
            $table->index('visit_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
