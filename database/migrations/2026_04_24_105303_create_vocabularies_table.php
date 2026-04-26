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
        Schema::create('vocabularies', function (Blueprint $table) {
            $table->id();
            // Foreign Key ke tabel Kanjis
            $table->foreignId('kanji_id')->constrained('kanjis')->onDelete('cascade'); 
            
            $table->string('word'); // Gabungan Kanji
            $table->string('reading')->nullable(); // Cara baca
            $table->string('meaning')->nullable(); // Arti
            $table->string('category')->nullable(); // Kategori vocab
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vocabularies');
    }
};
