<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            // bank_transfer atau cod
            $table->string('payment_method', 30);

            // pending, proof_submitted, paid, failed
            $table->string('status', 30)->default('pending');

            $table->decimal('amount', 15, 2);

            $table->string('proof_path')->nullable();
            $table->timestamp('proof_submitted_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();

            $table->foreignId('confirmed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
