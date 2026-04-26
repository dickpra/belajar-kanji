<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kanji extends Model
{
    use HasFactory;

    protected $guarded = [];


    // Relasi: Satu Kanji punya BANYAK Vocabulary
    public function vocabularies()
    {
        return $this->hasMany(Vocabulary::class);
    }

    // Relasi: Satu Kanji punya BANYAK Sentence
    public function sentences()
    {
        return $this->hasMany(Sentence::class);
    }
}
