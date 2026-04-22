<?php

namespace App\Livewire;

use App\Models\Kanji;
use Livewire\Component;

class KanjiFlashcard extends Component
{
    public $step = 'home'; 
    public $selectedJob = ''; 
    public $kanjis = [];
    public $index = 0;
    public $isFlipped = false;

    public $bgColors = ['from-indigo-500 via-purple-500 to-fuchsia-500', 'from-emerald-400 via-teal-500 to-cyan-600'];
    public $textColors = ['from-indigo-600 to-fuchsia-600', 'from-emerald-500 to-cyan-600'];

    public function selectJob($job) {
        $this->selectedJob = $job;
        $this->step = 'menu';
    }

    public function goBack() {
        if ($this->step === 'flashcard') $this->step = 'menu';
        elseif ($this->step === 'menu') $this->step = 'home';
    }

    public function openFlashcard() {
        $this->kanjis = Kanji::where('category', $this->selectedJob)->get();
        $this->index = 0;
        $this->isFlipped = false;
        $this->step = 'flashcard';
    }

    public function flip() { $this->isFlipped = !$this->isFlipped; }
    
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
    public $activePrograms = []; // Tambah variabel ini

    public function mount() {
        // Ambil semua program yang statusnya aktif dari database
        $this->activePrograms = \App\Models\Program::where('is_active', true)->get();
        $this->kanjis = collect();
    }

    public function render() {
        return view('livewire.kanji-flashcard');
    }
}