@extends('layouts.app', ['title' => 'Syarat &amp; Ketentuan Layanan (Terms of Service) – Key Studio - Creative Universe'])
@section('content')
    @verbatim

        <section class="bg-black text-white border-b-8 border-yellow-400 relative overflow-hidden py-16 md:py-24">
            <div
                class="absolute inset-0 bg-[radial-gradient(#facc15_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none">
            </div>
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div
                    class="inline-flex items-center gap-2 bg-yellow-400 text-black px-4 py-1.5 font-black uppercase text-xs md:text-sm border-2 border-white mb-6 shadow-[4px_4px_0px_0px_#fff] transform -rotate-1">
                    <i class="fa-solid fa-file-contract"></i> DOKUMEN LEGAL RESMI
                </div>
                <h1 class="text-4xl sm:text-6xl font-black uppercase tracking-tight leading-[1.05] mb-6">
                    SYARAT & KETENTUAN<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 via-yellow-200 to-white">
                        PENGGUNAAN LAYANAN.
                    </span>
                </h1>
                <p class="text-lg md:text-xl font-medium text-gray-300 max-w-3xl leading-relaxed">
                    Ketentuan hukum yang mengatur hak, kewajiban, dan tanggung jawab pengguna dalam mengakses ekosistem Key
                    Studio: showcase karya teknologi, etalase wirausaha mandiri, direktori kreator, dan rewards hub.
                </p>
                <div class="mt-4 flex items-center gap-4 text-xs font-mono text-gray-400">
                    <span><i class="fa-solid fa-calendar-check mr-1 text-yellow-400"></i> Berlaku Efektif: 1 Agustus 2026</span>
                    <span>•</span>
                    <span><i class="fa-solid fa-clock-rotate-left mr-1 text-yellow-400"></i> Terakhir Diperbarui: 20 Desember
                        2026</span>
                </div>
                <div class="mt-8 pt-6 border-t border-white/20 flex flex-wrap items-center gap-3">
                    <a href="/guidelines"
                        class="px-4 py-2 bg-white/10 hover:bg-white hover:text-black text-white font-black text-xs uppercase border border-white/30 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-book-open"></i> 1. Panduan Komunitas
                    </a>
                    <a href="/terms-of-service"
                        class="px-4 py-2 bg-yellow-400 text-black font-black text-xs uppercase border-2 border-white shadow-[3px_3px_0px_0px_#fff] flex items-center gap-2">
                        <i class="fa-solid fa-file-contract"></i> 2. Ketentuan Layanan
                    </a>
                    <a href="/privacy-policy"
                        class="px-4 py-2 bg-white/10 hover:bg-white hover:text-black text-white font-black text-xs uppercase border border-white/30 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved"></i> 3. Kebijakan Privasi Data
                    </a>
                </div>
            </div>
        </section>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border-4 border-black p-5 shadow-[4px_4px_0px_0px_#000]">
                    <div class="w-10 h-10 bg-yellow-400 border-2 border-black flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-copyright"></i>
                    </div>
                    <h3 class="font-black text-sm uppercase mb-1">Hak Cipta 100% Milikmu</h3>
                    <p class="text-xs text-gray-600 font-medium">Anda tetap memegang kepemilikan penuh atas kode, aset, dan
                        karya inovasi yang Anda publikasikan.</p>
                </div>
                <div class="bg-white border-4 border-black p-5 shadow-[4px_4px_0px_0px_#000]">
                    <div class="w-10 h-10 bg-emerald-400 border-2 border-black flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <h3 class="font-black text-sm uppercase mb-1">Jasa Bebas Komisi</h3>
                    <p class="text-xs text-gray-600 font-medium">Transaksi etalase wirausaha dilakukan langsung (P2P) ke kontak
                        WhatsApp tanpa potongan biaya platform.</p>
                </div>
                <div class="bg-white border-4 border-black p-5 shadow-[4px_4px_0px_0px_#000]">
                    <div class="w-10 h-10 bg-red-400 border-2 border-black flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h3 class="font-black text-sm uppercase mb-1">Zero Tolerance Plagiarisme</h3>
                    <p class="text-xs text-gray-600 font-medium">Plagiarisme, penipuan, dan manipulasi akan diblokir permanen
                        oleh Key.</p>
                </div>
                <div class="bg-white border-4 border-black p-5 shadow-[4px_4px_0px_0px_#000]">
                    <div class="w-10 h-10 bg-cyan-400 border-2 border-black flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                    <h3 class="font-black text-sm uppercase mb-1">Semua Bidang Kreatif</h3>
                    <p class="text-xs text-gray-600 font-medium">Terbuka inklusif untuk seluruh kreator, pengembang, desainer,
                        dan talenta kreatif digital umum.</p>
                </div>
            </div>
        </div>
        <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
            <div class="bg-white border-4 border-black p-6 sm:p-12 shadow-[8px_8px_0px_0px_#000] space-y-10">
                <div class="p-4 bg-amber-50 border-2 border-black border-l-8 border-l-amber-400">
                    <p class="font-bold text-sm text-gray-800 leading-relaxed">
                        <strong>Pemberitahuan Penting:</strong> Dengan mendaftar, mengakses, atau menggunakan layanan Key
                        Studio, Anda menyatakan telah membaca, memahami, dan menyetujui seluruh ketentuan dalam dokumen Syarat &
                        Ketentuan ini. Jika Anda tidak menyetujui salah satu butir ketentuan, mohon untuk tidak melanjutkan
                        penggunaan platform.
                    </p>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">01</span>
                        Definisi & Ruang Lingkup Layanan
                    </h2>
                    <div class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <p>
                            <strong>Platform Key Studio</strong> adalah ekosistem digital terbuka yang didedikasikan untuk
                            menampilkan karya inovasi, portofolio teknologi, etalase wirausaha profesional mandiri kreator,
                            sistem reputasi gamifikasi (XP &amp; KeyCoins), serta jaringan kolaborasi talenta lintas disiplin
                            ilmu.
                        </p>
                        <ul class="list-disc pl-6 space-y-1.5 font-medium">
                            <li><strong>Pengguna / Kreator:</strong> Setiap individu terdaftar yang mengunggah karya, menawarkan
                                jasa mandiri, memberikan ulasan, atau berinteraksi di dalam platform.</li>
                            <li><strong>Pengunjung / Klien:</strong> Pihak publik atau industri yang menelusuri karya portofolio
                                atau menghubungi kreator untuk kebutuhan proyek profesional.</li>
                            <li><strong>Konten:</strong> Seluruh materi berupa teks deskripsi, gambar thumbnail, galeri, video
                                demonstrasi, tautan repositori, serta paket tawaran jasa yang diunggah pengguna.</li>
                        </ul>
                    </div>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">02</span>
                        Ketentuan Pendaftaran & Keamanan Akun
                    </h2>
                    <div class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <ul class="list-disc pl-6 space-y-2 font-medium">
                            <li>Pengguna wajib memberikan identitas asli yang valid: nama lengkap, alamat Gmail aktif, dan jenis
                                kelamin.</li>
                            <li>Satu orang pengguna hanya diperbolehkan mengoperasikan <strong>satu akun aktif</strong>.
                                Pembuatan akun ganda untuk manipulasi reputasi (XP abuse) dilarang keras.</li>
                            <li>Pengguna bertanggung jawab penuh atas kerahasiaan kredensial kata sandi akun masing-masing.</li>
                            <li>Key Studio berhak membatasi, membekukan, atau menghapus akun yang terbukti melanggar hukum,
                                melakukan pelecehan, atau menyebarkan informasi palsu.</li>
                        </ul>
                    </div>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">03</span>
                        Hak Kekayaan Intelektual (Hak Cipta)
                    </h2>
                    <div class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <p>
                            <strong>1. Kepemilikan Kreator:</strong> Seluruh Hak Cipta, Source Code, Desain Grafis, dan Kekayaan
                            Intelektual atas karya yang Anda unggah <strong>100% tetap menjadi milik Anda</strong> atau tim
                            kolaborator Anda. Key Studio tidak mengklaim kepemilikan atas ide atau aset Anda.
                        </p>
                        <p>
                            <strong>2. Lisensi Tampilan Platform:</strong> Dengan mengunggah karya di Key Studio, Anda
                            memberikan lisensi non-eksklusif, bebas royalti, dan berlaku di seluruh dunia kepada Key Studio
                            semata-mata untuk tujuan menampilkan, mengindeks, membagikan pratinjau, dan mempromosikan karya Anda
                            di dalam direktori platform.
                        </p>
                        <p>
                            <strong>3. Jaminan Orisinalitas:</strong> Anda menjamin bahwa karya yang diunggah tidak melanggar
                            hak cipta, paten, merek dagang, atau rahasia dagang pihak ketiga manapun.
                        </p>
                    </div>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">04</span>
                        Kebijakan Etalase Jasa Wirausaha & Transaksi P2P
                    </h2>
                    <div class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <p>
                            Fitur etalase wirausaha disediakan untuk memfasilitasi kemandirian ekonomi kreator yang menawarkan
                            layanan profesional kepada UMKM, korporasi, dan masyarakat umum.
                        </p>
                        <div class="p-4 bg-gray-50 border-2 border-black space-y-2">
                            <p class="font-bold text-xs uppercase text-gray-900"><i
                                    class="fa-solid fa-circle-check text-emerald-600 mr-1"></i> Layanan yang Diizinkan:</p>
                            <p class="text-xs text-gray-700">Pembuatan website, desain grafis UI/UX, video editing, custom
                                software bisnis, sistem informasi kasir/POS, aset 3D, copywriting promosi, dan produk kreatif
                                mandiri.</p>
                        </div>
                        <div class="p-4 bg-red-50 border-2 border-black space-y-2">
                            <p class="font-bold text-xs uppercase text-red-700"><i class="fa-solid fa-ban mr-1"></i> Layanan
                                DILARANG KERAS (Zero Tolerance):</p>
                            <p class="text-xs text-gray-700">Karya jiplakan, penjualan kode atau aset bajakan, penipuan,
                                peretasan, pemalsuan dokumen atau sertifikat, dan segala bentuk kecurangan.</p>
                        </div>
                        <p>
                            <strong>Sifat Transaksi Peer-to-Peer (P2P):</strong> Setiap negosiasi, kontrak kerja, dan pembayaran
                            terjadi secara langsung antara klien dan kreator via WhatsApp. Key Studio <strong>tidak memotong
                                komisi</strong> dan <strong>bukan merupakan perantara keuangan</strong>. Tanggung jawab
                            pemenuhan deliverable berada sepenuhnya pada pihak yang bertransaksi.
                        </p>
                    </div>
                </div>
                <div
                    class="bg-gray-50 border-l-4 border-black p-5 relative overflow-hidden group hover:bg-black transition-colors duration-300">
                    <div
                        class="absolute -right-4 -bottom-4 text-gray-200 group-hover:text-gray-800 transition-colors opacity-50 z-0">
                        <i class="fa-solid fa-gamepad text-8xl"></i>
                    </div>

                    <div class="space-y-3 text-sm text-gray-700 group-hover:text-gray-300 leading-relaxed relative z-10">
                        <ul class="list-disc pl-6 space-y-1.5 font-medium">
                            <li>Experience Points (XP) dan KeyCoins adalah sistem reputasi dan apresiasi virtual di dalam
                                platform Key Studio.</li>
                            <li>KeyCoins <strong>tidak memiliki nilai moneter uang fiat</strong> dan tidak dapat dicairkan
                                menjadi uang tunai.</li>


                            <li>Manipulasi sistem koin, eksploitasi celah (bug) untuk memanipulasi papan peringkat
                                (leaderboard), atau penggunaan bot sangat dilarang dan akan mengakibatkan reset skor hingga
                                penonaktifan akun secara permanen.</li>
                        </ul>
                    </div>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">06</span>
                        Batasan Tanggung Jawab & Disclaimer
                    </h2>
                    <div class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <ul class="list-disc pl-6 space-y-2 font-medium">
                            <li>Layanan disediakan atas dasar <em>"AS IS"</em> (sebagaimana adanya) dan <em>"AS AVAILABLE"</em>
                                tanpa jaminan kelangsungan tanpa gangguan 100%.</li>
                            <li>Key Studio tidak bertanggung jawab atas kerugian finansial, kegagalan proyek, atau perselisihan
                                yang terjadi dari kesepakatan transaksi P2P mandiri antar pengguna.</li>
                            <li>Key Studio berhak memperbarui, memelihara, atau mengubah arsitektur sistem demi meningkatkan
                                performa dan keamanan platform.</li>
                        </ul>
                    </div>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">07</span>
                        Hukum yang Berlaku & Penyelesaian Sengketa
                    </h2>
                    <div class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <p>
                            Syarat dan Ketentuan ini diatur dan ditafsirkan berdasarkan <strong>Hukum Negara Kesatuan Republik
                                Indonesia</strong>. Setiap perselisihan yang timbul akan diupayakan untuk diselesaikan melalui
                            jalur musyawarah untuk mufakat terlebih dahulu sebelum menempuh jalur yurisdiksi hukum yang
                            berwenang.
                        </p>
                    </div>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">08</span>
                        Hubungi Tim Legal Key Studio
                    </h2>
                    <div class="space-y-2 text-sm text-gray-700">
                        <p>Apabila Anda memiliki pertanyaan atau permohonan klarifikasi seputar Ketentuan Layanan ini, silakan
                            hubungi kami:</p>
                        <div class="p-4 bg-gray-50 border-2 border-black font-mono text-xs space-y-1">
                            <p><strong>Email Tim Legal:</strong> <a href="mailto:key@studio.test"
                                    class="text-blue-600 underline">key@studio.test</a></p>
                            <p><strong>Pengelola:</strong> Key Studio</p>
                            <p><strong>Website Resmi:</strong> </p>
                        </div>
                    </div>
                </div>
                <div
                    class="pt-8 border-t-2 border-black flex flex-wrap justify-between items-center gap-4 text-xs font-mono font-bold uppercase">
                    <a href="/guidelines" class="text-yellow-600 hover:text-black transition-colors flex items-center gap-1">
                        &larr; Panduan Komunitas
                    </a>
                    <a href="/privacy-policy" class="text-blue-600 hover:text-black transition-colors flex items-center gap-1">
                        Kebijakan Privasi Data &rarr;
                    </a>
                </div>
            </div>
        </main>
    @endverbatim
@endsection
