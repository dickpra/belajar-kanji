<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vocabulary extends Model
{
    use HasFactory;


    protected $guarded = [];

    // Relasi: Vocabulary ini MILIK Kanji siapa?
    public function kanji()
    {
        return $this->belongsTo(Kanji::class);
    }
}
