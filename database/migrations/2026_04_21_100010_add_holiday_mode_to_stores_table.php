<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->boolean('holiday_mode')->default(false)->after('is_verified');
            $table->string('holiday_message', 300)->nullable()->after('holiday_mode');
            $table->string('custom_slug', 100)->nullable()->unique()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['holiday_mode', 'holiday_message', 'custom_slug']);
        });
    }
};
