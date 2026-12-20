@extends('layouts.app')
@section('content')
    <div class="w-full min-h-screen bg-white font-sans text-gray-900 selection:bg-black selection:text-lime-400">
        <section class="relative border-b-8 border-black bg-yellow-400 overflow-hidden">
            <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none"></div>
            <div
                class="absolute top-20 right-20 w-16 h-16 bg-blue-500 border-4 border-black rounded-full animate-float shadow-hard hidden lg:block">
            </div>
            <div class="absolute bottom-40 left-10 w-24 h-24 bg-pink-500 border-4 border-black animate-float shadow-hard hidden lg:block"
                style="animation-delay: 2s; transform: rotate(15deg);"></div>
            <div class="absolute top-40 left-1/2 w-12 h-12 bg-lime-400 border-4 border-black animate-float shadow-hard hidden lg:block"
                style="animation-delay: 1s; transform: rotate(45deg);"></div>
            <div class="max-w-[1800px] mx-auto grid grid-cols-1 lg:grid-cols-2 min-h-[90vh] relative z-10">
                <div
                    class="flex flex-col justify-center px-6 py-20 lg:px-16 bg-white/90 backdrop-blur-sm border-r-0 lg:border-r-8 border-black relative">
                    <div
                        class="inline-flex items-center gap-3 self-start bg-black text-white px-6 py-3 text-sm font-black uppercase tracking-widest border-4 border-black mb-10 shadow-hard transform -rotate-2 hover:rotate-0 transition-transform">
                        <div class="w-3 h-3 bg-lime-400 rounded-full animate-pulse border border-black"></div>
                        Premium Creator Archive
                    </div>
                    <h1
                        class="text-5xl sm:text-7xl md:text-[7rem] font-black leading-[0.85] uppercase tracking-tighter mb-8 relative">
                        <span class="block transform -rotate-1 mb-2">Elevate</span>
                        <span class="block transform rotate-1 mb-2 text-outline drop-shadow-[4px_4px_0px_#000]">Your</span>
                        <span
                            class="block transform -rotate-2 text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 drop-shadow-[4px_4px_0px_#000]">Legacy.</span>
                    </h1>
                    <p
                        class="text-xl md:text-2xl font-bold text-gray-800 max-w-2xl mb-12 leading-relaxed border-l-8 border-purple-500 pl-8 bg-gray-50/80 p-4">
                        Platform eksklusif untuk memamerkan maha karya, portofolio, dan inovasi terbaik dari talenta kreatif
                        di seluruh dunia.
                    </p>
                    <div class="flex flex-wrap gap-6 items-center">
                        <a href="/explore"
                            class="px-10 py-5 bg-black text-white font-black text-xl uppercase border-4 border-black transition-all shadow-hard shadow-hard-hover flex items-center gap-3 group">
                            Jelajahi Karya <i
                                class="fa-solid fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
                        </a>
                        <a href="/kreator/register"
                            class="px-10 py-5 bg-lime-400 text-black font-black text-xl uppercase border-4 border-black transition-all shadow-hard shadow-hard-hover flex items-center gap-3">
                            Join The Elite <i class="fa-solid fa-star"></i>
                        </a>
                    </div>
                    <div class="mt-16 pt-8 border-t-4 border-black flex flex-wrap gap-6 sm:gap-8 items-center">
                        <div>
                            <div class="text-3xl sm:text-4xl font-black">{{ number_format($stats['projects']) }}+</div>
                            <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Curated Projects</div>
                        </div>
                        <div class="w-1.5 h-10 bg-black transform rotate-12 hidden sm:block"></div>
                        <div>
                            <div class="text-3xl sm:text-4xl font-black text-blue-600">{{ number_format($stats['views']) }}+
                            </div>
                            <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Global Views</div>
                        </div>
                        <div class="w-1.5 h-10 bg-black transform rotate-12 hidden sm:block"></div>
                        <div>
                            <div class="text-3xl sm:text-4xl font-black text-amber-500">
                                {{ \App\Models\Service::published()->count() }}+</div>
                            <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Jasa & Produk</div>
                        </div>
                    </div>
                </div>
                <div class="relative flex items-center justify-center p-10 bg-transparent overflow-hidden">
                    @if ($pick)
                        <div class="relative w-full max-w-xl group perspective-1000 animate-float z-20">
                            <div
                                class="absolute inset-0 bg-pink-500 border-4 border-black rounded-[2rem] transform translate-x-6 translate-y-6">
                            </div>
                            <div
                                class="absolute inset-0 bg-blue-500 border-4 border-black rounded-[2rem] transform translate-x-3 translate-y-3">
                            </div>
                            <a href="/project/{{ $pick->slug }}"
                                class="relative block bg-white border-4 border-black rounded-[2rem] overflow-hidden z-30 transition-transform duration-300 group-hover:-translate-y-4 h-full flex flex-col shadow-2xl">
                                <div
                                    class="relative h-96 bg-gray-200 border-b-4 border-black overflow-hidden group-hover:bg-black transition-colors">
                                    <img src="{{ $pick->thumbUrl() }}"
                                        class="w-full h-full object-cover group-hover:scale-110 group-hover:opacity-80 transition duration-700">
                                    <div
                                        class="absolute top-6 left-6 bg-yellow-400 text-black px-4 py-2 text-sm font-black border-4 border-black uppercase shadow-hard transform -rotate-3">
                                        🌟 Editor's Pick
                                    </div>
                                </div>
                                <div class="p-8 bg-white flex-1 flex flex-col justify-between relative">
                                    <div
                                        class="absolute -top-6 right-4 sm:right-8 max-w-[calc(100%-2rem)] truncate bg-white border-4 border-black px-3 sm:px-4 py-2 font-black uppercase text-[11px] sm:text-sm shadow-hard">
                                        {{ $pick->category }}
                                    </div>
                                    <div>
                                        <h2
                                            class="font-black text-4xl uppercase leading-none line-clamp-2 mb-4 hover:text-blue-600 transition-colors">
                                            {{ $pick->title }}</h2>
                                        <p class="text-gray-600 font-bold mb-6 line-clamp-2">{{ $pick->summary }}</p>
                                    </div>
                                    <div class="flex justify-between items-end pt-6 border-t-4 border-black">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $pick->user->avatarUrl() }}"
                                                class="w-14 h-14 rounded-full border-4 border-black object-cover shadow-[4px_4px_0px_0px_#000]">
                                            <div>
                                                <div class="font-black text-sm uppercase">{{ $pick->user->name }}</div>
                                                <div
                                                    class="text-xs font-bold text-gray-500 bg-gray-100 px-2 border border-black mt-1 inline-block">
                                                    Top Creator</div>
                                            </div>
                                        </div>
                                        <div
                                            class="flex gap-4 text-sm font-black bg-gray-100 px-3 py-2 border-2 border-black rounded-lg">
                                            <span class="flex items-center gap-2"><i
                                                    class="fa-solid fa-heart text-red-500 text-lg"></i>
                                                {{ $pick->likes_count }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @else
                        <div
                            class="relative z-20 w-full max-w-xl bg-white border-4 border-black rounded-[2rem] p-10 text-center shadow-[8px_8px_0px_0px_#000]">
                            <p class="text-2xl font-black uppercase mb-4">Belum ada karya</p>
                            <a href="/kreator/projects/create"
                                class="inline-block px-6 py-3 bg-lime-400 border-4 border-black font-black uppercase">Unggah
                                yang pertama</a>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <div class="bg-black text-white border-b-8 border-black py-6 overflow-hidden whitespace-nowrap relative z-20">
            <div class="inline-flex animate-marquee-fast">
                <span class="text-4xl md:text-5xl font-black uppercase mx-8 flex items-center gap-6"
                    style="-webkit-text-stroke: 1.5px white; color: transparent;">
                    KARYA KREATOR <span class="text-lime-400" style="-webkit-text-stroke: 0; color: #A3E635;">✦</span>
                    HIGH-CLASS PORTFOLIO <span class="text-yellow-400"
                        style="-webkit-text-stroke: 0; color: #FACC15;">✦</span>
                    JASA & WIRAUSAHA <span class="text-pink-500" style="-webkit-text-stroke: 0; color: #EC4899;">✦</span>
                    EVENT & ARTIKEL <span class="text-cyan-400" style="-webkit-text-stroke: 0; color: #22D3EE;">✦</span>
                </span>
                <span class="text-4xl md:text-5xl font-black uppercase mx-8 flex items-center gap-6"
                    style="-webkit-text-stroke: 1.5px white; color: transparent;">
                    KARYA KREATOR <span class="text-lime-400" style="-webkit-text-stroke: 0; color: #A3E635;">✦</span>
                    HIGH-CLASS PORTFOLIO <span class="text-yellow-400"
                        style="-webkit-text-stroke: 0; color: #FACC15;">✦</span>
                    JASA & WIRAUSAHA <span class="text-pink-500" style="-webkit-text-stroke: 0; color: #EC4899;">✦</span>
                    EVENT & ARTIKEL <span class="text-cyan-400" style="-webkit-text-stroke: 0; color: #22D3EE;">✦</span>
                </span>
                <span class="text-4xl md:text-5xl font-black uppercase mx-8 flex items-center gap-6"
                    style="-webkit-text-stroke: 1.5px white; color: transparent;">
                    KARYA KREATOR <span class="text-lime-400" style="-webkit-text-stroke: 0; color: #A3E635;">✦</span>
                    HIGH-CLASS PORTFOLIO <span class="text-yellow-400"
                        style="-webkit-text-stroke: 0; color: #FACC15;">✦</span>
                    JASA & WIRAUSAHA <span class="text-pink-500" style="-webkit-text-stroke: 0; color: #EC4899;">✦</span>
                    EVENT & ARTIKEL <span class="text-cyan-400" style="-webkit-text-stroke: 0; color: #22D3EE;">✦</span>
                </span>
                <span class="text-4xl md:text-5xl font-black uppercase mx-8 flex items-center gap-6"
                    style="-webkit-text-stroke: 1.5px white; color: transparent;">
                    KARYA KREATOR <span class="text-lime-400" style="-webkit-text-stroke: 0; color: #A3E635;">✦</span>
                    HIGH-CLASS PORTFOLIO <span class="text-yellow-400"
                        style="-webkit-text-stroke: 0; color: #FACC15;">✦</span>
                    JASA & WIRAUSAHA <span class="text-pink-500" style="-webkit-text-stroke: 0; color: #EC4899;">✦</span>
                    EVENT & ARTIKEL <span class="text-cyan-400" style="-webkit-text-stroke: 0; color: #22D3EE;">✦</span>
                </span>
                <span class="text-4xl md:text-5xl font-black uppercase mx-8 flex items-center gap-6"
                    style="-webkit-text-stroke: 1.5px white; color: transparent;">
                    KARYA KREATOR <span class="text-lime-400" style="-webkit-text-stroke: 0; color: #A3E635;">✦</span>
                    HIGH-CLASS PORTFOLIO <span class="text-yellow-400"
                        style="-webkit-text-stroke: 0; color: #FACC15;">✦</span>
                    JASA & WIRAUSAHA <span class="text-pink-500" style="-webkit-text-stroke: 0; color: #EC4899;">✦</span>
                    EVENT & ARTIKEL <span class="text-cyan-400" style="-webkit-text-stroke: 0; color: #22D3EE;">✦</span>
                </span>
                <span class="text-4xl md:text-5xl font-black uppercase mx-8 flex items-center gap-6"
                    style="-webkit-text-stroke: 1.5px white; color: transparent;">
                    KARYA KREATOR <span class="text-lime-400" style="-webkit-text-stroke: 0; color: #A3E635;">✦</span>
                    HIGH-CLASS PORTFOLIO <span class="text-yellow-400"
                        style="-webkit-text-stroke: 0; color: #FACC15;">✦</span>
                    JASA & WIRAUSAHA <span class="text-pink-500" style="-webkit-text-stroke: 0; color: #EC4899;">✦</span>
                    EVENT & ARTIKEL <span class="text-cyan-400" style="-webkit-text-stroke: 0; color: #22D3EE;">✦</span>
                </span>
            </div>
        </div>

        <section class="py-24 px-6 max-w-[1800px] mx-auto">
            <div class="text-center mb-16">
                <div
                    class="inline-flex items-center gap-2 bg-lime-400 text-black px-4 py-2 font-black uppercase text-sm border-4 border-black mb-4 shadow-hard transform -rotate-1">
                    <i class="fa-solid fa-microscope text-lg"></i> Ekosistem Kreator & Rekayasa Modern
                </div>
                <h2 class="text-5xl md:text-7xl font-black uppercase leading-none mb-6">Why We Are <br><span
                        class="text-blue-600 border-b-8 border-yellow-400">Different.</span></h2>
                <p class="text-xl font-bold text-gray-600 max-w-3xl mx-auto">Bukan sekadar tempat menyimpan file. Ini
                    adalah arena inovasi, dan portofolio berstandar industri.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">


                <div
                    class="bg-cyan-100 border-4 border-black p-8 shadow-[8px_8px_0px_0px_#000] hover:-translate-y-2 transition-transform flex flex-col justify-between group">
                    <div>
                        <div
                            class="w-16 h-16 bg-white border-4 border-black flex items-center justify-center text-3xl mb-6 shadow-[4px_4px_0px_0px_#000] group-hover:bg-cyan-400 transition-colors">
                            <i class="fa-solid fa-gamepad text-cyan-500 group-hover:text-black"></i>
                        </div>
                        <div
                            class="inline-block bg-cyan-400 text-black text-[11px] font-black px-2.5 py-1 border-2 border-black uppercase mb-3 shadow-[2px_2px_0px_0px_#000]">
                            XP & Toko Hadiah
                        </div>
                        <h3 class="text-2xl font-black uppercase mb-3">Gamification Arena</h3>
                        <p class="text-sm font-medium text-gray-700 leading-relaxed mb-6">Kumpulkan XP dari karya dan
                            likes, raih badge eksklusif, taklukkan leaderboard, dan tukarkan KeyCoins dengan rewards nyata.
                        </p>
                    </div>
                    <a href="/kreator/rewards"
                        class="font-black text-xs uppercase bg-black text-white px-4 py-2.5 border-2 border-black hover:bg-cyan-400 hover:text-black transition-colors inline-flex items-center justify-between shadow-[2px_2px_0px_0px_#000]">
                        Rewards Hub <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <div
                    class="bg-lime-100 border-4 border-black p-8 shadow-[8px_8px_0px_0px_#000] hover:-translate-y-2 transition-transform flex flex-col justify-between group">
                    <div>
                        <div
                            class="w-16 h-16 bg-white border-4 border-black flex items-center justify-center text-3xl mb-6 shadow-[4px_4px_0px_0px_#000] group-hover:bg-lime-400 transition-colors">
                            <i class="fa-solid fa-gem text-lime-500 group-hover:text-black"></i>
                        </div>
                        <div
                            class="inline-block bg-lime-400 text-black text-[11px] font-black px-2.5 py-1 border-2 border-black uppercase mb-3 shadow-[2px_2px_0px_0px_#000]">
                            Neobrutalism UX
                        </div>
                        <h3 class="text-2xl font-black uppercase mb-3">Elite Showcase</h3>
                        <p class="text-sm font-medium text-gray-700 leading-relaxed mb-6">Antarmuka visual bold & responsif
                            memastikan proyek aplikasi, startup, dan inovasimu mencuri perhatian para recruiter.</p>
                    </div>
                    <a href="/explore"
                        class="font-black text-xs uppercase bg-black text-white px-4 py-2.5 border-2 border-black hover:bg-lime-400 hover:text-black transition-colors inline-flex items-center justify-between shadow-[2px_2px_0px_0px_#000]">
                        Explore Proyek <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
        @if ($latest->isNotEmpty())
            <section class="py-24 px-6 max-w-[1800px] mx-auto border-t-8 border-black">
                <div class="flex flex-col md:flex-row justify-between items-end mb-16 border-b-8 border-black pb-6">
                    <div>
                        <span
                            class="bg-blue-100 text-blue-800 border-4 border-blue-800 px-4 py-2 font-black uppercase mb-4 inline-block transform -rotate-2">Fresh
                            Out The Oven</span>
                        <h2 class="text-5xl md:text-8xl font-black uppercase leading-none">New <span
                                class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-cyan-500">Drops</span>
                            ⚡</h2>
                    </div>
                    <a href="/explore"
                        class="text-2xl font-black uppercase bg-black text-white px-8 py-4 border-4 border-black hover:bg-yellow-400 hover:text-black transition-colors shadow-hard shadow-hard-hover">
                        View All <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-10">
                    @foreach ($latest as $p)
                        <div class="transform hover:scale-[1.02] transition-transform">@include('partials.card')</div>
                    @endforeach
                </div>
            </section>
            <section class="py-24 bg-yellow-400 border-y-8 border-black">
                <div class="max-w-[1800px] mx-auto px-6">
                    <div class="text-center mb-20 relative overflow-hidden">
                        <div class="absolute inset-0 flex items-center justify-center opacity-10 pointer-events-none">
                            <h2 class="text-7xl md:text-[12rem] font-black uppercase">BEST</h2>
                        </div>
                        <h2 class="text-4xl md:text-8xl font-black uppercase text-black mb-6 relative z-10">🏆 Community
                            Choice</h2>
                        <p
                            class="font-bold text-sm md:text-2xl uppercase tracking-widest border-4 border-black inline-block px-4 py-2 md:px-8 md:py-4 bg-white transform rotate-1 shadow-hard relative z-10 max-w-full">
                            Highest Rated • Most Loved • Top Reviewed
                        </p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-10">
                        @forelse ($best as $p)
                            <div class="relative group transform hover:-translate-y-3 transition duration-300">
                                <div
                                    class="absolute -top-8 -left-6 z-20 w-20 h-20 bg-red-600 text-white border-4 border-black flex items-center justify-center font-black text-4xl shadow-[6px_6px_0px_0px_#000] transform -rotate-12 group-hover:rotate-12 transition">
                                    #{{ $loop->iteration }}</div>
                                @include('partials.card')
                            </div>
                        @empty
                            <p
                                class="col-span-full border-4 border-dashed border-gray-300 p-10 text-center font-black uppercase text-gray-500">
                                Belum ada karya.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        @endif
        <section class="py-24 bg-blue-50 border-b-8 border-black relative overflow-hidden">
            <div class="max-w-[1800px] mx-auto px-6">
                <div
                    class="flex flex-col md:flex-row justify-between items-start md:items-end mb-16 border-b-8 border-black pb-6 gap-6">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <span
                                class="bg-amber-400 text-black border-2 border-black px-3 py-1 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#000]">
                                <i class="fa-solid fa-store mr-1"></i> Wirausaha Kreator
                            </span>
                            <span
                                class="bg-emerald-100 text-emerald-800 border-2 border-emerald-500 px-3 py-1 font-black text-xs uppercase">
                                <i class="fa-solid fa-shield-halved mr-1"></i> 100% Karya Asli
                            </span>
                        </div>
                        <h2 class="text-4xl md:text-7xl font-black uppercase leading-none">
                            Bursa <span class="text-blue-600">Wirausaha & Jasa</span> Mandiri 💼
                        </h2>
                        <p class="text-lg font-bold text-gray-600 mt-3 max-w-3xl">
                            Katalog produk kreatif, jasa profesional, dan solusi teknologi kreator untuk kebutuhan industri
                            & UMKM.
                        </p>
                    </div>
                    <a href="/kreator/login"
                        class="text-xl font-black uppercase bg-amber-400 text-black px-8 py-4 border-4 border-black hover:bg-black hover:text-white transition-all shadow-hard shadow-hard-hover shrink-0 flex items-center gap-2">
                        <i class="fa-solid fa-store"></i> Gabung Jadi Mitra
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    @forelse ($services as $s)
                        <div
                            class="group bg-white border-4 border-black shadow-[8px_8px_0px_0px_#000] hover:shadow-[12px_12px_0px_0px_#000] hover:-translate-y-2 transition-all duration-300 flex flex-col relative overflow-hidden">
                            <a href="/services/{{ $s->slug }}"
                                class="relative h-56 border-b-4 border-black overflow-hidden bg-gray-100 block">
                                <img src="{{ $s->thumbUrl() }}" alt="{{ $s->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div
                                    class="absolute top-3 left-3 bg-yellow-400 border-2 border-black px-3 py-1 text-xs font-black uppercase shadow-sm">
                                    {{ $s->categoryLabel() }}
                                </div>
                            </a>
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">
                                        {{ $s->priceTypeLabel() }} </div>
                                    <div class="text-2xl font-black text-emerald-600 font-mono mb-3">
                                        {{ $s->priceLabel() }}
                                    </div>
                                    <h3
                                        class="text-xl font-black uppercase leading-snug mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                        <a href="/services/{{ $s->slug }}">
                                            {{ $s->title }}
                                        </a>
                                    </h3>
                                    <p class="text-sm font-medium text-gray-700 leading-relaxed line-clamp-3 mb-6">
                                        {{ $s->description }}</p>
                                </div>
                                <div class="pt-4 border-t-2 border-black flex items-center justify-between gap-3 mt-auto">
                                    <a href="/u/{{ $s->user_id }}"
                                        class="flex items-center gap-2.5 min-w-0 hover:opacity-80 transition">
                                        <img src="{{ $s->user->avatarUrl() }}"
                                            class="w-9 h-9 rounded-full border-2 border-black object-cover shrink-0">
                                        <div class="min-w-0">
                                            <div class="font-black text-xs uppercase truncate">{{ $s->user->name }}</div>
                                            <div class="text-[10px] font-bold text-gray-500 uppercase font-mono">Lihat
                                                Profil</div>
                                        </div>
                                    </a>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <a href="/services/{{ $s->slug }}"
                                            class="px-3 py-2 bg-black text-white font-black text-xs uppercase border-2 border-black hover:bg-yellow-400 hover:text-black transition-all">
                                            Detail
                                        </a>
                                        <a href="/services/{{ $s->slug }}/wa" target="_blank"
                                            class="px-3.5 py-2 bg-emerald-500 text-black font-black text-xs uppercase border-2 border-black shadow-[2px_2px_0px_0px_#000] hover:bg-emerald-400 hover:shadow-none transition-all flex items-center gap-1">
                                            <i class="fa-brands fa-whatsapp text-sm"></i> WA
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p
                            class="col-span-full border-4 border-dashed border-gray-300 p-10 text-center font-black uppercase text-gray-500">
                            Belum ada jasa atau produk.</p>
                    @endforelse
                </div>
            </div>
        </section>
        <section class="py-20 bg-black text-white border-b-8 border-black relative overflow-hidden">
            <div class="max-w-[1800px] mx-auto px-6">
                <div
                    class="flex flex-col md:flex-row justify-between items-start md:items-end mb-14 border-b-4 border-gray-800 pb-6 gap-6">
                    <div>
                        <span
                            class="bg-purple-500 text-white border-2 border-black px-3 py-1 font-black text-xs uppercase shadow-[2px_2px_0px_0px_#fff] inline-block mb-3">
                            <i class="fa-solid fa-gamepad mr-1"></i> Key Studio Gamification Hub
                        </span>
                        <h2 class="text-4xl md:text-6xl font-black uppercase text-white">
                            Tukar Poin <span class="text-yellow-400">KeyCoins</span> dengan Hadiah Nyata 🎁
                        </h2>
                        <p class="text-base font-bold text-gray-400 mt-2 max-w-2xl">
                            Dapatkan XP dan KeyCoins dari setiap karya yang kamu unggah dan likes yang kamu terima. Tukarkan
                            dengan stiker WhatsApp eksklusif, bingkai profil cyberpunk, dan cheat sheet industri.
                        </p>
                    </div>
                    <a href="/kreator/rewards"
                        class="px-8 py-4 bg-yellow-400 text-black font-black text-lg uppercase border-4 border-white hover:bg-white transition-all shadow-[6px_6px_0px_0px_#fff] shrink-0">
                        Buka Rewards Hub <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse ($rewards as $reward)
                        <div
                            class="bg-gray-900 border-4 border-gray-700 hover:border-yellow-400 p-6 rounded-2xl transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div
                                    class="w-14 h-14 rounded-2xl bg-yellow-400/20 border-2 border-yellow-400 flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition-transform">
                                    🎁
                                </div>
                                <div
                                    class="inline-block bg-yellow-400 text-black text-[10px] font-black px-2 py-0.5 uppercase mb-2">
                                    {{ $reward->kindLabel() }}
                                </div>
                                <h4 class="font-black text-lg text-white mb-2 leading-snug">{{ $reward->name }}</h4>
                                <p class="text-gray-400 text-xs line-clamp-2 leading-relaxed mb-4">
                                    {{ $reward->description }}</p>
                            </div>
                            <div class="pt-4 border-t border-gray-800 flex items-center justify-between">
                                <span class="text-amber-400 font-mono font-black text-sm flex items-center gap-1">
                                    <i class="fa-solid fa-coins text-xs"></i> {{ $reward->cost }} Coins
                                </span>
                                <a href="/kreator/rewards"
                                    class="text-xs font-bold text-white group-hover:text-yellow-400 transition-colors flex items-center gap-1">
                                    Klaim <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <p
                            class="col-span-full border-4 border-dashed border-gray-700 p-10 text-center font-black uppercase text-gray-400">
                            Belum ada hadiah.</p>
                    @endforelse
                </div>
            </div>
        </section>
        @foreach ($byType as $type => $items)
            <section class="py-24 border-b-8 border-black bg-white relative">
                <div class="max-w-[1800px] mx-auto px-6">
                    <div class="flex items-center gap-8 mb-16 border-b-4 border-black pb-8">
                        <div class="w-6 h-16 bg-black transform rotate-12"></div>
                        <div>
                            <h2 class="text-5xl md:text-6xl font-black uppercase leading-none">{{ $type }}</h2>
                            <span
                                class="text-sm font-bold bg-black text-white px-4 py-2 uppercase mt-3 inline-block border-2 border-black tracking-widest">{{ $items->count() }}
                                Karya Tersedia</span>
                        </div>
                    </div>
                    <div class="flex overflow-x-auto pb-16 -mx-6 px-6 gap-10 snap-x snap-mandatory hide-scrollbar">
                        @foreach ($items as $p)
                            <div class="snap-center shrink-0 w-[350px] md:w-[420px]">@include('partials.card')</div>
                        @endforeach
                        <div class="snap-center shrink-0 w-[300px] flex items-center justify-center py-4">
                            <a href="/explore?type={{ urlencode($type) }}"
                                class="group flex flex-col items-center justify-center w-full h-full min-h-[450px] bg-black text-white border-8 border-black hover:bg-lime-400 hover:text-black transition-all rounded-3xl shadow-[12px_12px_0px_0px_#000]">
                                <div
                                    class="w-24 h-24 rounded-full bg-white text-black border-4 border-black flex items-center justify-center text-4xl group-hover:scale-125 transition-transform duration-500 mb-6">
                                    <i class="fa-solid fa-arrow-right"></i></div>
                                <span class="font-black uppercase text-2xl tracking-widest text-center">Jelajahi<br>Lebih
                                    Jauh</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        @endforeach
        <section class="py-32 bg-black text-white border-t-8 border-white text-center relative overflow-hidden">
            <div class="absolute inset-0 bg-grid-pattern opacity-20 pointer-events-none"
                style="background-image: radial-gradient(#fff 1.5px, transparent 1.5px);"></div>
            <div class="relative z-10 max-w-4xl mx-auto px-6">
                <h2 class="text-6xl md:text-8xl font-black uppercase mb-8 leading-[0.9]">Ready to <br><span
                        class="text-lime-400">Dominate?</span></h2>
                <p class="text-xl md:text-2xl font-bold text-gray-300 mb-12">Bergabunglah dengan kreator lainnya. Pamerkan
                    karya terbaikmu, raih XP tertinggi, dan jadikan namamu dikenal.</p>
                <a href="/kreator/register"
                    class="inline-block bg-lime-400 text-black px-12 py-6 font-black text-3xl uppercase border-4 border-white shadow-[12px_12px_0px_0px_#fff] hover:translate-y-2 hover:shadow-[4px_4px_0px_0px_#fff] transition-all">
                    Mulai Sekarang <i class="fa-solid fa-rocket ml-3"></i>
                </a>
            </div>
        </section>
    </div>
@endsection
