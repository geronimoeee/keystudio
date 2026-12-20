<div class="min-h-screen bg-slate-100/70 pb-24 relative font-sans text-gray-900" x-data="{
    mobileFilterOpen: false,
    quickModalOpen: false,
    modalProject: {
        title: '',
        slug: '',
        category: '',
        type: '',
        owner_name: '',
        owner_headline: '',
        owner_avatar: '',
        owner_color_css: '',
        owner_frame_class: '',
        owner_badge: '',
        thumbnail: '',
        description: '',
        views: 0,
        likes: 0,
        reviews: 0,
        platforms: [],
        youtube_url: '',
        primary_link: '',
        repository_link: '',
        created_at: ''
    },
    openQuickView(p) {
        this.modalProject = p;
        this.quickModalOpen = true;
    }
}">
    <div
        class="bg-gradient-to-br from-[#0b0c10] via-[#12141d] to-[#1f1b2e] border-b-8 border-black text-white pt-28 pb-20 px-4 relative overflow-hidden z-10 shadow-2xl">
        <div class="absolute inset-0 opacity-15 pointer-events-none"
            style="background-image: linear-gradient(#f59e0b 1px, transparent 1px), linear-gradient(90deg, #f59e0b 1px, transparent 1px); background-size: 40px 40px;">
        </div>
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-amber-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-cyan-500/20 rounded-full blur-3xl pointer-events-none">
        </div>
        <div class="max-w-6xl mx-auto text-center relative z-20">
            <div
                class="inline-flex items-center gap-2 bg-black/80 backdrop-blur-md text-yellow-400 px-5 py-2 font-black text-xs md:text-sm uppercase tracking-widest border-2 border-yellow-400 mb-6 shadow-[4px_4px_0px_0px_#f59e0b]">
                <i class="fa-solid fa-gem text-amber-400 animate-bounce"></i>
                <span>DIREKTORI REPOSITORI KARYA & INOVASI KREATIF</span>
                <span class="bg-yellow-400 text-black text-[10px] px-2 py-0.5 font-black rounded-none">V2.5 PRO</span>
            </div>
            <h1
                class="text-4xl sm:text-6xl md:text-7xl lg:text-8xl font-black font-display text-white mb-6 leading-[0.95] uppercase tracking-tight">
                JELAJAHI <span
                    class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-300 via-amber-400 to-orange-400 drop-shadow-[4px_4px_0px_#000]">INOVASI</span>
                DIGITAL
            </h1>
            <p class="max-w-3xl mx-auto text-sm sm:text-base md:text-lg font-bold text-gray-300 mb-8 leading-relaxed">
                Eksplorasi portofolio inovasi, aplikasi mobile, game, web app, AI, desain kreatif, multimedia, dan
                sistem cerdas dari para kreator digital Indonesia.
            </p>
            <div class="max-w-4xl mx-auto mb-8">
                <div class="relative group">
                    <div
                        class="absolute inset-0 bg-yellow-400 translate-x-2.5 translate-y-2.5 transition-transform group-focus-within:translate-x-3.5 group-focus-within:translate-y-3.5 border-4 border-black">
                    </div>
                    <div
                        class="relative bg-white border-4 border-black flex items-center h-16 md:h-20 shadow-none transition-transform group-focus-within:-translate-y-0.5 group-focus-within:-translate-x-0.5">
                        <div class="pl-5 md:pl-7 text-black text-xl md:text-2xl flex items-center justify-center">
                            <i class="fa-solid fa-magnifying-glass text-gray-700"></i>
                        </div>
                        <input wire:model.live.debounce.300ms="search" type="text"
                            class="w-full h-full px-4 md:px-6 text-base md:text-xl font-black text-black placeholder-gray-400 border-none focus:ring-0 outline-none uppercase bg-transparent"
                            placeholder="CARI JUDUL KARYA, TEKNOLOGI, ATAU NAMA KREATOR...">
                        <div class="flex items-center pr-4 md:pr-6 gap-2">
                            <div wire:loading wire:target="search" class="text-amber-500 text-lg">
                                <i class="fa-solid fa-circle-notch fa-spin"></i>
                            </div>
                            <button
                                class="hidden sm:flex bg-black text-yellow-400 hover:bg-yellow-400 hover:text-black transition-colors font-black text-sm uppercase px-6 py-3 border-2 border-black shadow-[2px_2px_0px_0px_#000] items-center gap-2">
                                <span>CARI</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-2 mt-4 text-xs font-bold">
                    <span class="text-gray-400 uppercase text-[11px] font-black mr-1 flex items-center gap-1">
                        <i class="fa-solid fa-fire text-amber-400"></i> Populer:
                    </span>
                    <button wire:click="setPresetSearch('Game')"
                        class="px-2.5 py-1 bg-white/10 hover:bg-yellow-400 hover:text-black text-gray-200 border border-white/20 transition uppercase text-[11px] font-black">
                        🎮 Game Dev
                    </button>
                    <button wire:click="setPresetSearch('Android')"
                        class="px-2.5 py-1 bg-white/10 hover:bg-yellow-400 hover:text-black text-gray-200 border border-white/20 transition uppercase text-[11px] font-black">
                        📱 Mobile App
                    </button>
                    <button wire:click="setPresetSearch('Web')"
                        class="px-2.5 py-1 bg-white/10 hover:bg-yellow-400 hover:text-black text-gray-200 border border-white/20 transition uppercase text-[11px] font-black">
                        🌐 Web App
                    </button>
                    <button wire:click="setPresetSearch('Desktop')"
                        class="px-2.5 py-1 bg-white/10 hover:bg-yellow-400 hover:text-black text-gray-200 border border-white/20 transition uppercase text-[11px] font-black">
                        💻 Desktop
                    </button>
                    <button wire:click="toggleTeam" aria-pressed="{{ $onlyTeam ? 'true' : 'false' }}"
                        class="px-2.5 py-1 {{ $onlyTeam ? 'bg-cyan-400 text-black' : 'bg-white/10 text-gray-200' }} hover:bg-cyan-400 hover:text-black border-white/20 border transition uppercase text-[11px]">
                        👥 Tim Kolaborasi
                    </button>
                    <button wire:click="toggleDemo" aria-pressed="{{ $onlyDemo ? 'true' : 'false' }}"
                        class="px-2.5 py-1 {{ $onlyDemo ? 'bg-emerald-400 text-black' : 'bg-white/10 text-gray-200' }} hover:bg-emerald-400 hover:text-black border-white/20 border transition uppercase text-[11px]">
                        🚀 Ada Live Demo
                    </button>
                    <button wire:click="toggleVideo" aria-pressed="{{ $onlyVideo ? 'true' : 'false' }}"
                        class="px-2.5 py-1 {{ $onlyVideo ? 'bg-rose-500 text-white' : 'bg-white/10 text-gray-200' }} hover:bg-rose-500 hover:text-white border-white/20 border transition uppercase text-[11px]">
                        🎥 Ada Video
                    </button>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 max-w-4xl mx-auto pt-4 border-t border-white/10">
                <div class="bg-black/50 backdrop-blur-md border-2 border-white/15 p-3 text-center">
                    <span
                        class="text-2xl md:text-3xl font-black text-yellow-400 font-mono">{{ number_format($stats['projects']) }}</span>
                    <span
                        class="text-[10px] md:text-xs font-bold text-gray-300 uppercase block tracking-wider mt-0.5">Karya
                        Terpublikasi</span>
                </div>
                <div class="bg-black/50 backdrop-blur-md border-2 border-white/15 p-3 text-center">
                    <span
                        class="text-2xl md:text-3xl font-black text-cyan-400 font-mono">{{ number_format($stats['users']) }}</span>
                    <span
                        class="text-[10px] md:text-xs font-bold text-gray-300 uppercase block tracking-wider mt-0.5">Kreator
                        & Inovator</span>
                </div>
                <div class="bg-black/50 backdrop-blur-md border-2 border-white/15 p-3 text-center">
                    <span
                        class="text-2xl md:text-3xl font-black text-lime-400 font-mono">{{ number_format($stats['views']) }}</span>
                    <span
                        class="text-[10px] md:text-xs font-bold text-gray-300 uppercase block tracking-wider mt-0.5">Total
                        Eksplorasi</span>
                </div>
                <div class="bg-black/50 backdrop-blur-md border-2 border-white/15 p-3 text-center">
                    <span class="text-2xl md:text-3xl font-black text-fuchsia-400 font-mono">{{ count($typeCounts) }}
                        Tipe</span>
                    <span
                        class="text-[10px] md:text-xs font-bold text-gray-300 uppercase block tracking-wider mt-0.5">Kategori
                        Bidang</span>
                </div>
            </div>
        </div>
    </div>
    <div class="max-w-[1680px] mx-auto px-4 sm:px-6 lg:px-8 py-8 relative z-20">
        <div
            class="bg-white border-4 border-black p-4 shadow-[6px_6px_0px_0px_#000] mb-6 overflow-x-auto hide-scrollbar">
            <div class="flex items-center gap-2 min-w-max">
                <span class="text-xs font-black uppercase text-gray-500 mr-2 flex items-center gap-1.5"><i
                        class="fa-solid fa-layer-group"></i> Tipe:</span>
                <button wire:click="filterByType('')"
                    class="px-3.5 py-2 text-xs md:text-sm font-black uppercase border-2 border-black transition-all shadow-[2px_2px_0px_0px_#000] hover:translate-y-0.5 hover:shadow-none cursor-pointer {{ $type === '' ? 'bg-black text-yellow-300' : 'bg-gray-100 text-black hover:bg-amber-100' }}">🌟
                    Semua ({{ $stats['projects'] }})</button>
                @foreach ($typeCounts as $t => $c)
                    <button wire:click="filterByType(@js($t))"
                        class="px-3.5 py-2 text-xs md:text-sm font-black uppercase border-2 border-black transition-all shadow-[2px_2px_0px_0px_#000] hover:translate-y-0.5 hover:shadow-none cursor-pointer {{ $type === $t ? 'bg-black text-yellow-300' : 'bg-gray-100 text-black hover:bg-amber-100' }}">{{ ['Mobile App (Android)' => '📱', 'Game (PC/Console)' => '🎮', 'Web Application' => '🌐', 'Desktop App (Windows)' => '🖥️', 'Game (Mobile)' => '🎮', 'Desktop App (MacOS)' => '🖥️'][$t] ?? '📄' }}
                        {{ $t }} ({{ $c }})</button>
                @endforeach
            </div>
        </div>
        <div class="bg-white border-4 border-black p-4 md:p-5 shadow-[8px_8px_0px_0px_#000] mb-8">
            <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <span class="text-xs font-mono font-black uppercase text-gray-500 block">HASIL PENCARIAN</span>
                        <div class="flex items-center gap-2">
                            <span class="text-lg md:text-xl font-black uppercase">
                                {{ $projects->total() }} Karya
                            </span>
                            <span
                                class="bg-black text-yellow-300 text-[10px] font-black px-2 py-0.5 uppercase border border-black">
                                Halaman {{ $projects->currentPage() }} / {{ $projects->lastPage() }}
                            </span>
                        </div>
                    </div>
                    <button @click="mobileFilterOpen = true"
                        class="lg:hidden px-4 py-2 bg-yellow-400 text-black font-black text-xs uppercase border-2 border-black shadow-[3px_3px_0px_0px_#000] flex items-center gap-1.5">
                        <i class="fa-solid fa-sliders"></i> Filter
                    </button>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <select wire:model.live="platform"
                            class="bg-gray-50 border-3 border-black px-3 py-2 text-xs md:text-sm font-bold uppercase focus:outline-none cursor-pointer">
                            <option value="">📱 Semua Platform</option>
                            <option value="Android">Android</option>
                            <option value="Windows">Windows</option>
                            <option value="Web">Web</option>
                            <option value="Unity">Unity</option>
                            <option value="Games">Games</option>
                            <option value="Java">Java</option>
                            <option value="Firebase">Firebase</option>
                            <option value="MacOS">MacOS</option>
                            <option value="Linux">Linux</option>
                        </select>
                    </div>
                    <div class="relative">
                        <select wire:model.live="year"
                            class="bg-gray-50 border-3 border-black px-3 py-2 text-xs md:text-sm font-bold uppercase focus:outline-none cursor-pointer">
                            <option value="">Semua Tahun</option>
                            @foreach ($years as $y)
                                <option value="{{ $y }}">Tahun {{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="relative">
                        <select wire:model.live="sort"
                            class="bg-gray-50 border-3 border-black px-3 py-2 text-xs md:text-sm font-bold uppercase focus:outline-none cursor-pointer">
                            <option value="latest">⚡ Terbaru</option>
                            <option value="popular">🌟 Paling Populer (Views)</option>
                            <option value="most_liked">❤️ Paling Disukai</option>
                            <option value="most_reviewed">💬 Paling Banyak Ulasan</option>
                            <option value="title_asc">🔤 Judul (A - Z)</option>
                            <option value="oldest">⏳ Terlama</option>
                        </select>
                    </div>
                    <div class="relative hidden sm:block">
                        <select wire:model.live="perPage"
                            class="bg-gray-50 border-3 border-black px-3 py-2 text-xs md:text-sm font-bold uppercase focus:outline-none cursor-pointer">
                            <option value="12">12 / Hal</option>
                            <option value="18">18 / Hal</option>
                            <option value="24">24 / Hal</option>
                            <option value="36">36 / Hal</option>
                            <option value="48">48 / Hal</option>
                        </select>
                    </div>
                    <div class="flex border-3 border-black overflow-hidden bg-gray-200">
                        <button wire:click="setViewMode('grid')" title="Tampilan Grid Showcase"
                            class="px-3 py-2 text-xs md:text-sm font-black transition-colors cursor-pointer {{ $viewMode === 'grid' ? 'bg-black text-yellow-300' : 'bg-white text-black' }}">
                            <i class="fa-solid fa-grip"></i>
                        </button>
                        <button wire:click="setViewMode('compact')" title="Tampilan Compact List"
                            class="px-3 py-2 text-xs md:text-sm font-black transition-colors cursor-pointer {{ $viewMode === 'compact' ? 'bg-black text-yellow-300' : 'bg-white text-black' }}">
                            <i class="fa-solid fa-list-ul"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div wire:loading.flex class="w-full justify-center py-12">
            <div
                class="px-8 py-4 bg-black text-yellow-300 border-4 border-black shadow-[8px_8px_0px_0px_#000] font-black text-base uppercase flex items-center gap-3 animate-bounce">
                <i class="fa-solid fa-spinner fa-spin text-2xl"></i>
                <span>MEMUAT SHOWCASE KARYA KREATOR...</span>
            </div>
        </div>
        <div wire:loading.remove>
            @if ($projects->isEmpty())
                <div
                    class="bg-white border-4 border-black p-12 text-center font-black uppercase shadow-[8px_8px_0px_0px_#000] mb-12">
                    Belum ada karya yang cocok</div>
            @endif
            <div
                class="{{ $viewMode === 'grid' ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 2xl:grid-cols-4 gap-6 md:gap-8 mb-12' : 'grid grid-cols-1 lg:grid-cols-2 gap-4 mb-12' }}">
                @foreach ($projects as $p)
                    <div wire:key="p-{{ $p->id }}" class="flex">@include($viewMode === 'grid' ? 'partials.explore-card' : 'partials.row-card')</div>
                @endforeach
            </div>
            <div>{{ $projects->links() }}</div>
        </div>
    </div>
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-show="quickModalOpen" x-cloak
        style="display: none;">
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="quickModalOpen = false"></div>
        <div
            class="relative bg-white border-4 border-black shadow-[12px_12px_0px_0px_#000] w-full max-w-4xl max-h-[90vh] overflow-y-auto z-10 font-sans p-6 md:p-8 animate-pop">
            <button @click="quickModalOpen = false"
                class="absolute top-4 right-4 w-10 h-10 bg-red-500 text-white font-black text-base border-3 border-black shadow-[3px_3px_0px_0px_#000] hover:bg-black hover:text-white transition flex items-center justify-center cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-3 py-1 bg-yellow-300 text-black font-black text-xs uppercase border-2 border-black"
                    x-text="modalProject.type || modalProject.category"></span>
                <span class="px-3 py-1 bg-black text-white font-mono font-bold text-xs uppercase border border-black"
                    x-text="'Diupload: ' + modalProject.created_at"></span>
            </div>
            <h2 class="text-2xl md:text-3xl font-black uppercase tracking-tight mb-4 pr-12 leading-tight"
                x-text="modalProject.title"></h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div
                    class="border-3 border-black overflow-hidden bg-black relative aspect-[16/10] shadow-[4px_4px_0px_0px_#000]">
                    <img :src="modalProject.thumbnail" :alt="modalProject.title" class="w-full h-full object-cover">
                </div>
                <div class="flex flex-col justify-between space-y-4">
                    <div class="bg-gray-50 border-3 border-black p-4 shadow-[3px_3px_0px_0px_#000]">
                        <span class="text-[10px] font-black uppercase text-gray-500 block mb-1">KREATOR KARYA</span>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-12 h-12 rounded-full border-2 border-black overflow-hidden bg-white shrink-0">
                                <img :src="modalProject.owner_avatar" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <span class="font-black text-sm uppercase block" :style="modalProject.owner_color_css"
                                    x-text="modalProject.owner_name"></span>
                                <span class="text-xs font-mono text-gray-600 block"
                                    x-text="modalProject.owner_headline"></span>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-center">
                        <div class="bg-blue-50 border-2 border-black p-2 font-mono">
                            <span class="text-base font-black block" x-text="modalProject.views"></span>
                            <span class="text-[9px] uppercase font-bold text-gray-500">Views</span>
                        </div>
                        <div class="bg-red-50 border-2 border-black p-2 font-mono">
                            <span class="text-base font-black block text-red-600" x-text="modalProject.likes"></span>
                            <span class="text-[9px] uppercase font-bold text-gray-500">Likes</span>
                        </div>
                        <div class="bg-amber-50 border-2 border-black p-2 font-mono">
                            <span class="text-base font-black block text-amber-600"
                                x-text="modalProject.reviews"></span>
                            <span class="text-[9px] uppercase font-bold text-gray-500">Reviews</span>
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-black uppercase text-gray-500 block mb-1">PLATFORM &
                            TEKNOLOGI:</span>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="p in modalProject.platforms" :key="p">
                                <span class="bg-gray-100 border border-black px-2 py-0.5 text-xs font-bold font-mono"
                                    x-text="p"></span>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mb-6">
                <h4 class="font-black text-sm uppercase border-b-2 border-black pb-1 mb-2">Deskripsi Karya</h4>
                <p class="text-xs md:text-sm text-gray-700 leading-relaxed max-h-40 overflow-y-auto font-sans"
                    x-text="modalProject.description"></p>
            </div>
            <div class="flex flex-wrap gap-3 pt-4 border-t-3 border-black">
                <template x-if="modalProject.primary_link">
                    <a :href="modalProject.primary_link" target="_blank"
                        class="px-4 py-2.5 bg-emerald-400 text-black font-black text-xs uppercase border-2 border-black shadow-[3px_3px_0px_0px_#000] hover:bg-black hover:text-emerald-400 transition flex items-center gap-1.5">
                        <i class="fa-solid fa-rocket"></i> LIVE DEMO / DOWNLOAD
                    </a>
                </template>
                <template x-if="modalProject.youtube_url">
                    <a :href="modalProject.youtube_url" target="_blank"
                        class="px-4 py-2.5 bg-rose-500 text-white font-black text-xs uppercase border-2 border-black shadow-[3px_3px_0px_0px_#000] hover:bg-black hover:text-rose-400 transition flex items-center gap-1.5">
                        <i class="fa-brands fa-youtube"></i> TONTON VIDEO DEMO
                    </a>
                </template>
                <template x-if="modalProject.repository_link">
                    <a :href="modalProject.repository_link" target="_blank"
                        class="px-4 py-2.5 bg-gray-900 text-white font-black text-xs uppercase border-2 border-black shadow-[3px_3px_0px_0px_#000] hover:bg-yellow-400 hover:text-black transition flex items-center gap-1.5">
                        <i class="fa-brands fa-github"></i> SOURCE CODE
                    </a>
                </template>
                <a :href="'/project/' + modalProject.slug"
                    class="ml-auto px-6 py-2.5 bg-yellow-400 text-black font-black text-xs uppercase border-2 border-black shadow-[3px_3px_0px_0px_#000] hover:bg-black hover:text-yellow-400 transition flex items-center gap-2">
                    <span>HALAMAN DETAIL LENGKAP</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="fixed inset-0 z-[110] lg:hidden" x-show="mobileFilterOpen" x-cloak style="display: none;">
        <div class="fixed inset-0 bg-black/70 backdrop-blur-sm" @click="mobileFilterOpen = false"></div>
        <aside
            class="fixed top-0 right-0 bottom-0 w-[85vw] max-w-[340px] bg-white border-l-4 border-black p-6 z-10 overflow-y-auto flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-6 border-b-4 border-black pb-4">
                    <h3 class="font-black text-xl uppercase">FILTER SHOWCASE</h3>
                    <button @click="mobileFilterOpen = false"
                        class="w-8 h-8 bg-red-500 text-white font-black text-sm border-2 border-black">X</button>
                </div>
                <div class="mb-5">
                    <label class="font-black text-xs uppercase block mb-2">Tipe Aplikasi</label>
                    <select wire:model.live="type"
                        class="w-full bg-gray-50 border-2 border-black p-2 font-bold text-xs uppercase">
                        <option value="">Semua Tipe</option>
                        @foreach ($typeCounts as $t => $c)
                            <option value="{{ $t }}">{{ $t }} ({{ $c }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-5">
                    <label class="font-black text-xs uppercase block mb-2">Platform</label>
                    <select wire:model.live="platform"
                        class="w-full bg-gray-50 border-2 border-black p-2 font-bold text-xs uppercase">
                        <option value="">Semua Platform</option>
                        <option value="Android">Android</option>
                        <option value="Windows">Windows</option>
                        <option value="Web">Web</option>
                        <option value="Unity">Unity</option>
                        <option value="Games">Games</option>
                        <option value="Java">Java</option>
                        <option value="Firebase">Firebase</option>
                        <option value="MacOS">MacOS</option>
                        <option value="Linux">Linux</option>
                    </select>
                </div>
                <div class="mb-5">
                    <label class="font-black text-xs uppercase block mb-2">Urutan</label>
                    <select wire:model.live="sort"
                        class="w-full bg-gray-50 border-2 border-black p-2 font-bold text-xs uppercase">
                        <option value="latest">⚡ Terbaru</option>
                        <option value="popular">🌟 Paling Populer</option>
                        <option value="most_liked">❤️ Paling Disukai</option>
                        <option value="most_reviewed">💬 Paling Banyak Ulasan</option>
                        <option value="title_asc">🔤 Judul (A - Z)</option>
                    </select>
                </div>
                <div class="space-y-2 pt-2 border-t-2 border-black">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-bold">
                        <input type="checkbox" wire:model.live="onlyTeam" class="w-4 h-4 accent-black">
                        <span>👥 Hanya Tim Kolaborasi</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-bold">
                        <input type="checkbox" wire:model.live="onlyDemo" class="w-4 h-4 accent-black">
                        <span>🚀 Hanya yang ada Live Demo</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-bold">
                        <input type="checkbox" wire:model.live="onlyVideo" class="w-4 h-4 accent-black">
                        <span>🎥 Hanya yang ada Video</span>
                    </label>
                </div>
            </div>
            <div class="pt-6 border-t-4 border-black">
                <button wire:click="resetFilters" @click="mobileFilterOpen = false"
                    class="w-full py-2.5 bg-red-500 text-white font-black text-xs uppercase border-2 border-black shadow-[3px_3px_0px_0px_#000] mb-2">
                    RESET FILTER
                </button>
                <button @click="mobileFilterOpen = false"
                    class="w-full py-2.5 bg-yellow-400 text-black font-black text-xs uppercase border-2 border-black shadow-[3px_3px_0px_0px_#000]">
                    TERAPKAN
                </button>
            </div>
        </aside>
    </div>
</div>
