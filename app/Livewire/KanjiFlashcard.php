<?php

namespace App\Livewire;

use App\Models\Kanji;
use Livewire\Component;

class KanjiFlashcard extends Component
{
    public $kanjis;
    public $index = 0;
    public $isFlipped = false;

    // Palet Warna Background (Sisi Belakang)
    public $bgColors = [
        'from-indigo-500 via-purple-500 to-fuchsia-500', // Ungu
        'from-emerald-400 via-teal-500 to-cyan-600',     // Hijau/Biru Air
        'from-rose-500 via-red-500 to-orange-500',       // Merah/Oranye Panas
        'from-blue-500 via-blue-600 to-indigo-700',      // Biru Gelap
        'from-amber-400 via-orange-500 to-rose-500',     // Kuning/Emas
    ];

    // Palet Warna Teks (Sisi Depan)
    public $textColors = [
        'from-indigo-600 to-fuchsia-600',
        'from-emerald-500 to-cyan-600',
        'from-rose-600 to-orange-500',
        'from-blue-600 to-indigo-700',
        'from-amber-500 to-rose-600',
    ];

    public function mount() {
        $this->kanjis = Kanji::all();
    }

    public function flip() {
        $this->isFlipped = !$this->isFlipped;
    }

    public function next() {
        if ($this->index < count($this->kanjis) - 1) {
            $this->index++;
            $this->isFlipped = false;
        }
    }

    public function previous() {
        if ($this->index > 0) {
            $this->index--;
            $this->isFlipped = false;
        }
    }

    public function render() {
        return view('livewire.kanji-flashcard');
    }
}