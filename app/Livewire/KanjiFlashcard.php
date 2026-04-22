<?php

namespace App\Livewire;

use App\Models\Kanji;
use Livewire\Component;

class KanjiFlashcard extends Component
{
    public $kanjis;
    public $index = 0;
    public $isFlipped = false;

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

    public function render() {
        return view('livewire.kanji-flashcard');
    }
}