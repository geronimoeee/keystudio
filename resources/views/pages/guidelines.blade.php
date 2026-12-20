@extends('layouts.app', ['title' => 'Panduan Komunitas &amp; Standar Platform – Key Studio - Creative Universe'])
@section('content')
    @verbatim

        <section class="bg-black text-white border-b-8 border-yellow-400 relative overflow-hidden py-16 md:py-24">
            <div
                class="absolute inset-0 bg-[radial-gradient(#facc15_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none">
            </div>
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div
                    class="inline-flex items-center gap-2 bg-yellow-400 text-black px-4 py-1.5 font-black uppercase text-xs md:text-sm border-2 border-white mb-6 shadow-[4px_4px_0px_0px_#fff] transform -rotate-1">
                    <i class="fa-solid fa-book-open"></i> STANDAR KOMUNITAS & PANDUAN KREATOR
                </div>
                <h1 class="text-4xl sm:text-6xl font-black uppercase tracking-tight leading-[1.05] mb-6">
                    PANDUAN KOMUNITAS &<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 via-yellow-200 to-white">
                        STANDAR INOVASI KARYA.
                    </span>
                </h1>
                <p class="text-lg md:text-xl font-medium text-gray-300 max-w-3xl leading-relaxed">
                    Panduan komprehensif bagi seluruh kreator dan inovator lintas bidang. Pelajari aturan orisinalitas karya,
                    sistem reputasi XP &amp; KeyCoins, standar upload karya multimedia, dan etalase wirausaha mandiri.
                </p>
                <div class="mt-8 pt-6 border-t border-white/20 flex flex-wrap items-center gap-3">
                    <a href="/guidelines"
                        class="px-4 py-2 bg-yellow-400 text-black font-black text-xs uppercase border-2 border-white shadow-[3px_3px_0px_0px_#fff] flex items-center gap-2">
                        <i class="fa-solid fa-book-open"></i> 1. Panduan Komunitas
                    </a>
                    <a href="/terms-of-service"
                        class="px-4 py-2 bg-white/10 hover:bg-white hover:text-black text-white font-black text-xs uppercase border border-white/30 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-file-contract"></i> 2. Ketentuan Layanan
                    </a>
                    <a href="/privacy-policy"
                        class="px-4 py-2 bg-white/10 hover:bg-white hover:text-black text-white font-black text-xs uppercase border border-white/30 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved"></i> 3. Kebijakan Privasi Data
                    </a>
                </div>
                <div class="mt-6 flex flex-wrap gap-2 text-xs font-mono">
                    <span class="text-gray-400 py-1 font-bold">Lompat Ke:</span>
                    <a href="#gamifikasi"
                        class="px-2.5 py-1 bg-white/5 hover:bg-yellow-400 hover:text-black text-gray-300 border border-white/20 transition">Gamifikasi
                        & XP</a>
                    <a href="#upload-karya"
                        class="px-2.5 py-1 bg-white/5 hover:bg-yellow-400 hover:text-black text-gray-300 border border-white/20 transition">Upload
                        Karya</a>
                    <a href="#wirausaha"
                        class="px-2.5 py-1 bg-white/5 hover:bg-yellow-400 hover:text-black text-gray-300 border border-white/20 transition">Etalase
                        Wirausaha</a>
                    <a href="#rewards"
                        class="px-2.5 py-1 bg-white/5 hover:bg-yellow-400 hover:text-black text-gray-300 border border-white/20 transition">KeyCoins
                        & Rewards</a>
                    <a href="#orisinalitas"
                        class="px-2.5 py-1 bg-white/5 hover:bg-red-500 hover:text-white text-red-300 border border-red-400/30 transition">Orisinalitas
                        Karya</a>
                    <a href="#keamanan"
                        class="px-2.5 py-1 bg-white/5 hover:bg-cyan-400 hover:text-black text-gray-300 border border-white/20 transition">Keamanan
                        & Bantuan</a>
                </div>
            </div>
        </section>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
            <div class="space-y-12">
                <section id="gamifikasi" class="bg-white border-4 border-black p-6 sm:p-10 shadow-[8px_8px_0px_0px_#000]">
                    <div class="flex items-center gap-4 mb-6 border-b-4 border-black pb-4">
                        <div
                            class="w-12 h-12 bg-yellow-400 border-2 border-black flex items-center justify-center text-2xl shadow-[4px_4px_0px_0px_#000]">
                            <i class="fa-solid fa-gamepad"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight">1. Sistem Gamifikasi (XP &
                                Level Kreator)</h2>
                            <p class="text-xs font-bold text-gray-500 uppercase">Tingkatkan reputasi profil dan portofolio karya
                                Anda</p>
                        </div>
                    </div>
                    <p class="text-base sm:text-lg font-medium text-gray-700 mb-6 leading-relaxed">
                        Setiap karya, jasa, dan kontribusi positif di platform Key Studio menghasilkan <strong>Experience Points
                            (XP)</strong>. Kumpulkan XP untuk meningkatkan level rank dan tampil di *Leaderboard* nasional
                        talenta inovatif Indonesia!
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
                        <div class="border-2 border-black p-4 bg-blue-50 shadow-[3px_3px_0px_0px_#000] text-center">
                            <i class="fa-solid fa-user-plus text-blue-600 text-2xl mb-2 block"></i>
                            <div class="font-black text-xs uppercase leading-tight mb-2">Registrasi Akun</div>
                            <span
                                class="inline-block bg-blue-600 text-white font-black text-xs px-2 py-0.5 border border-black">+50
                                XP</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-green-50 shadow-[3px_3px_0px_0px_#000] text-center">
                            <i class="fa-solid fa-cloud-arrow-up text-green-600 text-2xl mb-2 block"></i>
                            <div class="font-black text-xs uppercase leading-tight mb-2">Upload Karya</div>
                            <span
                                class="inline-block bg-green-600 text-white font-black text-xs px-2 py-0.5 border border-black">+100
                                XP</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-emerald-50 shadow-[3px_3px_0px_0px_#000] text-center">
                            <i class="fa-solid fa-store text-emerald-600 text-2xl mb-2 block"></i>
                            <div class="font-black text-xs uppercase leading-tight mb-2">Daftar Jasa/Produk</div>
                            <span
                                class="inline-block bg-emerald-600 text-white font-black text-xs px-2 py-0.5 border border-black">+50
                                XP</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-pink-50 shadow-[3px_3px_0px_0px_#000] text-center">
                            <i class="fa-solid fa-heart text-pink-600 text-2xl mb-2 block"></i>
                            <div class="font-black text-xs uppercase leading-tight mb-2">Apresiasi / Like</div>
                            <span
                                class="inline-block bg-pink-600 text-white font-black text-xs px-2 py-0.5 border border-black">+10
                                XP</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-amber-50 shadow-[3px_3px_0px_0px_#000] text-center">
                            <i class="fa-solid fa-trophy text-amber-600 text-2xl mb-2 block"></i>
                            <div class="font-black text-xs uppercase leading-tight mb-2">Review Positif (jasa: order selesai)
                            </div>
                            <span
                                class="inline-block bg-amber-500 text-black font-black text-xs px-2 py-0.5 border border-black">+25
                                XP</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-purple-50 shadow-[3px_3px_0px_0px_#000] text-center">
                            <i class="fa-brands fa-whatsapp text-purple-600 text-2xl mb-2 block"></i>
                            <div class="font-black text-xs uppercase leading-tight mb-2">Order Jasa Selesai</div>
                            <span
                                class="inline-block bg-purple-600 text-white font-black text-xs px-2 py-0.5 border border-black">+15
                                XP</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-lime-50 shadow-[3px_3px_0px_0px_#000] text-center">
                            <i class="fa-solid fa-calendar-check text-lime-700 text-2xl mb-2 block"></i>
                            <div class="font-black text-xs uppercase leading-tight mb-2">Klaim Harian</div>
                            <span
                                class="inline-block bg-lime-600 text-white font-black text-xs px-2 py-0.5 border border-black">+10
                                XP</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-lime-50 shadow-[3px_3px_0px_0px_#000] text-center">
                            <i class="fa-solid fa-code-branch text-lime-700 text-2xl mb-2 block"></i>
                            <div class="font-black text-xs uppercase leading-tight mb-2">Devlog (maks 3 per hari)</div>
                            <span
                                class="inline-block bg-lime-600 text-white font-black text-xs px-2 py-0.5 border border-black">+5
                                XP</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-lime-50 shadow-[3px_3px_0px_0px_#000] text-center">
                            <i class="fa-solid fa-fire text-lime-700 text-2xl mb-2 block"></i>
                            <div class="font-black text-xs uppercase leading-tight mb-2">Check-in hari ke-7</div>
                            <span
                                class="inline-block bg-lime-600 text-white font-black text-xs px-2 py-0.5 border border-black">+30
                                XP</span>
                        </div>
                    </div>
                    <h3 class="font-black text-sm uppercase tracking-wider mb-4 text-gray-600">Jenjang Tingkat Level & Rank
                        Kreator</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                        <div class="border-2 border-black p-4 bg-gray-100 shadow-[3px_3px_0px_0px_#000]">
                            <span class="text-3xl block mb-2"><i class="fa-solid fa-shield-halved text-gray-500"></i></span>
                            <p class="font-black text-sm uppercase">NOVICE</p>
                            <p class="text-xs font-bold text-gray-500">0 – 199 XP</p>
                        </div>
                        <div class="border-2 border-black p-4 bg-lime-100 shadow-[3px_3px_0px_0px_#000]">
                            <span class="text-3xl block mb-2"><i class="fa-solid fa-shield text-lime-600"></i></span>
                            <p class="font-black text-sm uppercase">APPRENTICE</p>
                            <p class="text-xs font-bold text-gray-500">200 – 499 XP</p>
                        </div>
                        <div class="border-2 border-black p-4 bg-cyan-100 shadow-[3px_3px_0px_0px_#000]">
                            <span class="text-3xl block mb-2"><i class="fa-solid fa-bolt text-cyan-600"></i></span>
                            <p class="font-black text-sm uppercase">ADEPT</p>
                            <p class="text-xs font-bold text-gray-500">500 – 999 XP</p>
                        </div>
                        <div class="border-2 border-black p-4 bg-yellow-200 shadow-[4px_4px_0px_0px_#000]">
                            <span class="text-3xl block mb-2"><i class="fa-solid fa-crown text-yellow-600"></i></span>
                            <p class="font-black text-sm uppercase">MASTER</p>
                            <p class="text-xs font-bold text-gray-700">1000+ XP</p>
                        </div>
                    </div>
                </section>
                <section id="upload-karya" class="bg-white border-4 border-black p-6 sm:p-10 shadow-[8px_8px_0px_0px_#000]">
                    <div class="flex items-center gap-4 mb-6 border-b-4 border-black pb-4">
                        <div
                            class="w-12 h-12 bg-cyan-400 border-2 border-black flex items-center justify-center text-2xl shadow-[4px_4px_0px_0px_#000]">
                            <i class="fa-solid fa-lightbulb"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight">2. Panduan Upload Karya &
                                Portofolio</h2>
                            <p class="text-xs font-bold text-gray-500 uppercase">Standar format untuk seluruh bidang studi,
                                teknologi, dan disiplin ilmu</p>
                        </div>
                    </div>
                    <p class="text-base sm:text-lg font-medium text-gray-700 mb-6 leading-relaxed">
                        Karya yang Anda unggah menjadi portofolio resmi yang dapat diakses oleh publik, industri, rekan
                        kolaborator, dan calon klien. Platform terbuka untuk <strong>seluruh bidang</strong>: Software & Games,
                        Desain & Animasi, Rekayasa Hardware & IoT, Bisnis & Manajemen, Sains, Komunikasi, dan Karya Seni
                        Kreatif.
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="border-2 border-black p-5 bg-cyan-50 shadow-[3px_3px_0px_0px_#000]">
                            <span
                                class="bg-cyan-400 text-black font-black uppercase text-xs px-2 py-0.5 border border-black inline-block mb-3">A.
                                Thumbnail & Visual HD</span>
                            <p class="text-sm font-semibold text-gray-700">
                                Gunakan gambar beresolusi tajam dengan rasio landscape <strong>16:9</strong> atau
                                <strong>4:3</strong>. Format yang didukung: JPG, PNG, WEBP. Ukuran optimal: minimum 1280×720
                                piksel.
                            </p>
                        </div>
                        <div class="border-2 border-black p-5 bg-lime-50 shadow-[3px_3px_0px_0px_#000]">
                            <span
                                class="bg-lime-400 text-black font-black uppercase text-xs px-2 py-0.5 border border-black inline-block mb-3">B.
                                Judul & Deskripsi Solutif</span>
                            <p class="text-sm font-semibold text-gray-700">
                                Berikan judul yang informatif dan menarik. Ceritakan latar belakang masalah, fitur kunci,
                                metodologi/teknologi yang digunakan, serta dampak atau hasil karya.
                            </p>
                        </div>
                        <div class="border-2 border-black p-5 bg-pink-50 shadow-[3px_3px_0px_0px_#000]">
                            <span
                                class="bg-pink-400 text-black font-black uppercase text-xs px-2 py-0.5 border border-black inline-block mb-3">C.
                                Tautan Demo & Repository</span>
                            <p class="text-sm font-semibold text-gray-700">
                                Cantumkan tautan <strong>Live Demo</strong> (URL web, APK, Figma, Behance, atau Drive) dan
                                tautan <strong>Source Code / Dokumentasi</strong> agar karya dapat langsung diinspeksi.
                            </p>
                        </div>
                        <div class="border-2 border-black p-5 bg-purple-50 shadow-[3px_3px_0px_0px_#000]">
                            <span
                                class="bg-purple-400 text-black font-black uppercase text-xs px-2 py-0.5 border border-black inline-block mb-3">D.
                                Video Demo YouTube</span>
                            <p class="text-sm font-semibold text-gray-700">
                                Sertakan tautan video demo dari <strong>YouTube</strong>. Video akan otomatis disematkan secara
                                responsif di halaman detail karya Anda dengan pemutar video yang elegan.
                            </p>
                        </div>
                    </div>
                    <div class="mt-6 p-4 bg-yellow-50 border-2 border-black border-l-8 border-l-yellow-400">
                        <p class="font-black text-sm uppercase text-yellow-800 mb-1"><i
                                class="fa-solid fa-circle-info mr-1"></i> Kolaborasi Tim (Multi-Author)</p>
                        <p class="text-sm text-gray-700">
                            Jika karya dikerjakan berkelompok, Anda dapat menambahkan anggota tim di form karya. Nama mereka
                            tampil di tab Tim pada halaman karya.
                        </p>
                    </div>
                </section>
                <section id="wirausaha" class="bg-white border-4 border-black p-6 sm:p-10 shadow-[8px_8px_0px_0px_#000]">
                    <div class="flex items-center gap-4 mb-6 border-b-4 border-black pb-4">
                        <div
                            class="w-12 h-12 bg-emerald-400 border-2 border-black flex items-center justify-center text-2xl shadow-[4px_4px_0px_0px_#000]">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight">3. Etalase Wirausaha & Jasa
                                Mandiri</h2>
                            <p class="text-xs font-bold text-gray-500 uppercase">Promosikan produk & layanan profesional Anda
                                kepada klien publik & UMKM</p>
                        </div>
                    </div>
                    <div class="p-5 bg-emerald-50 border-2 border-emerald-500 mb-8">
                        <p class="font-black text-emerald-800 text-sm uppercase mb-2"><i
                                class="fa-solid fa-shield-halved mr-1 text-blue-600"></i> Etalase Profesional Mandiri ≠ Karya
                            Curian</p>
                        <p class="text-sm text-gray-800 leading-relaxed">
                            Fitur ini <strong>dikhususkan bagi kreator yang menawarkan jasa profesional ke
                                publik/industri</strong>: pembuatan website bisnis, logo branding UMKM, video editing komersial,
                            IoT prototyping, dll. Bukan untuk menjual karya orang lain atau jasa ilegal.
                        </p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <h3 class="font-black text-lg uppercase border-b-2 border-black pb-2 mb-4">Kategori Jasa yang
                                Diizinkan</h3>
                            <ul class="space-y-2 text-sm font-semibold text-gray-700">
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-500"></i>
                                    Jasa pembuatan website (landing page, company profile, e-commerce)</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-500"></i>
                                    Jasa desain UI/UX, logo, branding, poster promosi, ilustrasi visual</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-500"></i>
                                    Jasa video editing, animasi, konten media sosial (Reels, TikTok, YouTube)</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-500"></i>
                                    Jasa pemrograman software aplikasi bisnis, POS, inventaris</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-500"></i>
                                    Produk digital: template desain, 3D assets, e-book kreatif mandiri</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-500"></i>
                                    Jasa fotografi produk, voice over, copywriting komersial</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="font-black text-lg uppercase border-b-2 border-red-500 pb-2 mb-4 text-red-700">Kategori
                                yang DILARANG KERAS</h3>
                            <ul class="space-y-2 text-sm font-semibold text-gray-700">
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark text-red-500"></i>
                                    Menjual karya jiplakan atau mengaku membuat karya orang lain</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark text-red-500"></i> Jual
                                    beli source code atau aset curian dan bajakan</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark text-red-500"></i>
                                    Penipuan, peretasan, atau pemalsuan dokumen dan sertifikat</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark text-red-500"></i>
                                    Menyebarkan data pribadi atau materi rahasia milik orang lain</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark text-red-500"></i>
                                    Konten berbau SARA, ujaran kebencian, malware, atau pornografi</li>
                                <li class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark text-red-500"></i>
                                    Penipuan atau klaim portofolio palsu milik orang lain</li>
                            </ul>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="border-2 border-black p-4 bg-gray-50 shadow-[2px_2px_0px_0px_#000]">
                            <span class="font-black text-xs uppercase block mb-1"><i
                                    class="fa-solid fa-images text-blue-600 mr-1"></i> Galeri Portofolio Jasa</span>
                            <p class="text-xs text-gray-600 font-medium">Unggah hingga 5 foto galeri untuk menunjukkan hasil
                                karya nyata Anda kepada calon pelanggan.</p>
                        </div>
                        <div class="border-2 border-black p-4 bg-gray-50 shadow-[2px_2px_0px_0px_#000]">
                            <span class="font-black text-xs uppercase block mb-1"><i
                                    class="fa-brands fa-youtube text-red-500 mr-1"></i> Video Showreel YouTube</span>
                            <p class="text-xs text-gray-600 font-medium">Sematkan video showreel atau penjelasan layanan
                                langsung dari kanal YouTube Anda.</p>
                        </div>
                        <div class="border-2 border-black p-4 bg-gray-50 shadow-[2px_2px_0px_0px_#000]">
                            <span class="font-black text-xs uppercase block mb-1"><i
                                    class="fa-brands fa-whatsapp text-emerald-600 mr-1"></i> Kontak Langsung via
                                WhatsApp</span>
                            <p class="text-xs text-gray-600 font-medium">Calon klien menghubungi Anda langsung secara P2P. 100%
                                tanpa potongan komisi dari Key Studio.</p>
                        </div>
                    </div>
                </section>
                <section id="rewards" class="bg-white border-4 border-black p-6 sm:p-10 shadow-[8px_8px_0px_0px_#000]">
                    <div class="flex items-center gap-4 mb-6 border-b-4 border-black pb-4">
                        <div
                            class="w-12 h-12 bg-lime-400 border-2 border-black flex items-center justify-center text-2xl shadow-[4px_4px_0px_0px_#000]">
                            <i class="fa-solid fa-coins"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight">4. KeyCoins & Rewards Hub</h2>
                            <p class="text-xs font-bold text-gray-500 uppercase">Tukarkan koin apresiasi dengan kosmetik profil
                                & rewards eksklusif</p>
                        </div>
                    </div>
                    <p class="text-base font-medium text-gray-700 mb-6 leading-relaxed">
                        <strong>KeyCoins</strong> adalah koin apresiasi internal platform. Dapatkan KeyCoins dari berbagai
                        aktivitas positif dan tukarkan dengan item eksklusif di <a href="/kreator/rewards"
                            class="font-black underline text-lime-700 hover:text-black">Rewards Hub</a>!
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                        <div class="border-2 border-black p-4 bg-lime-50 shadow-[3px_3px_0px_0px_#000]">
                            <i class="fa-solid fa-cloud-arrow-up text-lime-700 text-2xl mb-2 block"></i>
                            <p class="font-black text-sm uppercase mb-1">Upload Karya Baru</p>
                            <span
                                class="inline-block bg-lime-600 text-white font-black text-xs px-2 py-0.5 border border-black">+25
                                KeyCoins</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-lime-50 shadow-[3px_3px_0px_0px_#000]">
                            <i class="fa-solid fa-store text-lime-700 text-2xl mb-2 block"></i>
                            <p class="font-black text-sm uppercase mb-1">Daftar Jasa Wirausaha</p>
                            <span
                                class="inline-block bg-lime-600 text-white font-black text-xs px-2 py-0.5 border border-black">+15
                                KeyCoins</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-lime-50 shadow-[3px_3px_0px_0px_#000]">
                            <i class="fa-solid fa-heart text-lime-700 text-2xl mb-2 block"></i>
                            <p class="font-black text-sm uppercase mb-1">Menerima Apresiasi / Like</p>
                            <span
                                class="inline-block bg-lime-600 text-white font-black text-xs px-2 py-0.5 border border-black">+5
                                KeyCoins</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-lime-50 shadow-[3px_3px_0px_0px_#000]">
                            <i class="fa-solid fa-calendar-check text-lime-700 text-2xl mb-2 block"></i>
                            <p class="font-black text-sm uppercase mb-1">Check-in Harian</p>
                            <span
                                class="inline-block bg-lime-600 text-white font-black text-xs px-2 py-0.5 border border-black">+5
                                KeyCoins</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-lime-50 shadow-[3px_3px_0px_0px_#000]">
                            <i class="fa-solid fa-fire text-lime-700 text-2xl mb-2 block"></i>
                            <p class="font-black text-sm uppercase mb-1">Check-in Hari ke-7</p>
                            <span
                                class="inline-block bg-lime-600 text-white font-black text-xs px-2 py-0.5 border border-black">+25
                                KeyCoins</span>
                        </div>
                        <div class="border-2 border-black p-4 bg-lime-50 shadow-[3px_3px_0px_0px_#000]">
                            <i class="fa-solid fa-trophy text-lime-700 text-2xl mb-2 block"></i>
                            <p class="font-black text-sm uppercase mb-1">Membuka Pencapaian</p>
                            <span
                                class="inline-block bg-lime-600 text-white font-black text-xs px-2 py-0.5 border border-black">+100
                                s/d +2000</span>
                        </div>
                    </div>
                    <h3 class="font-black text-lg uppercase border-b-2 border-black pb-2 mb-4">Katalog Hadiah & Kosmetik Profil
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-start gap-3 border-2 border-black p-4 bg-gray-50 shadow-[2px_2px_0px_0px_#000]">
                            <span class="text-2xl">🖼️</span>
                            <div>
                                <p class="font-black text-sm uppercase">Avatar Frame Kosmetik Profil</p>
                                <p class="text-xs text-gray-600 mt-0.5">Bingkai berwarna di sekeliling avatar pada halaman
                                    profilmu.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 border-2 border-black p-4 bg-gray-50 shadow-[2px_2px_0px_0px_#000]">
                            <span class="text-2xl">👑</span>
                            <div>
                                <p class="font-black text-sm uppercase">Warna Nama Gradient & Badges</p>
                                <p class="text-xs text-gray-600 mt-0.5">Warna khusus untuk namamu di halaman profil.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 border-2 border-black p-4 bg-gray-50 shadow-[2px_2px_0px_0px_#000]">
                            <span class="text-2xl">🐾</span>
                            <div>
                                <p class="font-black text-sm uppercase">Companion Pets Virtual</p>
                                <p class="text-xs text-gray-600 mt-0.5">Emoji pendamping di sebelah namamu pada halaman profil.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 border-2 border-black p-4 bg-gray-50 shadow-[2px_2px_0px_0px_#000]">
                            <span class="text-2xl">📱</span>
                            <div>
                                <p class="font-black text-sm uppercase">Unduhan Eksklusif</p>
                                <p class="text-xs text-gray-600 mt-0.5">File atau materi yang disediakan Key, bisa diunduh
                                    setelah ditukar.</p>
                            </div>
                        </div>
                    </div>
                </section>
                <section id="orisinalitas" class="bg-white border-4 border-black p-6 sm:p-10 shadow-[8px_8px_0px_0px_#000]">
                    <div class="flex items-center gap-4 mb-6 border-b-4 border-black pb-4">
                        <div
                            class="w-12 h-12 bg-red-500 border-2 border-black flex items-center justify-center text-2xl shadow-[4px_4px_0px_0px_#000] text-white">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight">5. Orisinalitas &
                                Anti-Plagiarisme</h2>
                            <p class="text-xs font-bold text-gray-500 uppercase">Membangun ekosistem yang beretika, orisinal,
                                dan membanggakan</p>
                        </div>
                    </div>
                    <div class="p-5 bg-red-50 border-2 border-black border-l-8 border-l-red-500 mb-8">
                        <p class="font-black text-red-700 uppercase text-sm mb-2"><i class="fa-solid fa-ban mr-1"></i> ZERO
                            TOLERANCE POLICY</p>
                        <p class="text-sm text-gray-800 leading-relaxed">
                            Key Studio menerapkan <strong>kebijakan toleransi nol (Zero Tolerance)</strong> terhadap plagiarisme
                            dan penipuan. Akun yang melanggar akan dikenakan sanksi penghapusan konten serta pemblokiran
                            permanen.
                        </p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <h3 class="font-black text-base uppercase mb-3 text-red-700 border-b-2 border-red-300 pb-2">
                                Larangan Utama</h3>
                            <ul class="space-y-2 text-sm font-medium text-gray-700">
                                <li class="flex items-start gap-2"><i
                                        class="fa-solid fa-xmark text-red-500 mt-1 shrink-0"></i>Mengklaim karya orang lain
                                    tanpa atribusi atau izin resmi</li>
                                <li class="flex items-start gap-2"><i
                                        class="fa-solid fa-xmark text-red-500 mt-1 shrink-0"></i>Menawarkan jasa memakai karya
                                    orang lain sebagai contoh</li>
                                <li class="flex items-start gap-2"><i
                                        class="fa-solid fa-xmark text-red-500 mt-1 shrink-0"></i>Jual beli source code atau
                                    aset bajakan</li>
                                <li class="flex items-start gap-2"><i
                                        class="fa-solid fa-xmark text-red-500 mt-1 shrink-0"></i>Mengunggah script berbahaya,
                                    virus, trojan, atau link phishing</li>
                                <li class="flex items-start gap-2"><i
                                        class="fa-solid fa-xmark text-red-500 mt-1 shrink-0"></i>Menyebarkan ujaran kebencian,
                                    pelecehan, SARA, atau pornografi</li>
                            </ul>
                        </div>
                        <div>
                            <h3
                                class="font-black text-base uppercase mb-3 text-emerald-700 border-b-2 border-emerald-300 pb-2">
                                Hak & Kepemilikan Hak Cipta</h3>
                            <ul class="space-y-2 text-sm font-medium text-gray-700">
                                <li class="flex items-start gap-2"><i
                                        class="fa-solid fa-check text-emerald-600 mt-1 shrink-0"></i><strong>Hak Cipta 100%
                                        Milik Anda:</strong> Anda tetap memegang hak cipta penuh atas portofolio dan kode yang
                                    Anda publikasikan.</li>
                                <li class="flex items-start gap-2"><i
                                        class="fa-solid fa-check text-emerald-600 mt-1 shrink-0"></i><strong>Lisensi
                                        Tampilan:</strong> Key Studio hanya meminjam hak untuk menampilkan dan mempromosikan
                                    karya Anda di platform showcase.</li>
                                <li class="flex items-start gap-2"><i
                                        class="fa-solid fa-check text-emerald-600 mt-1 shrink-0"></i><strong>Kontrol
                                        Penuh:</strong> Karya bebas disunting selama belum diverifikasi, dan bisa kamu hapus
                                    kapan saja. Setelah tayang, karya dikunci; minta Key mencabut verifikasinya bila perlu
                                    diubah. Menghapus akun ikut menghapus semua karya.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="p-4 bg-yellow-50 border-2 border-black">
                        <p class="font-black text-sm uppercase mb-1"><i class="fa-solid fa-robot mr-1 text-yellow-700"></i>
                            Pengecekan Karya</p>
                        <p class="text-sm text-gray-700">
                            Setiap karya dan jasa baru dicek oleh Key sebelum tampil. Postingan yang melanggar aturan ditolak
                            disertai alasannya.
                        </p>
                    </div>
                </section>
                <section id="keamanan" class="bg-white border-4 border-black p-6 sm:p-10 shadow-[8px_8px_0px_0px_#000]">
                    <div class="flex items-center gap-4 mb-6 border-b-4 border-black pb-4">
                        <div
                            class="w-12 h-12 bg-blue-400 border-2 border-black flex items-center justify-center text-2xl shadow-[4px_4px_0px_0px_#000]">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight">6. Bantuan, Laporan & Kontak
                                Dukungan</h2>
                            <p class="text-xs font-bold text-gray-500 uppercase">Kami siap membantu setiap kebutuhan dan
                                kendala Anda</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="p-5 bg-gray-50 border-2 border-black">
                            <i class="fa-solid fa-flag text-rose-500 text-2xl mb-2"></i>
                            <h4 class="font-black text-sm uppercase mb-1">Laporkan Pelanggaran</h4>
                            <p class="text-xs text-gray-600 mb-3">Jika menemukan konten atau jasa yang melanggar aturan, masuk
                                lalu tekan tombol Laporkan pada karya atau jasa itu, atau hubungi Key.</p>
                            <a href="mailto:key@studio.test"
                                class="font-black text-xs underline uppercase text-rose-600">Email: key@studio.test</a>
                        </div>
                        <div class="p-5 bg-gray-50 border-2 border-black">
                            <i class="fa-solid fa-file-contract text-blue-600 text-2xl mb-2"></i>
                            <h4 class="font-black text-sm uppercase mb-1">Ketentuan Layanan</h4>
                            <p class="text-xs text-gray-600 mb-3">Pelajari syarat dan ketentuan hukum lengkap mengenai
                                penggunaan akun, transaksi P2P, dan batasan tanggung jawab.</p>
                            <a href="/terms-of-service" class="font-black text-xs underline uppercase text-blue-600">Baca
                                Syarat & Ketentuan &rarr;</a>
                        </div>
                        <div class="p-5 bg-gray-50 border-2 border-black">
                            <i class="fa-solid fa-lock text-emerald-600 text-2xl mb-2"></i>
                            <h4 class="font-black text-sm uppercase mb-1">Kebijakan Privasi Data</h4>
                            <p class="text-xs text-gray-600 mb-3">Pelajari bagaimana data Anda diamankan dengan enkripsi bcrypt
                                dan mematuhi standar UU Perlindungan Data Pribadi (UU PDP).</p>
                            <a href="/privacy-policy" class="font-black text-xs underline uppercase text-emerald-600">Baca
                                Kebijakan Privasi &rarr;</a>
                        </div>
                    </div>
                </section>
                <div
                    class="bg-black text-white border-4 border-black p-8 sm:p-12 text-center shadow-[10px_10px_0px_0px_#facc15]">
                    <h3 class="text-3xl sm:text-4xl font-black uppercase mb-4 text-yellow-400">
                        Siap Mempublikasikan Inovasi Terbaikmu?
                    </h3>
                    <p class="text-gray-300 font-medium max-w-xl mx-auto mb-8 text-base sm:text-lg">
                        Bergabunglah bersama kreator lintas bidang. Unggah karya, kumpulkan XP, buka etalase wirausaha, dan raih
                        pengakuan portofolio nyata dari industri.
                    </p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="/kreator/projects/create"
                            class="px-8 py-4 bg-yellow-400 text-black font-black uppercase text-sm border-2 border-white shadow-[4px_4px_0px_0px_#fff] hover:bg-white transition-all">
                            <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Unggah Karya Baru
                        </a>
                        <a href="/kreator/services/create"
                            class="px-8 py-4 bg-emerald-400 text-black font-black uppercase text-sm border-2 border-white shadow-[4px_4px_0px_0px_#fff] hover:bg-white transition-all">
                            <i class="fa-solid fa-store mr-2"></i> Buka Etalase Jasa
                        </a>
                        <a href="/explore"
                            class="px-8 py-4 bg-neutral-800 text-white font-black uppercase text-sm border-2 border-neutral-600 hover:bg-neutral-700 transition-all">
                            <i class="fa-solid fa-compass mr-2"></i> Jelajahi Karya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endverbatim
@endsection
