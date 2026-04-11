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
        Schema::table('users', function (Blueprint $table) {
            $table->string('wallet_btc',  200)->nullable()->after('suspended_at');
            $table->string('wallet_usdt', 200)->nullable()->after('wallet_btc');
            $table->string('wallet_eth',  200)->nullable()->after('wallet_usdt');
            $table->string('wallet_ltc',  200)->nullable()->after('wallet_eth');
            $table->string('wallet_bnb',  200)->nullable()->after('wallet_ltc');
            $table->string('wallet_sol',  200)->nullable()->after('wallet_bnb');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['wallet_btc','wallet_usdt','wallet_eth','wallet_ltc','wallet_bnb','wallet_sol']);
        });
    }
};
