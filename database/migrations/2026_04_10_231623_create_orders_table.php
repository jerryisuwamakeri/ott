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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('seller_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('store_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('conversation_ref_id')->nullable()->constrained('conversations')->nullOnDelete();
            $table->string('product_name'); // snapshot at time of order
            $table->decimal('product_price', 12, 2);
            $table->integer('quantity')->default(1);
            $table->decimal('total_amount', 12, 2);
            $table->decimal('platform_fee', 12, 2)->default(0); // admin's cut
            $table->decimal('seller_payout', 12, 2)->default(0); // what seller receives
            $table->string('buyer_btc_wallet')->nullable(); // buyer's wallet (for refund if needed)
            $table->string('seller_btc_wallet')->nullable(); // seller's wallet for payout
            $table->string('delivery_address')->nullable();
            $table->enum('status', [
                'pending',
                'awaiting_payment',
                'payment_received',
                'processing',
                'shipped',
                'delivered',
                'completed',
                'cancelled',
                'refunded'
            ])->default('pending');
            $table->boolean('seller_paid')->default(false);
            $table->timestamp('seller_paid_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
