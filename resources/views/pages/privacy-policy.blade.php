@extends('layouts.app', ['title' => 'Kebijakan Privasi &amp; Perlindungan Data – Key Studio - Creative Universe'])
@section('content')
    @verbatim

        <section class="bg-black text-white border-b-8 border-yellow-400 relative overflow-hidden py-16 md:py-24">
            <div
                class="absolute inset-0 bg-[radial-gradient(#facc15_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none">
            </div>
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div
                    class="inline-flex items-center gap-2 bg-emerald-400 text-black px-4 py-1.5 font-black uppercase text-xs md:text-sm border-2 border-white mb-6 shadow-[4px_4px_0px_0px_#fff] transform -rotate-1">
                    <i class="fa-solid fa-user-shield"></i> PRIVASI & PERLINDUNGAN DATA (UU PDP NO. 27/2022)
                </div>
                <h1 class="text-4xl sm:text-6xl font-black uppercase tracking-tight leading-[1.05] mb-6">
                    KEBIJAKAN PRIVASI &<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-200 to-white">
                        PERLINDUNGAN DATA PRIBADI.
                    </span>
                </h1>
                <p class="text-lg md:text-xl font-medium text-gray-300 max-w-3xl leading-relaxed">
                    Komitmen kami dalam menjaga kerahasiaan, integritas, dan keamanan informasi pribadi Anda. Pelajari bagaimana
                    kami mengumpulkan, mengenkripsi, dan melindungi data kreator di platform Key Studio.
                </p>
                <div class="mt-4 flex items-center gap-4 text-xs font-mono text-gray-400">
                    <span><i class="fa-solid fa-calendar-check mr-1 text-emerald-400"></i> Berlaku Efektif: 1 Agustus 2026</span>
                    <span>•</span>
                    <span><i class="fa-solid fa-clock-rotate-left mr-1 text-emerald-400"></i> Terakhir Diperbarui: 20 Desember
                        2026</span>
                </div>
                <div class="mt-8 pt-6 border-t border-white/20 flex flex-wrap items-center gap-3">
                    <a href="/guidelines"
                        class="px-4 py-2 bg-white/10 hover:bg-white hover:text-black text-white font-black text-xs uppercase border border-white/30 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-book-open"></i> 1. Panduan Komunitas
                    </a>
                    <a href="/terms-of-service"
                        class="px-4 py-2 bg-white/10 hover:bg-white hover:text-black text-white font-black text-xs uppercase border border-white/30 transition-all flex items-center gap-2">
                        <i class="fa-solid fa-file-contract"></i> 2. Ketentuan Layanan
                    </a>
                    <a href="/privacy-policy"
                        class="px-4 py-2 bg-emerald-400 text-black font-black text-xs uppercase border-2 border-white shadow-[3px_3px_0px_0px_#fff] flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved"></i> 3. Kebijakan Privasi Data
                    </a>
                </div>
            </div>
        </section>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border-4 border-black p-5 shadow-[4px_4px_0px_0px_#000]">
                    <div class="w-10 h-10 bg-emerald-400 border-2 border-black flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <h3 class="font-black text-sm uppercase mb-1">Enkripsi Bcrypt Kuat</h3>
                    <p class="text-xs text-gray-600 font-medium">Kata sandi akun dienkripsi satu arah menggunakan Bcrypt hashing
                        tingkat lanjut. Plaintext tidak pernah tersimpan.</p>
                </div>
                <div class="bg-white border-4 border-black p-5 shadow-[4px_4px_0px_0px_#000]">
                    <div class="w-10 h-10 bg-blue-400 border-2 border-black flex items-center justify-center text-lg mb-3">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <h3 class="font-black text-sm uppercase mb-1">Proteksi Nomor Kontak</h3>
                    <p class="text-xs text-gray-600 font-medium">Nomor WhatsApp yang kamu isi tampil untuk umum: di profilmu dan
                        pada tombol hubungi jasa atau lowonganmu.</p>
                </div>
                <div class="bg-white border-4 border-black p-5 shadow-[4px_4px_0px_0px_#000]">
                    <div class="w-10 h-10 bg-yellow-400 border-2 border-black flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                    <h3 class="font-black text-sm uppercase mb-1">Hak Kontrol Data</h3>
                    <p class="text-xs text-gray-600 font-medium">Anda memiliki hak penuh untuk mengakses, memperbarui, atau
                        meminta penghapusan permanen akun Anda kapan saja.</p>
                </div>
                <div class="bg-white border-4 border-black p-5 shadow-[4px_4px_0px_0px_#000]">
                    <div class="w-10 h-10 bg-purple-400 border-2 border-black flex items-center justify-center text-lg mb-3">
                        <i class="fa-solid fa-cookie-bite"></i>
                    </div>
                    <h3 class="font-black text-sm uppercase mb-1">Transparansi Cookie</h3>
                    <p class="text-xs text-gray-600 font-medium">Hanya cookie sesi untuk login dan keamanan. Tidak ada iklan dan
                        tidak ada pelacak analitik.</p>
                </div>
            </div>
        </div>
        <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
            <div class="bg-white border-4 border-black p-6 sm:p-12 shadow-[8px_8px_0px_0px_#000] space-y-10">
                <div class="p-4 bg-emerald-50 border-2 border-black border-l-8 border-l-emerald-500">
                    <p class="font-bold text-sm text-gray-800 leading-relaxed">
                        <strong>Komitmen Perlindungan Privasi:</strong> Key Studio berkomitmen mematuhi ketentuan
                        <strong>Undang-Undang Republik Indonesia Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU
                            PDP)</strong> serta prinsip tata kelola privasi global (GDPR). Kami tidak akan pernah menjual atau
                        menyewakan data pribadi Anda kepada pihak ketiga manapun untuk tujuan komersial mereka.
                    </p>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">01</span>
                        Data Pribadi yang Kami Kumpulkan
                    </h2>
                    <div class="space-y-4 text-sm text-gray-700 leading-relaxed">
                        <div>
                            <h4 class="font-black text-xs uppercase text-gray-900 mb-1">A. Data yang Anda Berikan Secara
                                Sukarela:</h4>
                            <ul class="list-disc pl-6 space-y-1 font-medium">
                                <li><strong>Informasi Pendaftaran:</strong> Nama lengkap, alamat Gmail aktif, dan jenis kelamin.
                                </li>
                                <li><strong>Kontak Jasa:</strong> Jika Anda login lalu menekan tombol WA, kreator jasa tersebut
                                    dapat melihat nama Anda.</li>
                                <li><strong>Akses Pemilik Hub:</strong> Pemilik hub dapat melihat email akun untuk keperluan
                                    moderasi.</li>
                                <li><strong>Profil Publik:</strong> Foto avatar profil, biografi singkat, tautan portofolio
                                    (GitHub, Figma, LinkedIn, Website Pribadi), dan nomor kontak WhatsApp (opsional untuk
                                    etalase jasa).</li>
                                <li><strong>CV:</strong> PDF yang Anda unggah bisa diunduh siapa pun yang membuka profil Anda.
                                    Hapus kapan saja dari halaman Profil Saya.</li>
                                <li><strong>Jumlah Profil Dilihat:</strong> Dihitung per hari untuk grafik di dashboard pemilik
                                    profil, tanpa menyimpan siapa pengunjungnya.</li>
                                <li><strong>Materi Konten:</strong> Judul proyek, deskripsi teknis karya, tangkapan layar
                                    (galeri gambar), video demonstrasi YouTube, tautan repositori, serta deskripsi tawaran jasa
                                    mandiri.</li>
                                <li><strong>Data Aktivitas Gamifikasi (Opsional):</strong> XP tampil untuk umum di profil dan
                                    Papan Peringkat (Leaderboard); jumlah KeyCoins tampil di profil.</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-black text-xs uppercase text-gray-900 mb-1">B. Data yang Dikumpulkan Secara
                                Otomatis:</h4>
                            <ul class="list-disc pl-6 space-y-1 font-medium">
                                <li><strong>Log Teknis Keamanan:</strong> Alamat IP teranonimasi, jenis peramban (browser),
                                    sistem operasi, tanggal dan stempel waktu akses.</li>
                                <li><strong>Aktivitas Platform:</strong> Jumlah tampilan karya, pemberian apresiasi (like),
                                    komentar moderasi, akumulasi poin XP dan riwayat penukaran KeyCoins.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">02</span>
                        Tujuan Pemrosesan Data Pribadi
                    </h2>
                    <div class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <p>Kami memproses data Anda untuk tujuan yang sah dan transparan:</p>
                        <ul class="list-disc pl-6 space-y-1.5 font-medium">
                            <li><strong>Menyediakan Layanan Portofolio:</strong> Menampilkan karya, resume digital, dan etalase
                                wirausaha Anda ke publik dan industri.</li>
                            <li><strong>Otentikasi & Keamanan:</strong> Memverifikasi sesi login, mencegah akses ilegal, dan
                                melindungi akun Anda dari pencurian identitas.</li>
                            <li><strong>Sistem Moderasi:</strong> Memastikan seluruh konten mematuhi etika orisinalitas dan
                                standar komunitas.</li>
                            <li><strong>Analisis Kinerja Sistem:</strong> Mengoptimalkan kecepatan muat halaman, efisiensi
                                caching, dan keandalan server.</li>
                            <li><strong>Komunikasi Penting:</strong> Mengirimkan kode OTP untuk pendaftaran, reset kata sandi,
                                dan ganti email.</li>
                        </ul>
                    </div>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">03</span>
                        Keamanan & Perlindungan Data Teknis
                    </h2>
                    <div class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <ul class="list-disc pl-6 space-y-2 font-medium">
                            <li><strong>Enkripsi Password:</strong> Password pengguna dienkripsi dengan algoritma hashing
                                standar industri (Bcrypt). Kami dan staf teknis tidak memiliki kemampuan membaca kata sandi asli
                                Anda.</li>
                            <li><strong>Protokol HTTPS / TLS:</strong> Seluruh pertukaran data antara browser Anda dan server
                                Key Studio diamankan melalui enkripsi Transport Layer Security (HTTPS).</li>
                            <li><strong>Penyimpanan Berkas Aman:</strong> Berkas gambar dan thumbnail disimpan dalam media
                                storage terproteksi dengan validasi MIME type yang ketat guna mencegah injeksi file berbahaya.
                            </li>
                        </ul>
                    </div>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">04</span>
                        Kebijakan Cookie & Layanan Pihak Ketiga
                    </h2>
                    <div class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <p>Platform kami menggunakan cookie esensial dan layanan pihak ketiga berikut:</p>
                        <ul class="list-disc pl-6 space-y-2 font-medium">
                            <li><strong>Cookie Sesi (Wajib):</strong> Digunakan untuk menjaga otentikasi login dan keamanan CSRF
                                (Cross-Site Request Forgery).</li>
                            <li><strong>Layanan Luar:</strong> Font, ikon, gaya, dan skrip halaman dimuat dari Fontshare, cdnjs,
                                jsDelivr, dan Tailwind; video dari YouTube. Avatar bawaan dibuat oleh ui-avatars.com dari nama
                                akun.</li>
                        </ul>
                    </div>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">05</span>
                        Hak Pemilik Data (Hak Pengguna)
                    </h2>
                    <div class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <p>Sesuai dengan regulasi UU PDP, Anda memiliki hak-hak berikut:</p>
                        <ul class="list-disc pl-6 space-y-1.5 font-medium">
                            <li><strong>Hak Akses & Koreksi:</strong> Anda dapat melihat dan memperbarui informasi profil,
                                karya, atau jasa Anda kapan saja melalui dashboard.</li>
                            <li><strong>Hak Penghapusan (Right to be Forgotten):</strong> Anda berhak meminta penghapusan akun
                                dan seluruh data terkait secara permanen.</li>
                            <li><strong>Hak Pembatasan Pemrosesan:</strong> Anda berhak menolak penggunaan data Anda untuk
                                keperluan selain operasional esensial platform.</li>
                        </ul>
                    </div>
                </div>
                <div>
                    <h2
                        class="text-xl sm:text-2xl font-black uppercase tracking-tight text-black border-b-2 border-black pb-2 mb-4 flex items-center gap-3">
                        <span class="w-8 h-8 bg-black text-white text-sm flex items-center justify-center font-mono">06</span>
                        Kontak Petugas Perlindungan Data (DPO)
                    </h2>
                    <div class="space-y-2 text-sm text-gray-700">
                        <p>Untuk menggunakan hak privasi Anda atau mengajukan pertanyaan terkait data pribadi:</p>
                        <div class="p-4 bg-gray-50 border-2 border-black font-mono text-xs space-y-1">
                            <p><strong>Email Data Protection:</strong> <a href="mailto:key@studio.test"
                                    class="text-emerald-700 underline font-bold">key@studio.test</a></p>
                            <p><strong>Subjek Email:</strong> [Permohonan Privasi Data] - Nama Akun</p>
                            <p><strong>Waktu Respon:</strong> Maksimal 3 x 24 jam kerja</p>
                        </div>
                    </div>
                </div>
                <div
                    class="pt-8 border-t-2 border-black flex flex-wrap justify-between items-center gap-4 text-xs font-mono font-bold uppercase">
                    <a href="/terms-of-service"
                        class="text-blue-600 hover:text-black transition-colors flex items-center gap-1">
                        &larr; Syarat & Ketentuan Layanan
                    </a>
                    <a href="/guidelines" class="text-yellow-600 hover:text-black transition-colors flex items-center gap-1">
                        Panduan Komunitas & Standar Inovasi &rarr;
                    </a>
                </div>
            </div>
        </main>
    @endverbatim
@endsection
