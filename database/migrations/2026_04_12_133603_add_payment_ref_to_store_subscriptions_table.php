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
        Schema::table('store_subscriptions', function (Blueprint $table) {
            $table->string('payment_ref')->nullable()->after('status');
            $table->string('payment_method', 50)->default('flutterwave')->after('payment_ref');
            $table->string('plan')->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('store_subscriptions', function (Blueprint $table) {
            $table->dropColumn(['payment_ref', 'payment_method', 'plan']);
        });
    }
};
