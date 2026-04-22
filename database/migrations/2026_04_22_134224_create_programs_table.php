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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');             // Contoh: Driver
            $table->string('subtitle');         // Contoh: Pengemudi (運転手)
            $table->string('icon');             // Contoh: 🚗 (Bisa pakai emoji)
            $table->boolean('is_active')->default(true); // Fitur nyala/mati (Biar gampang hide/show menu)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
