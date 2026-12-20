@extends('layouts.app', ['title' => 'Artikel &amp; Informasi – Key Studio - Creative Universe'])
@section('content')
    <form id="f" method="GET" action="/articles"><input type="hidden" name="category"
            value="{{ request('category') }}"><button type="submit" class="hidden" tabindex="-1" aria-hidden="true"></button>
    </form>

    <div class="min-h-screen bg-[#fafafa] font-sans text-gray-900 selection:bg-yellow-400 selection:text-black">
        <section class="bg-black text-white border-b-8 border-yellow-400 relative overflow-hidden py-16 md:py-24">
            <div
                class="absolute inset-0 bg-[radial-gradient(#facc15_1px,transparent_1px)] [background-size:24px_24px] opacity-10 pointer-events-none">
            </div>
            <div class="absolute top-0 right-0 w-96 h-96 bg-yellow-400/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-80 h-80 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="max-w-3xl">
                    <div
                        class="inline-flex items-center gap-2 bg-yellow-400 text-black px-4 py-1.5 font-black uppercase text-xs md:text-sm border-2 border-white mb-6 shadow-[4px_4px_0px_0px_#fff] transform -rotate-1">
                        <i class="fa-solid fa-newspaper"></i> Pusat Informasi & Artikel Key Studio
                    </div>
                    <h1 class="text-4xl sm:text-6xl md:text-7xl font-black uppercase tracking-tight leading-[1.05] mb-6">
                        Wawasan, Riset <br>
                        <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 via-yellow-200 to-white">
                            & Tutorial Digital.
                        </span>
                    </h1>
                    <p class="text-lg md:text-xl font-medium text-gray-300 leading-relaxed">
                        Eksplorasi dokumentasi teknologi, panduan upload karya, berita terbaru, dan inspirasi terkini dari
                        ekosistem Key Studio.
                    </p>
                </div>
            </div>
        </section>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="bg-white border-4 border-black p-6 md:p-8 shadow-[8px_8px_0px_0px_#000] mb-12 relative -mt-20 z-20">
                <div class="flex flex-col lg:flex-row gap-6 items-stretch lg:items-center justify-between">
                    <div class="relative w-full lg:w-16 lg:focus-within:w-80 shrink-0 transition-all">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-black">
                            <i class="fa-solid fa-magnifying-glass text-lg"></i>
                        </div>
                        <input form="f" name="search" value="{{ request('search') }}" type="text"
                            placeholder="Cari judul artikel, topik, atau kata kunci..."
                            class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-3 border-black font-bold text-base focus:bg-white focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:shadow-[4px_4px_0px_0px_#000] transition-all">
                    </div>
                    <div class="min-w-0 flex items-center gap-2 overflow-x-auto pb-2 lg:pb-0 scrollbar-thin">
                        @foreach (array_merge([''], \App\Models\Article::CATEGORIES) as $c)
                            <button form="f" name="category" value="{{ $c }}"
                                class="{{ $category === $c ? 'px-4 py-2.5 font-black text-xs md:text-sm uppercase tracking-wider border-2 border-black whitespace-nowrap transition-all shadow-[3px_3px_0px_0px_#000] active:translate-y-0.5 bg-yellow-400 text-black' : 'px-4 py-2.5 font-black text-xs md:text-sm uppercase tracking-wider border-2 border-black whitespace-nowrap transition-all shadow-[3px_3px_0px_0px_#000] active:translate-y-0.5 bg-white hover:bg-gray-100 text-gray-700' }}">{{ $c ?: 'Semua Topik' }}</button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($articles as $a)
                    <article
                        class="group bg-white border-4 border-black shadow-[8px_8px_0px_0px_#000] hover:-translate-y-2 hover:shadow-[12px_12px_0px_0px_#000] transition-all duration-300 flex flex-col overflow-hidden relative">
                        <a href="/articles/{{ $a->slug }}"
                            class="block relative aspect-[16/9] bg-black border-b-4 border-black overflow-hidden">
                            <img src="{{ $a->imageUrl() }}" alt="{{ $a->title }}" loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                            </div>
                            <div class="absolute top-3 left-3 flex flex-wrap gap-2">
                                <span
                                    class="bg-yellow-400 text-black font-black uppercase text-xs px-3 py-1 border-2 border-black shadow-[2px_2px_0px_0px_#000]">
                                    {{ $a->category }}
                                </span>
                            </div>
                            <div
                                class="absolute bottom-3 right-3 bg-black/85 text-white font-bold text-[11px] px-2.5 py-1 border border-white/40 backdrop-blur-sm">
                                <i class="fa-regular fa-clock mr-1 text-yellow-400"></i> {{ $a->minutes() }} mnt baca
                            </div>
                        </a>
                        <div class="p-6 flex flex-col flex-1">
                            <div class="flex items-center justify-between text-xs font-bold text-gray-500 mb-3">
                                <span>
                                    <i class="fa-regular fa-calendar-check mr-1"></i>
                                    {{ $a->created_at->translatedFormat('d M Y') }}
                                </span>
                                <span>
                                    <i class="fa-regular fa-eye mr-1"></i>
                                    {{ number_format($a->views) }} views
                                </span>
                            </div>
                            <h2
                                class="font-black text-xl leading-snug uppercase mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">
                                <a href="/articles/{{ $a->slug }}">{{ $a->title }}</a>
                            </h2>
                            <p class="text-gray-600 font-medium text-sm leading-relaxed flex-1 line-clamp-3 mb-6">
                                {{ $a->excerpt }}</p>
                            <div class="pt-4 border-t-2 border-gray-100 flex items-center justify-between mt-auto">
                                <div class="flex items-center gap-2.5">
                                    <img src="https://ui-avatars.com/api/?name=Tim+Key Studio&amp;background=random"
                                        alt="Tim Key Studio" class="w-7 h-7 rounded-full border border-black object-cover">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-black text-gray-900 leading-tight">Tim Key Studio</span>
                                        <span class="text-[10px] font-bold text-gray-400 leading-none">Kontributor
                                            Resmi</span>
                                    </div>
                                </div>
                                <a href="/articles/{{ $a->slug }}"
                                    class="inline-flex items-center gap-1.5 text-xs font-black uppercase text-black hover:text-blue-600 group-hover:translate-x-1 transition-all">
                                    Baca <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p
                        class="col-span-full border-4 border-dashed border-gray-300 p-10 text-center font-black uppercase text-gray-500">
                        Belum ada artikel.</p>
                @endforelse
            </div>
            <div class="mt-10">{{ $articles->links() }}</div>
            <div class="mt-12">

            </div>
            <div
                class="mt-20 bg-yellow-400 border-4 border-black p-8 md:p-12 shadow-[10px_10px_0px_0px_#000] relative overflow-hidden">
                <div class="max-w-3xl relative z-10">
                    <div
                        class="inline-block bg-black text-white font-black text-xs uppercase px-3 py-1 mb-4 border border-black">
                        Kolaborasi Kreator & Key
                    </div>
                    <h3 class="text-3xl md:text-4xl font-black uppercase text-black mb-4">
                        Punya Karya Inovatif atau Cerita di Baliknya?
                    </h3>
                    <p class="text-gray-900 font-bold text-base md:text-lg mb-8 leading-relaxed">
                        Publikasikan proyek aplikasi, atau inovasi digital Anda di platform Key Studio untuk dinilai oleh
                        Key.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="/kreator/projects/create"
                            class="px-8 py-4 bg-black text-white font-black uppercase text-sm border-2 border-black shadow-[4px_4px_0px_0px_#fff] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                            <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Upload Karya Sekarang
                        </a>
                        <a href="/guidelines"
                            class="px-8 py-4 bg-white text-black font-black uppercase text-sm border-2 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition-all">
                            <i class="fa-solid fa-book-bookmark mr-2"></i> Panduan & Kebijakan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
