<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sentence extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    // Relasi: Kalimat ini MILIK Kanji siapa?
    public function kanji()
    {
        return $this->belongsTo(Kanji::class);
    }
}