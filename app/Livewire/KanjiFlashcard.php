<?php

namespace App\Livewire;

use App\Models\Kanji;
use App\Models\Program;
use Livewire\Component;

class KanjiFlashcard extends Component
{
    // Variabel Navigasi & State
    public $step = 'home'; 
    public $selectedJob = ''; 
    
    // Variabel Flashcard
    public $kanjis = [];
    public $index = 0;
    public $isFlipped = false;
    
    // Variabel Home
    public $activePrograms = [];

    // Variabel untuk menyimpan urutan warna yang sudah diacak
    public $randomizedThemes = [];

    // Daftar 12 Palet Warna yang Jauh Lebih Bervariasi
    public $bgColors = [
        'from-indigo-500 via-purple-500 to-fuchsia-500', // Ungu
        'from-emerald-400 via-teal-500 to-cyan-600',   // Hijau Tosca
        'from-rose-500 via-red-500 to-orange-500',     // Merah Matahari
        'from-blue-500 via-blue-600 to-indigo-700',    // Biru Malam
        'from-amber-400 via-orange-500 to-rose-500',   // Senja
        'from-lime-400 via-emerald-500 to-teal-600',   // Hijau Daun
        'from-pink-500 via-rose-400 to-orange-400',    // Pink Sakura
        'from-cyan-400 via-blue-500 to-purple-600',    // Cyberpunk
        'from-yellow-400 via-amber-500 to-orange-600', // Emas
        'from-fuchsia-500 via-pink-600 to-rose-600',   // Magenta
        'from-violet-500 via-purple-600 to-indigo-700',// Royal Violet
        'from-teal-400 via-cyan-500 to-blue-600',      // Ocean
    ];

    public $textColors = [
        'from-indigo-600 to-fuchsia-600',
        'from-emerald-500 to-cyan-600',
        'from-rose-600 to-orange-500',
        'from-blue-600 to-indigo-700',
        'from-amber-500 to-rose-600',
        'from-lime-600 to-teal-600',
        'from-pink-600 to-orange-500',
        'from-cyan-500 to-purple-600',
        'from-yellow-500 to-orange-600',
        'from-fuchsia-600 to-rose-600',
        'from-violet-600 to-indigo-700',
        'from-teal-500 to-blue-600',
    ];

    public function mount() {
        $this->activePrograms = Program::where('is_active', true)->get();
        $this->kanjis = collect();
    }

    public function selectJob($jobName) {
        $this->selectedJob = $jobName;
        $this->step = 'menu';
    }

    public function goBack() {
        if ($this->step === 'flashcard') {
            $this->step = 'menu';
        } elseif ($this->step === 'menu') {
            $this->step = 'home';
            $this->selectedJob = '';
        }
    }

    public function openFlashcard() {
        // Tarik data Kanji beserta Relasinya (Vocab & Kalimat)
        $this->kanjis = Kanji::with(['vocabularies', 'sentences'])
            ->where('category', $this->selectedJob)
            ->get();
        
        $this->index = 0;
        $this->isFlipped = false;

        // Bikin array berisi angka 0 sampai 11, lalu acak urutannya
        $keys = array_keys($this->bgColors);
        shuffle($keys);
        
        // Simpan hasil acakan tersebut
        // Jika kanjinya ada 50, maka urutan warna akan berulang tapi tetap acak di awal
        $this->randomizedThemes = $keys;

        $this->step = 'flashcard';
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