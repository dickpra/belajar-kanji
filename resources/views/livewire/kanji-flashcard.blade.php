<div class="flex flex-col items-center justify-center min-h-screen bg-[#F8F9FA] p-4 font-sans antialiased text-slate-800">
    
    @if(count($kanjis) > 0)
        <div wire:click="flip" class="group w-84 h-[28rem] sm:w-96 [perspective:1000px] cursor-pointer">
            <div class="relative w-full h-full transition-all duration-500 ease-out [transform-style:preserve-3d] {{ $isFlipped ? '[transform:rotateY(180deg)]' : '' }}">

                <div class="absolute inset-0 flex flex-col items-center justify-center bg-white border border-slate-200 rounded-[2rem] shadow-sm [backface-visibility:hidden] hover:shadow-md transition-shadow">
                    
                    <span class="absolute top-8 text-[10px] font-bold tracking-[0.2em] text-slate-400 uppercase">
                        {{ $kanjis[$index]->category ?? 'General' }}
                    </span>
                    
                    <h1 class="text-[11rem] font-serif text-slate-900 leading-none">
                        {{ $kanjis[$index]->character }}
                    </h1>
                    
                    <div class="absolute bottom-8 flex flex-col items-center gap-1 opacity-50 group-hover:opacity-100 transition-opacity">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path></svg>
                        <span class="text-xs font-medium text-slate-500">Tap to flip</span>
                    </div>
                </div>

                <div class="absolute inset-0 flex flex-col items-center justify-center bg-slate-900 text-white border border-slate-800 rounded-[2rem] shadow-xl [transform:rotateY(180deg)] [backface-visibility:hidden] p-8 text-center">
                    
                    <h2 class="text-3xl font-bold tracking-tight mb-8">{{ $kanjis[$index]->meaning }}</h2>

                    <div class="w-full flex gap-4 mb-8">
                        <div class="flex-1 bg-slate-800/50 border border-slate-700/50 rounded-2xl p-4 flex flex-col items-center justify-center">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Kun</span>
                            <span class="text-lg font-medium text-slate-200">{{ $kanjis[$index]->kunyomi ?: '-' }}</span>
                        </div>

                        <div class="flex-1 bg-slate-800/50 border border-slate-700/50 rounded-2xl p-4 flex flex-col items-center justify-center">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">On</span>
                            <span class="text-lg font-medium text-slate-200">{{ $kanjis[$index]->onyomi ?: '-' }}</span>
                        </div>
                    </div>

                    <div class="w-full pt-6 border-t border-slate-800">
                        <p class="text-sm font-light text-slate-400 leading-relaxed">
                            "{!! nl2br(e($kanjis[$index]->example)) !!}"
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-12">
            <button wire:click="next" class="flex items-center gap-3 px-8 py-3.5 bg-white border border-slate-200 text-slate-700 text-sm font-semibold rounded-full shadow-sm hover:bg-slate-50 hover:text-slate-900 hover:border-slate-300 hover:shadow transition-all active:scale-95">
                Next Kanji
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
        </div>
        
    @else
        <div class="text-center p-12 bg-white rounded-[2rem] shadow-sm border border-slate-100 max-w-sm">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-800">Tidak ada kartu</h3>
            <p class="text-sm text-slate-500 mt-2 leading-relaxed">Belum ada data kanji yang tersedia. Silakan tambahkan melalui dashboard admin.</p>
        </div>
    @endif

</div>