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
            $table->string('username')->unique()->nullable()->after('name');
            $table->string('phone')->nullable()->after('username');
            $table->string('avatar')->nullable()->after('phone');
            $table->enum('role', ['buyer', 'seller', 'admin'])->default('buyer')->after('avatar');
            $table->boolean('is_active')->default(true)->after('role');
            $table->timestamp('last_seen_at')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'phone', 'avatar', 'role', 'is_active', 'last_seen_at']);
        });
    }
};
