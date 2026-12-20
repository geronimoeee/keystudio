@extends('layouts.app', ['title' => 'Tentang Key Studio - Ekosistem Karya &amp; Wirausaha Kreator - Creative Universe'])
@section('content')
    @verbatim
        <style>
            @keyframes marquee {
                0% {
                    transform: translateX(0);
                }

                100% {
                    transform: translateX(-50%);
                }
            }

            .animate-marquee {
                animation: marquee 25s linear infinite;
            }

            .shadow-hard {
                box-shadow: 8px 8px 0px 0px #000;
            }

            .shadow-hard-sm {
                box-shadow: 4px 4px 0px 0px #000;
            }

            .bg-grid-pattern {
                background-image: radial-gradient(#000 1.5px, transparent 1.5px);
                background-size: 32px 32px;
            }

            .animate-spin-slow {
                animation: spin 12s linear infinite;
            }
        </style>
        <div
            class="min-h-screen bg-[#FFFDF8] font-sans text-gray-900 selection:bg-black selection:text-yellow-300 overflow-hidden pb-16">
            <section class="py-16 md:py-24 bg-white border-b-4 border-black relative overflow-hidden">
                <div class="absolute inset-0 bg-grid-pattern opacity-15 pointer-events-none"></div>
                <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                        <div class="lg:col-span-7 relative">
                            <div
                                class="inline-flex items-center gap-2 bg-black text-white px-4 py-2 font-black uppercase text-xs md:text-sm border-2 border-black mb-6 shadow-hard-sm transform -rotate-1">
                                <span class="text-yellow-400">⚡</span> TENTANG KEY STUDIO PLATFORM
                            </div>
                            <h1
                                class="text-4xl sm:text-6xl md:text-7xl font-display font-black uppercase leading-[0.9] tracking-tight mb-6">
                                DARI FILE DI LAPTOP <br>
                                MENJADI <span
                                    class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 drop-shadow-[2px_2px_0px_#000]">KARYA
                                    HIDUP.</span>
                            </h1>
                            <div class="bg-yellow-200 border-4 border-black p-5 md:p-6 shadow-hard mb-8 transform rotate-0.5">
                                <p class="text-base sm:text-lg md:text-xl font-bold leading-relaxed text-black">
                                    "Key Studio hadir menjembatani keresahan kreator: banyak karya, eksperimen, dan proyek
                                    pribadi yang sering kali hanya berakhir tersimpan di laptop. Kami membangun ekosistem
                                    terpadu tempat karya diapresiasi, divalidasi, dan dihubungkan langsung ke dunia industri
                                    serta pasar wirausaha."
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-4 border-t-4 border-black pt-6">
                                <img src="/images/keystudio.svg"
                                    class="w-14 h-14 rounded-2xl border-2 border-black bg-black p-1 shadow-hard-sm object-contain"
                                    alt="Key Studio Logo">
                                <div>
                                    <h4 class="font-black text-lg md:text-xl uppercase leading-tight">Key Studio Creative
                                        Ecosystem</h4>
                                    <p class="font-bold text-gray-600 uppercase text-xs tracking-wider">Pusat Karya, Wirausaha &
                                        Talenta Kreator Indonesia</p>
                                </div>
                            </div>
                        </div>
                        <div class="lg:col-span-5 relative">
                            <div
                                class="relative z-10 bg-white border-4 border-black p-3 shadow-hard transform -rotate-2 hover:rotate-0 transition duration-300 group">
                                <div class="w-full aspect-video bg-black border-2 border-black overflow-hidden relative">
                                    <img src="/images/workspace.svg"
                                        class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-500"
                                        alt="Key Studio Workspace">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent">
                                    </div>
                                    <div class="absolute bottom-3 left-3 right-3 text-white">
                                        <span
                                            class="bg-red-500 text-white font-black text-[10px] uppercase px-2 py-0.5 border border-black inline-block mb-1">INDONESIAN
                                            TECH TALENTS</span>
                                        <p class="text-xs font-bold leading-tight line-clamp-1">Menumbuhkan Budaya Rekayasa &
                                            Kreativitas Sejak Proyek Pertama</p>
                                    </div>
                                </div>
                                <div
                                    class="mt-3 flex justify-between items-center bg-gray-50 border-2 border-black p-2.5 font-mono text-xs font-bold">
                                    <span class="flex items-center gap-1.5"><i
                                            class="fa-solid fa-shield-halved text-green-600"></i> Etis & Karya Asli</span>
                                    <span class="bg-black text-white px-2 py-0.5 rounded text-[10px] uppercase">EST. 2026</span>
                                </div>
                            </div>
                            <div
                                class="hidden sm:flex absolute -bottom-8 -left-6 bg-lime-400 border-4 border-black p-3.5 shadow-hard items-center gap-3 z-20 transform rotate-3">
                                <i class="fa-solid fa-users text-2xl text-black"></i>
                                <div>
                                    <p class="font-black text-xs uppercase leading-none">Terbuka Untuk</p>
                                    <p class="font-bold text-[11px] text-gray-800">Semua Kreator di Indonesia</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <div class="bg-black text-white border-b-4 border-black py-3.5 overflow-hidden whitespace-nowrap">
                <div class="inline-flex animate-marquee">
                    <span class="text-xl sm:text-2xl font-black uppercase mx-6 flex items-center gap-4">
                        <span>🚀 KARYA KREATOR</span> <span class="text-lime-400">///</span>
                        <span>🚀 PORTOFOLIO KARYA</span> <span class="text-yellow-400">///</span>
                        <span>🏆 XP & HADIAH</span> <span class="text-lime-400">///</span>
                        <span>💼 ETALASE WIRAUSAHA</span> <span class="text-cyan-400">///</span>
                        <span>⭐ GAMIFIKASI & XP</span> <span class="text-pink-400">///</span>
                        <span>🛡️ 100% KARYA ASLI</span> <span class="text-yellow-400">///</span>
                    </span>
                    <span class="text-xl sm:text-2xl font-black uppercase mx-6 flex items-center gap-4">
                        <span>🚀 KARYA KREATOR</span> <span class="text-lime-400">///</span>
                        <span>🚀 PORTOFOLIO KARYA</span> <span class="text-yellow-400">///</span>
                        <span>🏆 XP & HADIAH</span> <span class="text-lime-400">///</span>
                        <span>💼 ETALASE WIRAUSAHA</span> <span class="text-cyan-400">///</span>
                        <span>⭐ GAMIFIKASI & XP</span> <span class="text-pink-400">///</span>
                        <span>🛡️ 100% KARYA ASLI</span> <span class="text-yellow-400">///</span>
                    </span>
                    <span class="text-xl sm:text-2xl font-black uppercase mx-6 flex items-center gap-4">
                        <span>🚀 KARYA KREATOR</span> <span class="text-lime-400">///</span>
                        <span>🚀 PORTOFOLIO KARYA</span> <span class="text-yellow-400">///</span>
                        <span>🏆 XP & HADIAH</span> <span class="text-lime-400">///</span>
                        <span>💼 ETALASE WIRAUSAHA</span> <span class="text-cyan-400">///</span>
                        <span>⭐ GAMIFIKASI & XP</span> <span class="text-pink-400">///</span>
                        <span>🛡️ 100% KARYA ASLI</span> <span class="text-yellow-400">///</span>
                    </span>
                    <span class="text-xl sm:text-2xl font-black uppercase mx-6 flex items-center gap-4">
                        <span>🚀 KARYA KREATOR</span> <span class="text-lime-400">///</span>
                        <span>🚀 PORTOFOLIO KARYA</span> <span class="text-yellow-400">///</span>
                        <span>🏆 XP & HADIAH</span> <span class="text-lime-400">///</span>
                        <span>💼 ETALASE WIRAUSAHA</span> <span class="text-cyan-400">///</span>
                        <span>⭐ GAMIFIKASI & XP</span> <span class="text-pink-400">///</span>
                        <span>🛡️ 100% KARYA ASLI</span> <span class="text-yellow-400">///</span>
                    </span>
                    <span class="text-xl sm:text-2xl font-black uppercase mx-6 flex items-center gap-4">
                        <span>🚀 KARYA KREATOR</span> <span class="text-lime-400">///</span>
                        <span>🚀 PORTOFOLIO KARYA</span> <span class="text-yellow-400">///</span>
                        <span>🏆 XP & HADIAH</span> <span class="text-lime-400">///</span>
                        <span>💼 ETALASE WIRAUSAHA</span> <span class="text-cyan-400">///</span>
                        <span>⭐ GAMIFIKASI & XP</span> <span class="text-pink-400">///</span>
                        <span>🛡️ 100% KARYA ASLI</span> <span class="text-yellow-400">///</span>
                    </span>
                    <span class="text-xl sm:text-2xl font-black uppercase mx-6 flex items-center gap-4">
                        <span>🚀 KARYA KREATOR</span> <span class="text-lime-400">///</span>
                        <span>🚀 PORTOFOLIO KARYA</span> <span class="text-yellow-400">///</span>
                        <span>🏆 XP & HADIAH</span> <span class="text-lime-400">///</span>
                        <span>💼 ETALASE WIRAUSAHA</span> <span class="text-cyan-400">///</span>
                        <span>⭐ GAMIFIKASI & XP</span> <span class="text-pink-400">///</span>
                        <span>🛡️ 100% KARYA ASLI</span> <span class="text-yellow-400">///</span>
                    </span>
                </div>
            </div>
            <section class="py-16 md:py-20 max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-12 md:mb-16">
                    <span
                        class="bg-blue-600 text-white font-black text-xs uppercase px-3 py-1 border-2 border-black shadow-hard-sm inline-block mb-3">
                        EKOSISTEM KREATIF & REKAYASA KREATOR
                    </span>
                    <h2 class="text-3xl sm:text-5xl font-display font-black uppercase tracking-tight mb-4">
                        4 PILAR UTAMA KEY STUDIO
                    </h2>
                    <p class="text-sm sm:text-base font-bold text-gray-600">
                        Key Studio dirancang secara holistik untuk mendukung perjalanan berkarya, portofolio profesional, dan
                        wirausaha mandiri kreator.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div
                        class="bg-white border-4 border-black p-6 md:p-8 shadow-hard hover:-translate-y-1 transition duration-200 flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div
                                    class="w-14 h-14 bg-cyan-400 text-black flex items-center justify-center text-2xl border-2 border-black shadow-hard-sm">
                                    <i class="fa-solid fa-code-fork"></i>
                                </div>
                                <span
                                    class="font-display font-black text-4xl text-gray-300 group-hover:text-cyan-400 transition-colors">01</span>
                            </div>
                            <h3 class="text-2xl font-display font-black uppercase mb-2">Showcase Karya & Proyek Nyata</h3>
                            <p class="font-medium text-gray-700 text-sm leading-relaxed mb-4">
                                Kreator dapat mempublikasikan karya Web App, Mobile App, hingga Game dengan dukungan galeri
                                multi-foto, video YouTube, dan integrasi GitHub.
                            </p>
                        </div>
                        <div class="pt-4 border-t-2 border-black flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-500 uppercase">Live Demo & Video</span>
                            <a href="/explore"
                                class="font-black text-xs uppercase bg-black text-white px-3 py-1.5 hover:bg-cyan-400 hover:text-black border border-black transition">
                                Jelajahi Karya →
                            </a>
                        </div>
                    </div>

                    <div
                        class="bg-white border-4 border-black p-6 md:p-8 shadow-hard hover:-translate-y-1 transition duration-200 flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div
                                    class="w-14 h-14 bg-lime-400 text-black flex items-center justify-center text-2xl border-2 border-black shadow-hard-sm">
                                    <i class="fa-solid fa-shop"></i>
                                </div>
                                <span
                                    class="font-display font-black text-4xl text-gray-300 group-hover:text-lime-400 transition-colors">02</span>
                            </div>
                            <h3 class="text-2xl font-display font-black uppercase mb-2">Etalase Wirausaha & Jasa</h3>
                            <p class="font-medium text-gray-700 text-sm leading-relaxed mb-4">
                                Layanan profesional terkurasi bagi UMKM dan publik: jasa pembuatan website, desain UI/UX,
                                merchandise, aset digital, hingga produk kuliner. Transaksi langsung via WhatsApp tanpa potongan
                                biaya.
                            </p>
                        </div>
                        <div class="pt-4 border-t-2 border-black flex items-center justify-between">
                            <span class="text-xs font-bold text-green-700 uppercase font-black"><i
                                    class="fa-solid fa-shield-check"></i> Karya Asli 100%</span>
                            <a href="/services"
                                class="font-black text-xs uppercase bg-black text-white px-3 py-1.5 hover:bg-lime-400 hover:text-black border border-black transition">
                                Lihat Jasa UMKM →
                            </a>
                        </div>
                    </div>
                    <div
                        class="bg-white border-4 border-black p-6 md:p-8 shadow-hard hover:-translate-y-1 transition duration-200 flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div
                                    class="w-14 h-14 bg-yellow-400 text-black flex items-center justify-center text-2xl border-2 border-black shadow-hard-sm">
                                    <i class="fa-solid fa-newspaper"></i>
                                </div>
                                <span
                                    class="font-display font-black text-4xl text-gray-300 group-hover:text-yellow-400 transition-colors">03</span>
                            </div>
                            <h3 class="text-2xl font-display font-black uppercase mb-2">Artikel & Knowledge Base</h3>
                            <p class="font-medium text-gray-700 text-sm leading-relaxed mb-4">
                                Media publikasi artikel bermanfaat, studi kasus industri, ulasan tren teknologi, dan dokumentasi
                                arsitektur perangkat lunak yang ditulis oleh Key untuk mencerdaskan komunitas.
                            </p>
                        </div>
                        <div class="pt-4 border-t-2 border-black flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-500 uppercase">Literasi Digital</span>
                            <a href="/articles"
                                class="font-black text-xs uppercase bg-black text-white px-3 py-1.5 hover:bg-yellow-400 hover:text-black border border-black transition">
                                Baca Artikel →
                            </a>
                        </div>
                    </div>
                    <div
                        class="bg-white border-4 border-black p-6 md:p-8 shadow-hard hover:-translate-y-1 transition duration-200 flex flex-col justify-between group">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div
                                    class="w-14 h-14 bg-pink-400 text-black flex items-center justify-center text-2xl border-2 border-black shadow-hard-sm">
                                    <i class="fa-solid fa-gamepad"></i>
                                </div>
                                <span
                                    class="font-display font-black text-4xl text-gray-300 group-hover:text-pink-400 transition-colors">04</span>
                            </div>
                            <h3 class="text-2xl font-display font-black uppercase mb-2">Gamifikasi & Hadiah</h3>
                            <p class="font-medium text-gray-700 text-sm leading-relaxed mb-4">
                                Dapatkan Experience Points (XP) dan Koin dari aktivitas berkarya. Kumpulkan lencana pencapaian
                                dan kustomisasi avatar.
                            </p>
                        </div>
                        <div class="pt-4 border-t-2 border-black flex items-center justify-between">
                            <span class="text-xs font-bold text-gray-500 uppercase">XP, Tim, & Hadiah</span>
                            <a href="/kreator"
                                class="font-black text-xs uppercase bg-black text-white px-3 py-1.5 hover:bg-pink-400 hover:text-black border border-black transition">
                                Direktori Kreator →
                            </a>
                        </div>
                    </div>
                </div>
            </section>
            <section class="py-12 bg-amber-100 border-y-4 border-black">
                <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div
                        class="bg-white border-4 border-black p-6 md:p-8 shadow-hard flex flex-col md:flex-row items-center gap-6">
                        <div
                            class="w-20 h-20 bg-black text-yellow-300 flex items-center justify-center text-4xl border-2 border-black shrink-0">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                        <div class="flex-1 text-center md:text-left">
                            <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 mb-2">
                                <span
                                    class="bg-red-600 text-white font-black text-[10px] md:text-xs uppercase px-2.5 py-0.5 border border-black">KOMITMEN
                                    INTEGRITAS</span>
                                <span
                                    class="bg-yellow-300 text-black font-black text-[10px] md:text-xs uppercase px-2.5 py-0.5 border border-black">ZERO
                                    TOLERANCE PLAGIAT</span>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-display font-black uppercase mb-1">
                                Menolak Keras Karya Curian & Penipuan
                            </h3>
                            <p class="font-medium text-gray-700 text-xs sm:text-sm leading-relaxed">
                                Platform Key Studio dibangun dengan standar etika tinggi. Kami secara ketat melarang karya
                                jiplakan, penipuan, dan jasa ilegal. Setiap penawaran difilter untuk memastikan hanya produk
                                sah, jasa komersial UMKM, dan portofolio orisinal yang beredar.
                            </p>
                        </div>
                        <div class="shrink-0">
                            <a href="/guidelines"
                                class="px-5 py-3 bg-black text-white hover:bg-yellow-400 hover:text-black font-black text-xs uppercase border-2 border-black shadow-hard-sm transition inline-block">
                                Baca Panduan Etika →
                            </a>
                        </div>
                    </div>
                </div>
            </section>
            <section class="py-16 md:py-20 bg-blue-600 border-b-4 border-black text-white relative overflow-hidden">
                <div class="absolute inset-0 bg-grid-pattern opacity-10 pointer-events-none"></div>
                <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div class="text-center mb-12">
                        <span
                            class="bg-black text-yellow-300 font-black text-xs uppercase px-3 py-1 border-2 border-white shadow-hard-sm inline-block mb-3">
                            STATISTIK REAL-TIME
                        </span>
                        <h2 class="text-3xl sm:text-5xl font-display font-black uppercase tracking-tight">
                            DENYUT EKOSISTEM KEY STUDIO
                        </h2>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-6">
                        <div
                            class="bg-white text-black p-5 border-4 border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] text-center">
                            <div class="text-3xl sm:text-4xl font-display font-black mb-1 text-blue-600">
                            @endverbatim
                            {{ number_format(\App\Models\Project::published()->count()) }}
                            @verbatim
                            </div>
                            <div class="text-[11px] font-black uppercase tracking-wider text-gray-700">Karya Publik</div>
                        </div>
                        <div
                            class="bg-white text-black p-5 border-4 border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] text-center">
                            <div class="text-3xl sm:text-4xl font-display font-black mb-1 text-green-600">
                            @endverbatim
                            {{ number_format(\App\Models\Service::published()->count()) }}
                            @verbatim
                            </div>
                            <div class="text-[11px] font-black uppercase tracking-wider text-gray-700">Jasa & Produk</div>
                        </div>
                        <div
                            class="bg-white text-black p-5 border-4 border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] text-center">
                            <div class="text-3xl sm:text-4xl font-display font-black mb-1 text-purple-600">
                            @endverbatim
                            {{ number_format(\App\Models\User::creators()->count()) }}
                            @verbatim
                            </div>
                            <div class="text-[11px] font-black uppercase tracking-wider text-gray-700">Kreator</div>
                        </div>
                        <div
                            class="bg-white text-black p-5 border-4 border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] text-center">
                            <div class="text-3xl sm:text-4xl font-display font-black mb-1 text-yellow-600">
                            @endverbatim
                            {{ number_format(\App\Models\Article::count()) }}
                            @verbatim
                            </div>
                            <div class="text-[11px] font-black uppercase tracking-wider text-gray-700">Artikel</div>
                        </div>
                        <div
                            class="bg-white text-black p-5 border-4 border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] text-center">
                            <div class="text-3xl sm:text-4xl font-display font-black mb-1 text-red-600">
                            @endverbatim
                            {{ number_format(\Illuminate\Support\Facades\DB::table('likes')->count()) }}
                            @verbatim
                            </div>
                            <div class="text-[11px] font-black uppercase tracking-wider text-gray-700">Apresiasi</div>
                        </div>
                        <div
                            class="bg-white text-black p-5 border-4 border-black shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] text-center">
                            <div class="text-3xl sm:text-4xl font-display font-black mb-1 text-cyan-600">
                            @endverbatim
                            {{ number_format(\App\Models\Project::published()->sum('views')) }}
                            @verbatim
                            </div>
                            <div class="text-[11px] font-black uppercase tracking-wider text-gray-700">Total Views</div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="py-16 md:py-20 max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-12">
                    <h2 class="text-3xl sm:text-5xl font-display font-black uppercase tracking-tight mb-3">
                        BAGAIMANA CARA KERJANYA?
                    </h2>
                    <p class="text-sm sm:text-base font-bold text-gray-600">
                        Mudah, terstruktur, dan memberdayakan kreator sejak langkah pertama.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white border-4 border-black p-6 shadow-hard relative">
                        <div
                            class="w-10 h-10 bg-black text-white font-black text-lg flex items-center justify-center mb-4 border-2 border-black">
                            1
                        </div>
                        <h3 class="font-display font-black text-xl uppercase mb-2">Daftar & Bangun Profil</h3>
                        <p class="text-xs sm:text-sm font-medium text-gray-600 leading-relaxed">
                            Buat akun kreator dengan email terverifikasi. Tambahkan bio, keahlian utama, tautan GitHub/LinkedIn,
                            dan kontak WhatsApp bisnis.
                        </p>
                    </div>
                    <div class="bg-white border-4 border-black p-6 shadow-hard relative">
                        <div
                            class="w-10 h-10 bg-yellow-400 text-black font-black text-lg flex items-center justify-center mb-4 border-2 border-black">
                            2
                        </div>
                        <h3 class="font-display font-black text-xl uppercase mb-2">Publikasi Karya & Jasa</h3>
                        <p class="text-xs sm:text-sm font-medium text-gray-600 leading-relaxed">
                            Unggah proyek terbaikmu. Pasang tawaran jasa profesional dan produk UMKM dengan galeri serta video
                            demo.
                        </p>
                    </div>
                    <div class="bg-white border-4 border-black p-6 shadow-hard relative">
                        <div
                            class="w-10 h-10 bg-lime-400 text-black font-black text-lg flex items-center justify-center mb-4 border-2 border-black">
                            3
                        </div>
                        <h3 class="font-display font-black text-xl uppercase mb-2">Kumpulkan XP & Klien</h3>
                        <p class="text-xs sm:text-sm font-medium text-gray-600 leading-relaxed">
                            Dapatkan review bintang 5 dari klien, validasi karya dari Key, kumpulkan lencana prestasi, dan
                            perkuat reputasi profesionalmu untuk karier masa depan.
                        </p>
                    </div>
                </div>
            </section>
            <section class="py-16 md:py-20 bg-white border-t-4 border-black">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
                    <div class="inline-block p-4 bg-yellow-300 border-4 border-black shadow-hard transform -rotate-1 mb-8">
                        <h2 class="text-3xl sm:text-5xl font-display font-black uppercase leading-tight text-black">
                            SIAP MEMBANGUN REPUTASI?
                        </h2>
                    </div>
                    <p class="text-base sm:text-lg font-bold text-gray-700 mb-8 max-w-2xl mx-auto">
                        Jangan biarkan karyamu hanya tersimpan di laptop. Bergabunglah dengan talenta kreatif lainnya di Key
                        Studio sekarang juga!
                    </p>
                    <div class="flex flex-wrap gap-4 justify-center items-center mb-12">
                        <a href="/kreator/register"
                            class="px-8 py-4 bg-black text-white hover:bg-lime-400 hover:text-black font-black text-base uppercase border-4 border-black shadow-hard hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                            🚀 Gabung Sekarang (Gratis)
                        </a>
                        <a href="/explore"
                            class="px-8 py-4 bg-white text-black hover:bg-yellow-400 font-black text-base uppercase border-4 border-black shadow-hard hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
                            🔍 Telusuri Karya
                        </a>
                    </div>
                    <div
                        class="pt-8 border-t-2 border-black flex flex-wrap justify-center items-center gap-4 sm:gap-8 font-mono text-xs font-black uppercase text-gray-600">
                        <a href="/guidelines" class="hover:text-black hover:underline decoration-2">
                            <i class="fa-solid fa-book-open"></i> Panduan Komunitas
                        </a>
                        <span>•</span>
                        <a href="/terms-of-service" class="hover:text-black hover:underline decoration-2">
                            <i class="fa-solid fa-file-contract"></i> Ketentuan Layanan
                        </a>
                        <span>•</span>
                        <a href="/privacy-policy" class="hover:text-black hover:underline decoration-2">
                            <i class="fa-solid fa-user-shield"></i> Kebijakan Privasi
                        </a>
                        <span>•</span>

                    </div>
                </div>
            </section>
        </div>
    @endverbatim
@endsection
