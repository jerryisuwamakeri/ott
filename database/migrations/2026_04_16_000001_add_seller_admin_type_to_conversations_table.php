<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add 'seller_admin' to the conversations.type enum (MySQL-compatible).
     */
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->enum('type', ['buyer_admin', 'admin_seller', 'seller_admin'])
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->enum('type', ['buyer_admin', 'admin_seller'])
                  ->change();
        });
    }
};
