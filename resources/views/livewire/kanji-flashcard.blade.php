<div class="flex flex-col items-center justify-center min-h-screen bg-slate-50 p-4 font-sans antialiased">
        
    @if(count($kanjis) > 0)
        @php
            // Logika Modulo (%): Memastikan warna akan terus berulang 
            // walaupun jumlah kanji lebih banyak dari jumlah warna di array
            $themeIndex = $index % count($bgColors);
            $currentBg = $bgColors[$themeIndex];
            $currentText = $textColors[$themeIndex];
        @endphp

        <div class="mb-6 text-sm font-bold text-slate-400 tracking-widest uppercase">
            Kartu {{ $index + 1 }} dari {{ count($kanjis) }}
        </div>

        <div wire:click="flip" class="group w-84 h-[28rem] sm:w-96 [perspective:1000px] cursor-pointer">
            <div class="relative w-full h-full transition-all duration-700 ease-in-out [transform-style:preserve-3d] {{ $isFlipped ? '[transform:rotateY(180deg)]' : '' }}">

                <div class="absolute inset-0 flex flex-col items-center justify-center bg-white border border-slate-100 rounded-[2.5rem] shadow-lg [backface-visibility:hidden] hover:shadow-2xl transition-shadow duration-300">
                    
                    <span class="absolute top-8 px-4 py-1 text-[10px] font-bold tracking-[0.2em] text-slate-400 uppercase border border-slate-200 rounded-full">
                        {{ $kanjis[$index]->category ?? 'General' }}
                    </span>
                    
                    <h1 class="text-[11rem] font-serif font-black text-transparent bg-clip-text bg-gradient-to-br {{ $currentText }} drop-shadow-sm leading-none transition-colors duration-500">
                        {{ $kanjis[$index]->character }}
                    </h1>
                    
                    <div class="absolute bottom-8 flex flex-col items-center gap-1 opacity-60 group-hover:opacity-100 transition-opacity animate-bounce">
                        <span class="text-xs font-semibold text-slate-400">Klik untuk membalik</span>
                    </div>
                </div>

                <div class="absolute inset-0 flex flex-col items-center justify-center bg-gradient-to-br {{ $currentBg }} text-white rounded-[2.5rem] shadow-2xl [transform:rotateY(180deg)] [backface-visibility:hidden] p-8 text-center transition-colors duration-500">
                    
                    <h2 class="text-4xl font-extrabold mb-8 drop-shadow-md">{{ $kanjis[$index]->meaning }}</h2>

                    <div class="w-full flex gap-3 mb-8">
                        <div class="flex-1 bg-white/20 backdrop-blur-md rounded-2xl p-4 border border-white/30 shadow-inner">
                            <span class="text-[10px] font-bold text-white/70 uppercase tracking-widest mb-1 block">Kun</span>
                            <span class="text-xl font-semibold">{{ $kanjis[$index]->kunyomi ?: '-' }}</span>
                        </div>

                        <div class="flex-1 bg-white/20 backdrop-blur-md rounded-2xl p-4 border border-white/30 shadow-inner">
                            <span class="text-[10px] font-bold text-white/70 uppercase tracking-widest mb-1 block">On</span>
                            <span class="text-xl font-semibold">{{ $kanjis[$index]->onyomi ?: '-' }}</span>
                        </div>
                    </div>

                    <div class="w-full pt-6 border-t border-white/30">
                        <p class="text-sm font-medium text-white/90 leading-relaxed italic drop-shadow-sm">
                            "{!! nl2br(e($kanjis[$index]->example)) !!}"
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-10 flex gap-4 w-full max-w-sm px-4">
            <button 
                wire:click="previous" 
                class="flex-1 flex items-center justify-center gap-2 py-4 rounded-2xl font-bold transition-all active:scale-95 
                {{ $index == 0 ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-white text-slate-700 shadow-md hover:shadow-lg hover:-translate-y-1' }}"
                {{ $index == 0 ? 'disabled' : '' }}
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Mundur
            </button>

            <button 
                wire:click="next" 
                class="flex-1 flex items-center justify-center gap-2 py-4 rounded-2xl font-bold transition-all active:scale-95 
                {{ $index == count($kanjis) - 1 ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-slate-900 text-white shadow-md hover:shadow-lg hover:bg-slate-800 hover:-translate-y-1' }}"
                {{ $index == count($kanjis) - 1 ? 'disabled' : '' }}
            >
                Lanjut
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>
        
    @else
        <div class="text-center p-12 bg-white rounded-3xl shadow-sm border border-slate-200">
            <p class="text-lg font-bold text-slate-700">Belum ada kartu</p>
            <p class="text-sm text-slate-500 mt-2">Silakan input data melalui admin.</p>
        </div>
    @endif

</div>