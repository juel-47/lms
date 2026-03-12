<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('payment_id')->unique()->nullable(); // bKash Payment ID
            $table->string('transaction_id')->unique()->nullable(); // bKash Transaction ID
            $table->decimal('amount', 10, 2);
            $table->string('payment_method')->default('bkash');
            $table->string('status')->default('pending'); // pending, success, failed, cancelled
            $table->json('payload')->nullable(); // For API response storage
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
