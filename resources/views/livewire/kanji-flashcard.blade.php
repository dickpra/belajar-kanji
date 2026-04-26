<div class="min-h-[100dvh] bg-slate-50 font-sans antialiased text-slate-800 overflow-x-hidden">

    <style>
        .animate-fade-in {
            animation: fadeIn 0.3s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Mempercantik Scrollbar di dalam Flashcard */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.4);
            border-radius: 10px;
        }
    </style>

    {{-- ========================================== --}}
    {{-- LAYAR 1: PILIH BIDANG PEKERJAAN (HOME)     --}}
    {{-- ========================================== --}}
    @if($step === 'home')
        <div class="max-w-md mx-auto p-6 pt-12 animate-fade-in">
            
            <div class="text-center mb-10">
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">LPK Nihongo</h1>
                <p class="text-sm text-slate-500 mt-2 font-medium">Pilih jalur pelatihan kerjamu</p>
            </div>

            <div class="grid gap-4">
                {{-- Looping Data Program dari Database --}}
                @foreach($activePrograms as $prog)
                    <button wire:click="selectJob('{{ $prog->name }}')" class="group relative bg-white p-6 rounded-3xl shadow-sm border border-slate-200 hover:border-indigo-500 hover:shadow-lg transition-all active:scale-95 flex items-center justify-between text-left overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="relative z-10">
                            <h2 class="text-xl font-bold text-slate-800">{{ $prog->name }}</h2>
                            <p class="text-xs text-slate-500 mt-1 uppercase tracking-widest font-semibold">{{ $prog->subtitle }}</p>
                        </div>
                        <div class="relative z-10 text-4xl">{{ $prog->icon }}</div>
                    </button>
                @endforeach

                <button disabled class="bg-slate-100/50 p-6 rounded-3xl border border-slate-200 border-dashed opacity-60 flex items-center justify-between text-left cursor-not-allowed mt-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-600">Lainnya</h2>
                        <p class="text-xs text-slate-400 mt-1">Modul sedang disiapkan...</p>
                    </div>
                    <div class="text-4xl grayscale">⏳</div>
                </button>
            </div>
        </div>


    {{-- ========================================== --}}
    {{-- LAYAR 2: MENU PEMBELAJARAN                 --}}
    {{-- ========================================== --}}
    @elseif($step === 'menu')
        <div class="max-w-md mx-auto p-6 pt-8 animate-fade-in">
            
            <button wire:click="goBack" class="mb-8 flex items-center gap-2 text-sm font-bold text-slate-400 hover:text-slate-700 transition-colors active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                Kembali
            </button>

            <h1 class="text-3xl font-black text-slate-800 tracking-tight mb-2">Program {{ $selectedJob }}</h1>
            <p class="text-sm text-slate-500 mb-8 font-medium">Pilih modul pembelajaran di bawah ini</p>

            <div class="grid gap-4">
                <button wire:click="openFlashcard" class="bg-indigo-600 text-white p-5 rounded-2xl shadow-md hover:bg-indigo-700 hover:shadow-xl transition-all active:scale-95 flex items-center gap-4 text-left">
                    <div class="bg-white/20 p-3 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg">Belajar Kanji</h3>
                        <p class="text-indigo-200 text-xs mt-0.5">Hafalan kosakata spesifik</p>
                    </div>
                </button>

                <button class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 flex items-center gap-4 text-left opacity-60">
                    <div class="bg-slate-100 p-3 rounded-xl">
                        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-slate-700">Kuis Kanji</h3>
                        <p class="text-slate-400 text-xs mt-0.5">Uji kemampuanmu (Segera)</p>
                    </div>
                </button>

                @if($selectedJob === 'Driver')
                    <button class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 flex items-center gap-4 text-left opacity-60 mt-4 border-t-4 border-t-amber-400">
                        <div class="bg-amber-50 p-3 rounded-xl">
                            <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-700">Gaimen Kirikae</h3>
                            <p class="text-slate-400 text-xs mt-0.5">Simulasi tes teori SIM (Segera)</p>
                        </div>
                    </button>
                @endif
            </div>
        </div>


    {{-- ========================================== --}}
    {{-- LAYAR 3: FLASHCARD (BELAJAR KANJI)         --}}
    {{-- ========================================== --}}
    @elseif($step === 'flashcard')
        <div class="flex flex-col items-center justify-center min-h-[100dvh] p-4 sm:p-6 animate-fade-in relative">
            
            <div class="w-72 sm:w-80 flex justify-between items-center mb-6">
                <button wire:click="goBack" class="flex items-center gap-1 text-xs font-bold text-slate-500 bg-white px-3 py-2 rounded-full shadow-sm hover:text-slate-800 active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Menu
                </button>
                <div class="text-xs font-bold text-slate-400 tracking-widest uppercase bg-white px-3 py-2 rounded-full shadow-sm border border-slate-100">
                    {{ $selectedJob }}
                </div>
            </div>
            
            @if(count($kanjis) > 0)
                @php
                    // Ambil urutan acak yang sudah kita buat di PHP
                    // Modulo memastikan kalau kanjinya lebih banyak dari warna, warnanya berulang dengan aman
                    $randomKey = $randomizedThemes[$index % count($randomizedThemes)];
                    
                    $currentBg = $bgColors[$randomKey];
                    $currentText = $textColors[$randomKey];
                @endphp

                <div wire:click="flip" class="group w-72 h-[26rem] sm:w-80 sm:h-[30rem] shrink-0 [perspective:1000px] cursor-pointer mx-auto">
                    <div class="relative w-full h-full transition-all duration-700 ease-in-out [transform-style:preserve-3d] {{ $isFlipped ? '[transform:rotateY(180deg)]' : '' }}">

                        <div class="absolute inset-0 flex flex-col items-center justify-center bg-white border border-slate-100 rounded-[2.5rem] shadow-xl [backface-visibility:hidden] p-6 text-center">
                            <span class="absolute top-6 px-4 py-1 text-[10px] font-bold tracking-[0.2em] text-slate-400 uppercase border border-slate-200 rounded-full">
                                {{ $index + 1 }} / {{ count($kanjis) }}
                            </span>
                            
                            <h1 class="text-[8rem] sm:text-[10rem] font-serif font-black text-transparent bg-clip-text bg-gradient-to-br {{ $currentText }} leading-none mt-4">
                                {{ $kanjis[$index]->character }}
                            </h1>
                            
                            <div class="absolute bottom-6 flex flex-col items-center gap-1 opacity-70 animate-bounce">
                                <span class="text-[10px] font-semibold text-slate-400">Tap untuk membalik</span>
                            </div>
                        </div>

                        <div class="absolute inset-0 flex flex-col bg-gradient-to-br {{ $currentBg }} text-white rounded-[2.5rem] shadow-2xl [transform:rotateY(180deg)] [backface-visibility:hidden] p-5 overflow-hidden transition-colors duration-500">
                            
                            <div class="h-full w-full overflow-y-auto pr-1 custom-scrollbar">
                                
                                <div class="text-center mb-5 mt-2">
                                    <h2 class="text-3xl font-extrabold drop-shadow-md leading-tight">
                                        {{ $kanjis[$index]->indonesian_meaning ?: $kanjis[$index]->english_meaning }}
                                    </h2>
                                    
                                    @if($kanjis[$index]->indonesian_meaning && $kanjis[$index]->english_meaning)
                                        <div class="mt-2">
                                            <span class="text-xs font-bold text-white/90 uppercase tracking-widest bg-black/20 backdrop-blur-sm px-3 py-1.5 rounded-full shadow-inner border border-white/10">
                                                🇬🇧 {{ $kanjis[$index]->english_meaning }}
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <div class="w-full flex gap-2 mb-6">
                                    <div class="flex-1 bg-black/15 backdrop-blur-md rounded-2xl p-3 border border-white/20 shadow-inner">
                                        <span class="text-[9px] font-bold text-white/70 uppercase tracking-widest mb-1 block">Kun (Jepang)</span>
                                        <span class="text-sm font-bold break-words">{{ $kanjis[$index]->kunyomi ?: '-' }}</span>
                                    </div>
                                    <div class="flex-1 bg-black/15 backdrop-blur-md rounded-2xl p-3 border border-white/20 shadow-inner">
                                        <span class="text-[9px] font-bold text-white/70 uppercase tracking-widest mb-1 block">On (China)</span>
                                        <span class="text-sm font-bold break-words">{{ $kanjis[$index]->onyomi ?: '-' }}</span>
                                    </div>
                                </div>

                                @if(count($kanjis[$index]->vocabularies) > 0)
                                    <div class="mb-6">
                                        <div class="flex items-center gap-2 mb-3 border-b border-white/20 pb-1">
                                            <svg class="w-4 h-4 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            <span class="text-[10px] font-bold uppercase tracking-widest opacity-80">Kosakata</span>
                                        </div>
                                        
                                        <div class="space-y-2">
                                            @foreach($kanjis[$index]->vocabularies as $v)
                                                <div class="flex justify-between items-center bg-black/10 p-2.5 rounded-xl border border-white/10 hover:bg-black/20 transition-colors">
                                                    <div>
                                                        <span class="font-bold text-lg leading-none block">{{ $v->word }}</span>
                                                        <span class="text-[10px] text-white/80">{{ $v->reading }}</span>
                                                    </div>
                                                    <span class="text-xs font-semibold text-right max-w-[50%] leading-tight">{{ $v->meaning }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if(count($kanjis[$index]->sentences) > 0)
                                    <div class="mb-4">
                                        <div class="flex items-center gap-2 mb-3 border-b border-white/20 pb-1">
                                            <svg class="w-4 h-4 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                            <span class="text-[10px] font-bold uppercase tracking-widest opacity-80">Contoh Kalimat</span>
                                        </div>

                                        <div class="space-y-2.5">
                                            @foreach($kanjis[$index]->sentences as $s)
                                                <div class="bg-white/10 p-3 rounded-xl border border-white/5">
                                                    <p class="text-sm font-semibold mb-1.5 leading-snug">{{ $s->sentence_jp }}</p>
                                                    <p class="text-[11px] font-medium opacity-90 italic">"{{ $s->sentence_en }}"</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex gap-3 w-72 sm:w-80 mx-auto">
                    <button wire:click="previous" class="flex-1 flex items-center justify-center gap-2 py-4 rounded-2xl text-sm font-bold transition-all active:scale-95 {{ $index == 0 ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-white text-slate-700 shadow-md hover:shadow-lg hover:-translate-y-1' }}" {{ $index == 0 ? 'disabled' : '' }}>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg> Mundur
                    </button>
                    <button wire:click="next" class="flex-1 flex items-center justify-center gap-2 py-4 rounded-2xl text-sm font-bold transition-all active:scale-95 {{ $index == count($kanjis) - 1 ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-slate-900 text-white shadow-md hover:shadow-lg hover:bg-slate-800 hover:-translate-y-1' }}" {{ $index == count($kanjis) - 1 ? 'disabled' : '' }}>
                        Lanjut <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
                
            @else
                <div class="text-center p-8 bg-white rounded-3xl shadow-sm border border-slate-200 w-72 sm:w-80 mx-auto mt-10">
                    <p class="text-lg font-bold text-slate-700">Data Kosong</p>
                    <p class="text-sm text-slate-500 mt-2">Belum ada kanji untuk kategori <b>{{ $selectedJob }}</b>.</p>
                </div>
            @endif
        </div>
    @endif

</div>