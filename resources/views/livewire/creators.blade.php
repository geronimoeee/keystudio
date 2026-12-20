<div>
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-16 text-center border-b-8 border-black pb-12">
            <div
                class="inline-flex items-center gap-2 bg-yellow-400 text-black px-4 py-2 font-black uppercase text-sm border-4 border-black mb-8 shadow-[4px_4px_0px_0px_#000] transform -rotate-1">
                <i class="fa-solid fa-star text-red-500"></i> Elite Talent Pool
            </div>
            <h1
                class="text-6xl md:text-8xl lg:text-[7rem] font-display font-black uppercase tracking-tighter mb-6 leading-none">
                DIREKTORI <br class="md:hidden">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-orange-400"
                    style="-webkit-text-stroke: 2px black;">KREATOR</span>
            </h1>
            <p
                class="text-xl md:text-2xl font-bold text-gray-700 max-w-3xl mx-auto border-l-8 border-black pl-6 py-2 bg-gray-50 text-left md:text-center md:border-l-0 md:border-y-8 md:pl-0">
                Temukan talenta terbaik, lihat portofolio, dan bangun relasi dengan para kreator unggulan.
            </p>
        </div>
        <div class="bg-blue-100 border-4 border-black p-8 shadow-[8px_8px_0px_0px_#000] mb-16 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 opacity-20 pointer-events-none transform rotate-12">
                <i class="fa-solid fa-users text-[12rem] text-blue-300"></i>
            </div>
            <div class="flex flex-col md:flex-row gap-6 relative z-10">
                <div class="flex-1 relative">
                    <input wire:model.live.debounce.500ms="search" type="text"
                        placeholder="Cari nama atau profesi..."
                        class="w-full h-14 pl-12 pr-4 bg-gray-50 border-2 border-black text-lg font-bold placeholder-gray-400 focus:outline-none focus:bg-white focus:shadow-hard transition-all">
                    <i class="fa-solid fa-search absolute left-4 top-4 text-xl text-gray-400"></i>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3 mt-6 pt-6 border-t-2 border-black/20 relative z-10">
                <span class="text-xs font-black uppercase font-mono text-gray-700 mr-2">Filter Cepat:</span>
                @foreach (['all' => '⚡ Semua Kreator', 'has_services' => '💼 Ada Jasa / Wirausaha', 'top_xp' => '🏆 Top XP Leaderboard'] as $key => $text)
                    <button wire:click="$set('filter', '{{ $key }}')"
                        aria-pressed="{{ $filter === $key ? 'true' : 'false' }}"
                        class="px-3.5 py-1.5 text-xs font-black uppercase border-2 border-black transition-all {{ $filter === $key ? 'bg-black text-white' : 'bg-white text-black shadow-[2px_2px_0px_0px_#000] hover:bg-yellow-200' }}">{{ $text }}</button>
                @endforeach
            </div>
        </div>
        <div wire:loading class="w-full flex justify-center my-12">
            <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-black"></div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse ($users as $u)
                <div wire:key="u-{{ $u->id }}" class="contents">
                    <div
                        class="relative bg-white border-4 border-black flex flex-col shadow-[8px_8px_0px_0px_#000] hover:-translate-y-2 hover:shadow-[12px_12px_0px_0px_#000] transition-all duration-300 group overflow-hidden">
                        <div
                            class="absolute -top-3 left-1/2 transform -translate-x-1/2 w-16 h-6 bg-white border-4 border-black rounded-full z-20">
                        </div>
                        <div class="relative h-28 bg-gray-200 border-b-4 border-black overflow-hidden mt-2">
                            <div
                                class="w-full h-full bg-[radial-gradient(#000_1px,transparent_1px)] [background-size:16px_16px] opacity-20 bg-blue-100">
                            </div>
                            <div class="absolute -bottom-10 left-1/2 transform -translate-x-1/2">
                                <img src="{{ $u->avatarUrl() }}"
                                    class="w-20 h-20 border-4 border-black bg-white object-cover shadow-[4px_4px_0px_0px_#000] rounded-none transform rotate-3 group-hover:rotate-0 transition-transform">
                            </div>
                        </div>
                        <div class="pt-14 pb-6 px-4 text-center flex-1 flex flex-col bg-yellow-50">
                            <h3 class="font-black text-2xl leading-tight truncate uppercase mb-2"
                                title="{{ $u->name }}">
                                {{ $u->name }}
                            </h3>
                            <div
                                class="flex items-center justify-center gap-1 mt-1 text-[10px] font-bold uppercase tracking-wider text-black mb-3">
                                <span class="text-xl"
                                    title="Level {{ $u->level() }}">{{ $u->level() > 1 ? '🛡️' : '🔰' }}</span>
                                <span
                                    class="bg-black text-white px-2 py-1 border-2 border-black shadow-[2px_2px_0px_0px_#000]">{{ $u->levelTitle() }}</span>
                            </div>
                            <p
                                class="text-sm font-bold text-gray-700 mt-6 line-clamp-2 leading-relaxed flex-1 italic bg-white p-3 border-2 border-black relative">
                                <span class="absolute -top-3 -left-2 text-2xl text-gray-400">"</span>
                                {{ $u->bio ?: 'Belum ada deskripsi bio.' }}
                            </p>
                            <div class="grid grid-cols-3 gap-2 mt-6 pt-4 border-t-4 border-black">
                                <div class="text-center">
                                    <p class="text-2xl font-black">{{ $u->projects_count }}</p>
                                    <p class="text-[9px] font-black text-gray-500 uppercase tracking-wider font-mono">
                                        Karya</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-black text-emerald-600">{{ $u->services_count }}</p>
                                    <p class="text-[9px] font-black text-gray-500 uppercase tracking-wider font-mono">
                                        Jasa</p>
                                </div>
                                <div class="text-center">
                                    <p class="text-2xl font-black text-blue-600">{{ $u->xp() }}</p>
                                    <p class="text-[9px] font-black text-gray-500 uppercase tracking-wider font-mono">XP
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="p-0 border-t-4 border-black bg-black">
                            <a href="/u/{{ $u->id }}"
                                class="block w-full py-4 bg-lime-400 text-black font-black text-lg uppercase text-center border-0 hover:bg-yellow-400 hover:text-black transition-colors flex items-center justify-center gap-2">
                                View ID <i class="fa-solid fa-address-card"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center font-black uppercase bg-white border-4 border-black p-10">Belum ada
                    kreator yang cocok</p>
            @endforelse
        </div>
        <div class="mt-12">{{ $users->links() }}</div>
    </div>
</div>
