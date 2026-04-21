<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();     // subject user
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete(); // note author
            $table->text('note');
            $table->timestamps();
            $table->index('user_id');
        });
    }

    public function down(): void { Schema::dropIfExists('admin_notes'); }
};
