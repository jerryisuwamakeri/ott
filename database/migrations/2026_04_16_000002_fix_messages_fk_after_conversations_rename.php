<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * SQLite-only workaround — not needed on MySQL.
     * FK on messages.conversation_id already points to conversations correctly.
     */
    public function up(): void
    {
        // No-op on MySQL
    }

    public function down(): void
    {
        // No-op on MySQL
    }
};
