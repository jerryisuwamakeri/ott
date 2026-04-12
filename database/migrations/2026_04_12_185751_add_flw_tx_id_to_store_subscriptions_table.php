<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('store_subscriptions', function (Blueprint $table) {
            $table->string('flw_tx_id')->nullable()->after('plan');
        });
    }
    public function down(): void {
        Schema::table('store_subscriptions', function (Blueprint $table) {
            $table->dropColumn('flw_tx_id');
        });
    }
};
