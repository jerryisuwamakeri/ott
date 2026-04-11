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
        Schema::create('bitcoin_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('subscription_id')->nullable()->constrained('store_subscriptions')->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('purpose', ['order_payment', 'store_subscription', 'verification_subscription', 'seller_payout']);
            $table->string('tx_hash')->nullable(); // blockchain transaction ID
            $table->string('from_wallet')->nullable();
            $table->string('to_wallet');
            $table->decimal('btc_amount', 18, 8);
            $table->decimal('usd_equivalent', 12, 2)->nullable();
            $table->enum('status', ['pending', 'confirming', 'confirmed', 'failed'])->default('pending');
            $table->integer('confirmations')->default(0);
            $table->text('notes')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bitcoin_transactions');
    }
};
