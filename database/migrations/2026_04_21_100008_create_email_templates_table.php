<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();        // welcome, suspension, activation, etc.
            $table->string('name');                  // human label
            $table->string('subject');
            $table->longText('body');                // HTML with {{variables}}
            $table->text('variables')->nullable();   // comma-separated list of available vars
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('email_templates'); }
};
