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
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            // participant_a = buyer, participant_b = seller (when linked by admin)
            $table->foreignId('participant_a_id')->constrained('users')->cascadeOnDelete(); // buyer
            $table->foreignId('participant_b_id')->nullable()->constrained('users')->nullOnDelete(); // seller (linked later)
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('store_id')->nullable()->constrained()->nullOnDelete();
            // admin tracks this conversation
            $table->enum('type', ['buyer_admin', 'admin_seller']); // which side of the portal
            $table->string('reference_code')->unique(); // links buyer convo to seller convo
            $table->enum('status', ['open', 'awaiting_seller', 'in_progress', 'awaiting_payment', 'payment_confirmed', 'completed', 'cancelled'])->default('open');
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
