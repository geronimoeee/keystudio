@extends('layouts.app', ['title' => 'Bursa Wirausaha &amp; Jasa Kreator - Creative Universe'])
@section('content')
    <form id="f" method="GET" action="/services"><input type="hidden" name="category"
            value="{{ request('category') }}"><input type="hidden" name="verified" value="{{ request('verified') }}"><button
            type="submit" class="hidden" tabindex="-1" aria-hidden="true"></button></form>
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            height: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border: 1px solid #000;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #000;
        }
    </style>
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 font-sans text-black">
        <div
            class="mb-10 sm:mb-14 text-center border-b-4 sm:border-b-8 border-black pb-8 sm:pb-12 relative bg-gradient-to-b from-yellow-50/50 to-transparent p-4 sm:p-8">
            <div
                class="inline-flex items-center gap-2 bg-emerald-400 text-black px-4 py-1.5 font-black uppercase text-xs sm:text-sm border-2 sm:border-4 border-black mb-4 sm:mb-6 shadow-[4px_4px_0px_0px_#000] transform -rotate-1">
                <i class="fa-solid fa-briefcase"></i> Etalase Wirausaha & Jasa Kreator
            </div>
            <h1
                class="text-3xl sm:text-5xl md:text-6xl lg:text-7xl font-black uppercase tracking-tight mb-4 sm:mb-6 leading-none">
                BURSA <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-500"
                    style="-webkit-text-stroke: 1.5px black;">WIRAUSAHA</span> & JASA
            </h1>
            <p
                class="text-sm sm:text-base md:text-lg font-bold text-gray-700 max-w-3xl mx-auto border-l-4 sm:border-l-0 sm:border-y-4 border-black pl-4 sm:pl-0 py-2 sm:py-3 bg-white shadow-[4px_4px_0px_0px_#000] text-left sm:text-center">
                Temukan talenta teknis, desainer, dan wirausaha mandiri untuk proyek bisnis & UMKM Anda.
                <span class="text-emerald-700 font-black block sm:inline">100% Etis, Aman, & Karya Asli.</span>
            </p>
            <div
                class="mt-6 max-w-3xl mx-auto bg-amber-100 border-2 sm:border-4 border-black p-3 sm:p-4 flex flex-col sm:flex-row items-center justify-between gap-3 shadow-[4px_4px_0px_0px_#000]">
                <div class="flex items-center gap-3 text-left w-full sm:w-auto">
                    <div
                        class="w-9 h-9 bg-yellow-400 border-2 border-black flex items-center justify-center text-lg shrink-0 shadow-[2px_2px_0px_0px_#000]">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-xs uppercase text-black">Pakta Integritas Key Studio</h4>
                        <p class="text-[11px] font-bold text-gray-700 leading-tight">Layanan profesional dikurasi ketat
                            hanya untuk kebutuhan klien luar / UMKM & publik.</p>
                    </div>
                </div>
                <a href="/guidelines"
                    class="w-full sm:w-auto text-center shrink-0 px-3 py-1.5 bg-white text-black font-black text-xs uppercase border-2 border-black shadow-[2px_2px_0px_0px_#000] hover:bg-yellow-400 hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all">
                    Panduan <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
                </a>
            </div>
        </div>
        <div
            class="bg-white border-4 border-black p-4 sm:p-6 shadow-[6px_6px_0px_0px_#000] sm:shadow-[8px_8px_0px_0px_#000] mb-8 sm:mb-12 relative">
            <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 items-stretch lg:items-center">
                <div class="flex-1 relative">
                    <input form="f" name="search" value="{{ request('search') }}" type="text"
                        placeholder="Cari jasa website, desain, merchandise..."
                        class="w-full h-12 sm:h-14 pl-12 pr-10 bg-gray-50 border-4 border-black text-sm sm:text-base font-black uppercase placeholder-gray-400 focus:outline-none focus:bg-yellow-50 focus:shadow-[4px_4px_0px_0px_#000] transition-all">
                    <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-lg text-black"></i>
                </div>
                <div class="w-full sm:w-auto lg:w-48 relative">
                    <select form="f" name="priceType" onchange="this.form.submit()"
                        class="w-full h-12 sm:h-14 pl-4 pr-10 bg-gray-50 border-4 border-black text-xs font-black uppercase tracking-wider focus:outline-none focus:bg-yellow-50 appearance-none cursor-pointer">
                        <option value="all">Semua Harga</option>
                        <option value="fixed" @selected(request('priceType') === 'fixed')>Harga Tetap</option>
                        <option value="starting_from" @selected(request('priceType') === 'starting_from')>Mulai Dari</option>
                        <option value="negotiable" @selected(request('priceType') === 'negotiable')>Bisa Nego</option>
                    </select>
                    <i
                        class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-black pointer-events-none"></i>
                </div>
                <div class="w-full sm:w-auto lg:w-52 relative">
                    <select form="f" name="sortBy" onchange="this.form.submit()"
                        class="w-full h-12 sm:h-14 pl-4 pr-10 bg-gray-50 border-4 border-black text-xs font-black uppercase tracking-wider focus:outline-none focus:bg-yellow-50 appearance-none cursor-pointer">
                        <option value="popular" @selected(request('sortBy') === 'popular')>⚡ Populer</option>
                        <option value="latest" @selected(request('sortBy') === 'latest')>✨ Terbaru</option>
                        <option value="price_low" @selected(request('sortBy') === 'price_low')>💰 Harga Terendah</option>
                        <option value="price_high" @selected(request('sortBy') === 'price_high')>💎 Harga Tertinggi</option>
                    </select>
                    <i
                        class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-black pointer-events-none"></i>
                </div>
            </div>
            <div
                class="mt-5 pt-5 border-t-4 border-black flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
                <div class="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0 custom-scrollbar">
                    @foreach (['all' => 'fa-solid fa-layer-group', 'jasa_web' => 'fa-solid fa-laptop-code', 'jasa_mobile' => 'fa-solid fa-mobile-screen-button', 'jasa_desain' => 'fa-solid fa-palette', 'asset_digital' => 'fa-solid fa-cubes', 'merchandise' => 'fa-solid fa-shirt', 'kuliner' => 'fa-solid fa-utensils'] as $key => $icon)
                        @php $on = $key === 'all' ? ! isset(\App\Models\Service::CATEGORIES[request('category')]) : request('category') === $key; @endphp
                        <button form="f" name="category" value="{{ $key }}"
                            class="{{ $on ? 'shrink-0 px-3.5 py-2 text-xs font-black uppercase border-2 border-black transition-all flex items-center gap-1.5 bg-black text-yellow-400 shadow-none -translate-y-0.5' : 'shrink-0 px-3.5 py-2 text-xs font-black uppercase border-2 border-black transition-all flex items-center gap-1.5 bg-white text-black hover:bg-yellow-300 shadow-[2px_2px_0px_0px_#000]' }}">
                            <i class="{{ $icon }}"></i>
                            <span>{{ $key === 'all' ? 'Semua Jasa & Produk' : \App\Models\Service::CATEGORIES[$key] }}</span>
                            <span
                                class="{{ $on ? 'px-1.5 py-0.5 text-[10px] border border-black bg-yellow-400 text-black' : 'px-1.5 py-0.5 text-[10px] border border-black bg-gray-100 text-gray-700' }}">{{ $key === 'all' ? $total : $counts[$key] ?? 0 }}</span>
                        </button>
                    @endforeach
                </div>
                <a href="{{ request()->fullUrlWithQuery(['verified' => request('verified') ? null : 1, 'page' => null]) }}"
                    class="shrink-0 px-4 py-2.5 text-xs font-black uppercase border-4 border-black transition-all flex items-center justify-center gap-2 shadow-[4px_4px_0px_0px_#000] {{ request('verified') ? 'bg-blue-600 text-white' : 'bg-white text-black hover:bg-blue-100' }}">
                    <i
                        class="fa-solid fa-circle-check text-lg {{ request('verified') ? 'text-white' : 'text-blue-600' }}"></i>
                    <span>Mitra Terverifikasi</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
            @forelse ($services as $s)
                <div
                    class="bg-white border-4 border-black flex flex-col justify-between shadow-[8px_8px_0px_0px_#000] hover:shadow-[12px_12px_0px_0px_#000] hover:-translate-y-1 transition-all duration-300 group overflow-hidden">
                    <div class="relative w-full aspect-[4/3] bg-gray-100 border-b-4 border-black overflow-hidden group">
                        <a href="/services/{{ $s->slug }}" class="block w-full h-full relative">
                            <img src="{{ $s->thumbUrl() }}" alt="{{ $s->title }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        </a>
                        <div class="absolute top-3 left-3 z-10">
                            <span
                                class="bg-black text-white px-2.5 py-1 text-[10px] font-black uppercase border-2 border-white shadow-[2px_2px_0px_0px_#000] flex items-center gap-1.5">
                                <i class="fa-solid fa-box-open text-yellow-400"></i>
                                {{ $s->categoryLabel() }}
                            </span>
                        </div>
                        <div class="absolute bottom-3 right-3 z-10">
                            <span
                                class="bg-yellow-400 text-black px-3 py-1.5 font-black text-sm sm:text-base border-4 border-black shadow-[4px_4px_0px_0px_#000]">
                                {{ $s->priceLabel() }}
                            </span>
                        </div>
                    </div>
                    <div class="px-5 py-3 flex items-center justify-between border-b-4 border-black bg-gray-50">
                        <a href="/u/{{ $s->user_id }}"
                            class="flex items-center gap-2.5 hover:opacity-80 transition min-w-0 group-hover:translate-x-1 duration-300">
                            <img src="{{ $s->user->avatarUrl() }}" alt="{{ $s->user->name }}"
                                class="w-8 h-8 rounded-full border-2 border-black object-cover shrink-0">
                            <div class="flex flex-col text-left truncate">
                                <span
                                    class="text-xs font-black text-black leading-tight uppercase truncate">{{ $s->user->name }}</span>
                                <span class="text-[9px] font-bold text-gray-500 uppercase truncate">Kreator</span>
                            </div>
                        </a>
                        <a href="/services/{{ $s->slug }}#reviews"
                            class="flex flex-col items-end shrink-0 hover:scale-105 transition-transform">
                            <div
                                class="flex items-center gap-1 text-[11px] font-black bg-white border-2 border-black px-2 py-0.5 shadow-[2px_2px_0px_0px_#000]">
                                <i class="fa-solid fa-star text-amber-500"></i>
                                <span>{{ $s->reviews_count ? number_format($s->reviews_avg_rating, 1) : '–' }}</span>
                            </div>
                            <span class="text-[9px] font-bold text-gray-500 mt-1 uppercase">{{ $s->reviews_count }}
                                Ulasan</span>
                        </a>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h3
                            class="font-black text-lg sm:text-xl text-black leading-snug line-clamp-2 mb-2 hover:text-emerald-600 transition-colors">
                            <a href="/services/{{ $s->slug }}">
                                {{ $s->title }}
                            </a>
                        </h3>
                        <p class="text-xs sm:text-sm font-medium text-gray-700 line-clamp-2 leading-relaxed mb-4">
                            {{ $s->description }}</p>
                        <div class="mt-auto">
                        </div>
                    </div>
                    <div class="border-t-4 border-black flex flex-col">
                        <div class="p-4 bg-gray-50">
                            <div
                                class="flex items-center justify-between text-[10px] font-black text-gray-500 font-mono mb-3 uppercase">
                                <span><i class="fa-solid fa-eye text-black mr-1"></i> {{ $s->views }} Dilihat</span>
                                <span><i class="fa-brands fa-whatsapp text-emerald-600 mr-1 text-sm"></i>
                                    {{ $s->contacts_count }} Konsultasi</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <a href="/services/{{ $s->slug }}"
                                    class="py-2.5 bg-white text-black font-black text-xs uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:bg-black hover:text-white hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all text-center flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-file-lines"></i> Detail
                                </a>
                                <a href="/services/{{ $s->slug }}/wa" target="_blank"
                                    class="py-2.5 bg-emerald-400 text-black font-black text-xs uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:bg-emerald-500 hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all text-center flex items-center justify-center gap-1.5">
                                    <i class="fa-brands fa-whatsapp text-lg"></i> WA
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
        <div class="mt-12 border-t-8 border-black pt-8">
            <a href="/kreator/services/create"
                class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-emerald-400 inline-block mb-4">+
                TAWARKAN JASA</a>
            {{ $services->links() }}
        </div>
        <style>
            .custom-scrollbar::-webkit-scrollbar {
                height: 6px;
            }

            .custom-scrollbar::-webkit-scrollbar-track {
                background: #f1f1f1;
                border: 1px solid #000;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #000;
            }
        </style>
    </div>
@endsection
