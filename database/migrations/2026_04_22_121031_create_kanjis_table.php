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
        Schema::create('kanjis', function (Blueprint $table) {
            $table->id();
            $table->string('character'); // Kanji
            $table->string('onyomi')->nullable();
            $table->string('kunyomi')->nullable();
            $table->string('english_meaning')->nullable(); // English
            $table->string('indonesian_meaning')->nullable(); // indonesia
            $table->string('japanese_example')->nullable(); // Japanese
            $table->string('category')->default('Umum'); // Kategori (Driver/Kaigo)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kanjis');
    }
};
