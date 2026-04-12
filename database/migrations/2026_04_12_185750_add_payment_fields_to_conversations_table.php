<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('conversations', function (Blueprint $table) {
            $table->decimal('payment_amount', 10, 2)->nullable()->after('last_message_at');
            $table->string('flw_tx_ref')->nullable()->after('payment_amount');
            $table->string('flw_tx_id')->nullable()->after('flw_tx_ref');
        });
    }
    public function down(): void {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn(['payment_amount', 'flw_tx_ref', 'flw_tx_id']);
        });
    }
};
