@extends('layouts.app', ['title' => $service->title . ' — Bursa Wirausaha Key Studio'])
@section('content')
    <div x-data="{
        activeTab: 'img_0',
        activeImgSrc: '{{ $service->thumbUrl() }}',
        copied: false,
        copyLink() {
            if (!navigator.clipboard) { prompt('Salin tautan ini:', window.location.href); return; }
            navigator.clipboard.writeText(window.location.href);
            this.copied = true;
            setTimeout(() => this.copied = false, 2500);
        }
    }" class="min-h-screen bg-[#FFFDF0] text-black font-sans pb-24">
        <div class="border-b-2 sm:border-b-4 border-black bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <nav class="flex items-center gap-2 text-xs sm:text-sm font-black uppercase tracking-wide">
                        <a href="/" class="text-gray-500 hover:text-black transition">Home</a>
                        <span class="text-gray-400">/</span>
                        <a href="/services" class="text-gray-500 hover:text-black transition">Bursa Jasa</a>
                        <span class="text-gray-400">/</span>
                        <span class="text-black truncate max-w-[150px] sm:max-w-xs">{{ $service->title }}</span>
                    </nav>
                    <div class="flex items-center gap-2">
                        <button @click="copyLink()"
                            class="px-3 py-1.5 bg-yellow-300 border-2 border-black font-black text-xs uppercase shadow-[2px_2px_0px_0px_#000] hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition flex items-center gap-1.5">
                            <i class="fa-solid" :class="copied ? 'fa-check text-green-700' : 'fa-share-nodes'"></i>
                            <span x-text="copied ? 'Disalin!' : 'Bagikan'"></span>
                        </button>
                        <a href="/services"
                            class="px-3 py-1.5 bg-black text-white font-black text-xs uppercase border-2 border-black hover:bg-yellow-400 hover:text-black transition">
                            <i class="fa-solid fa-arrow-left"></i> Semua Jasa
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                <div class="lg:col-span-7 xl:col-span-8 space-y-6 sm:space-y-8">
                    <div
                        class="bg-white border-2 sm:border-4 border-black shadow-[6px_6px_0px_0px_#000] sm:shadow-[8px_8px_0px_0px_#000] p-4 sm:p-6">
                        <div
                            class="relative w-full aspect-video bg-black border-2 sm:border-4 border-black overflow-hidden flex items-center justify-center">
                            <div x-show="activeTab.startsWith('img_')"
                                class="w-full h-full flex items-center justify-center bg-gray-950">
                                <img :src="activeImgSrc" alt="{{ $service->title }}"
                                    class="max-w-full max-h-full object-contain mx-auto transition-all duration-300">
                            </div>
                            <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-2 pointer-events-none z-10">
                                <span
                                    class="px-2.5 py-1 bg-yellow-300 text-black font-black text-xs uppercase border-2 border-black shadow-[2px_2px_0px_0px_#000]">
                                    {{ $service->categoryLabel() }}
                                </span>
                            </div>
                        </div>
                        @if (count($service->gallery()) > 1)
                            <div class="flex gap-2 overflow-x-auto mt-3">
                                @foreach ($service->gallery() as $i => $img)
                                    <button type="button"
                                        @click="activeTab = 'img_{{ $i }}'; activeImgSrc = '{{ $img }}'"
                                        class="shrink-0 w-20 h-14 border-2 border-black overflow-hidden"
                                        aria-label="Foto {{ $i + 1 }}"><img src="{{ $img }}" alt=""
                                            class="w-full h-full object-cover"></button>
                                @endforeach
                            </div>
                        @endif
                        @if ($service->youtubeId())
                            <div class="mt-3 aspect-video border-2 border-black"><iframe
                                    src="https://www.youtube-nocookie.com/embed/{{ $service->youtubeId() }}"
                                    title="Video {{ $service->title }}" class="w-full h-full" allowfullscreen></iframe>
                            </div>
                        @endif
                    </div>
                    <div
                        class="bg-white border-2 sm:border-4 border-black shadow-[6px_6px_0px_0px_#000] sm:shadow-[8px_8px_0px_0px_#000] p-5 sm:p-8 space-y-6">
                        <div class="border-b-2 sm:border-b-4 border-black pb-3 sm:pb-4 flex items-center justify-between">
                            <h2 class="text-lg sm:text-2xl font-black uppercase tracking-tight flex items-center gap-2">
                                <i class="fa-solid fa-file-lines text-yellow-500"></i> Deskripsi & Detail Layanan
                            </h2>
                        </div>
                        <div
                            class="prose max-w-none text-gray-800 font-medium text-sm sm:text-base leading-relaxed space-y-4">
                            <div class="whitespace-pre-line">{{ $service->description }}</div>
                        </div>
                        @if ($service->verified && !$service->needs_recheck)
                            <div class="border-2 border-black bg-yellow-100 p-3 sm:p-4 flex items-start gap-3 mt-6">
                                <i class="fa-solid fa-shield-halved text-xl sm:text-2xl text-black shrink-0 mt-0.5"></i>
                                <div class="text-xs font-bold text-gray-900 leading-snug">
                                    <span class="font-black uppercase text-black block mb-0.5">Pakta Integritas Key Studio
                                        Terverifikasi:</span>
                                    Layanan ini sudah dicek Key: legal, etis, dan bukan jiplakan. Ditujukan untuk kebutuhan
                                    profesional UMKM & publik.
                                </div>
                            </div>
                        @endif
                    </div>
                    <div
                        class="bg-white border-2 sm:border-4 border-black shadow-[6px_6px_0px_0px_#000] sm:shadow-[8px_8px_0px_0px_#000] p-5 sm:p-8">
                        <h2
                            class="text-lg sm:text-xl font-black uppercase tracking-tight border-b-2 sm:border-b-4 border-black pb-3 sm:pb-4 mb-5 sm:mb-6 flex items-center gap-2">
                            <i class="fa-solid fa-route text-indigo-600"></i> Alur Kerja Sama & Pemesanan
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
                            <div class="border-2 border-black p-3.5 bg-gray-50 text-center">
                                <div
                                    class="w-7 h-7 bg-black text-yellow-300 font-black rounded-full flex items-center justify-center mx-auto mb-2 border border-black text-xs">
                                    1</div>
                                <h4 class="font-black text-xs uppercase mb-1">Konsultasi WA</h4>
                                <p class="text-[11px] font-medium text-gray-600">Klik tombol Hubungi via WhatsApp untuk
                                    berdiskusi langsung.</p>
                            </div>
                            <div class="border-2 border-black p-3.5 bg-gray-50 text-center">
                                <div
                                    class="w-7 h-7 bg-black text-yellow-300 font-black rounded-full flex items-center justify-center mx-auto mb-2 border border-black text-xs">
                                    2</div>
                                <h4 class="font-black text-xs uppercase mb-1">Brief & Deal</h4>
                                <p class="text-[11px] font-medium text-gray-600">Sampaikan kebutuhan, ruang lingkup kerja,
                                    dan estimasi waktu.</p>
                            </div>
                            <div class="border-2 border-black p-3.5 bg-gray-50 text-center">
                                <div
                                    class="w-7 h-7 bg-black text-yellow-300 font-black rounded-full flex items-center justify-center mx-auto mb-2 border border-black text-xs">
                                    3</div>
                                <h4 class="font-black text-xs uppercase mb-1">Pengerjaan</h4>
                                <p class="text-[11px] font-medium text-gray-600">Kreator mengeksekusi proyek sesuai
                                    kesepakatan.</p>
                            </div>
                            <div class="border-2 border-black p-3.5 bg-gray-50 text-center">
                                <div
                                    class="w-7 h-7 bg-black text-yellow-300 font-black rounded-full flex items-center justify-center mx-auto mb-2 border border-black text-xs">
                                    4</div>
                                <h4 class="font-black text-xs uppercase mb-1">Serah Terima</h4>
                                <p class="text-[11px] font-medium text-gray-600">Hasil kerja diserahkan beserta
                                    garansi/revisi jika ada.</p>
                            </div>
                        </div>
                    </div>
                    <div id="reviews"
                        class="bg-white border-2 sm:border-4 border-black shadow-[6px_6px_0px_0px_#000] sm:shadow-[8px_8px_0px_0px_#000] p-5 sm:p-8 space-y-6">
                        <div
                            class="border-b-2 sm:border-b-4 border-black pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h2 class="text-xl sm:text-2xl font-black uppercase tracking-tight flex items-center gap-2">
                                    <i class="fa-solid fa-star text-amber-500"></i> Rating & Ulasan Klien
                                </h2>
                                <p class="text-xs font-bold text-gray-600 mt-1">Ulasan otentik dari pengguna dan klien yang
                                    telah bekerja sama.</p>
                            </div>
                            <div
                                class="flex items-center gap-3 bg-yellow-100 border-2 border-black px-4 py-2 shadow-[2px_2px_0px_0px_#000] shrink-0">
                                <div class="text-2xl sm:text-3xl font-black text-black leading-none">
                                    {{ $service->reviews_count ? number_format($service->reviews->avg('rating'), 1) : '–' }}
                                </div>
                                <div class="flex flex-col">
                                    <div class="flex text-amber-500 text-xs">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fa-solid fa-star {{ $i <= round($service->reviews->avg('rating') ?? 0) ? '' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <span
                                        class="text-[10px] font-black uppercase text-gray-600">{{ $service->reviews_count }}
                                        Ulasan</span>
                                </div>
                            </div>
                        </div>
                        <div class="border-2 sm:border-4 border-black p-4 sm:p-6 bg-yellow-50">
                            <h3 class="text-sm sm:text-base font-black uppercase mb-3"><i
                                    class="fa-solid fa-comment-dots"></i> Tulis Ulasan / Rating Baru</h3>
                            @auth
                                @if ($service->verified && auth()->id() !== $service->user_id && $service->reviewableBy(auth()->user()))
                                    <form method="POST" action="/services/{{ $service->slug }}/review" class="space-y-3">
                                        @csrf
                                        <select name="rating" class="border-4 border-black p-2 font-black">
                                            @foreach ([5, 4, 3, 2, 1] as $n)
                                                <option value="{{ $n }}">{{ str_repeat('⭐', $n) }}</option>
                                            @endforeach
                                        </select>
                                        <textarea name="body" rows="3" required maxlength="1000"
                                            placeholder="Ceritakan pengalaman Anda bekerja sama dengan kreator ini..."
                                            class="w-full p-3 bg-white border-2 border-black font-bold">{{ old('body') }}</textarea>
                                        @error('body')
                                            <p class="text-red-600 font-bold text-xs">{{ $message }}</p>
                                        @enderror
                                        <button
                                            class="px-5 py-2.5 bg-black text-white font-black text-xs uppercase border-2 border-black"><i
                                                class="fa-solid fa-paper-plane"></i> Kirim Ulasan</button>
                                        <p class="text-[11px] font-bold text-gray-500">Kirim lagi untuk mengganti ulasanmu yang
                                            lama.</p>
                                    </form>
                                @elseif (auth()->id() !== $service->user_id)
                                    <p class="font-bold text-gray-500">Ulasan bisa ditulis setelah order ditandai selesai, atau
                                        {{ \App\Models\Service::REVIEW_AFTER_DAYS }} hari setelah kamu menghubungi lewat tombol
                                        WA.</p>
                                @else
                                    <p class="font-bold text-gray-500">Ulasan hanya dari klienmu.</p>
                                @endif
                            @else
                                <p class="font-bold"><a href="/kreator/login" class="underline">Login</a> untuk memberi
                                    ulasan.</p>
                            @endauth
                        </div>
                        <div class="space-y-4 pt-2">
                            @php $done = $service->contacts()->wherePivotNotNull('completed_at')->pluck('users.id')->all(); @endphp
                            @forelse ($service->reviews as $review)
                                <div class="border-2 border-black p-4 bg-white">
                                    <div class="flex justify-between text-xs font-black uppercase">
                                        <span>{{ $review->user->name }}@if (in_array($review->user_id, $done))
                                                <span class="ml-1 border border-black bg-lime-300 px-1 text-[9px]">Order
                                                    selesai</span>
                                            @endif
                                        </span><span>{{ str_repeat('⭐', $review->rating) }}</span></div>
                                    <p class="text-sm font-medium mt-2">{{ $review->body }}</p>
                                </div>
                                @empty
                                    <div class="border-2 border-dashed border-gray-400 p-8 text-center bg-gray-50">
                                        <i class="fa-regular fa-comment-dots text-3xl text-gray-400 mb-2"></i>
                                        <h4 class="font-black text-sm uppercase text-gray-700">Belum Ada Ulasan</h4>
                                        <p class="text-xs font-medium text-gray-500 max-w-sm mx-auto mt-1">
                                            Jadilah yang pertama memberikan ulasan dan rating untuk layanan kreator ini!
                                        </p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-5 xl:col-span-4 space-y-6 lg:sticky lg:top-24">
                        <div
                            class="bg-white border-2 sm:border-4 border-black shadow-[6px_6px_0px_0px_#000] sm:shadow-[8px_8px_0px_0px_#000] p-5 sm:p-6 space-y-5">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-xs font-black uppercase text-gray-500 tracking-wider">Layanan
                                        Kreator</span>
                                    <div class="flex items-center gap-2.5 text-xs font-bold text-gray-500">
                                        <span><i class="fa-regular fa-eye"></i> {{ $service->views }}</span>
                                        <span><i class="fa-brands fa-whatsapp text-emerald-600"></i>
                                            {{ $service->contacts_count }}x</span>
                                    </div>
                                </div>
                                <h1
                                    class="text-xl sm:text-2xl md:text-3xl font-black uppercase tracking-tight text-gray-950 leading-tight">
                                    {{ $service->title }}
                                </h1>
                                <div class="mt-2 flex items-center gap-2">
                                    <div class="flex text-amber-500 text-xs">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fa-solid fa-star {{ $i <= round($service->reviews->avg('rating') ?? 0) ? '' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="text-xs font-black text-black font-mono">
                                        {{ $service->reviews_count ? number_format($service->reviews->avg('rating'), 1) : '–' }}
                                    </span>
                                    <a href="#reviews" class="text-xs font-bold text-gray-500 underline hover:text-black">
                                        ({{ $service->reviews_count }} ulasan)
                                    </a>
                                </div>
                            </div>
                            <div
                                class="bg-yellow-300 border-2 sm:border-4 border-black p-3.5 sm:p-4 shadow-[3px_3px_0px_0px_#000] sm:shadow-[4px_4px_0px_0px_#000]">
                                <span class="text-[10px] font-black uppercase tracking-wider text-black block mb-0.5">Biaya /
                                    Tarif Layanan:</span>
                                <div class="text-2xl sm:text-3xl font-black text-black tracking-tight">
                                    {{ $service->priceLabel() }}
                                </div>
                            </div>
                            <div>
                                @if ($service->verified)
                                    <a href="/services/{{ $service->slug }}/wa" target="_blank" rel="noopener noreferrer"
                                        class="w-full block text-center py-3.5 sm:py-4 px-4 sm:px-6 bg-emerald-500 text-black font-black uppercase text-sm sm:text-base border-2 sm:border-4 border-black shadow-[4px_4px_0px_0px_#000] sm:shadow-[6px_6px_0px_0px_#000] hover:bg-emerald-400 hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all duration-200">
                                        <i class="fa-brands fa-whatsapp text-lg sm:text-xl mr-1.5 sm:mr-2"></i> KONSULTASI &
                                        ORDER WA
                                    </a>
                                    <p class="text-[11px] text-center text-gray-500 font-bold mt-2">
                                        ⚡ Transaksi P2P langsung tanpa perantara ke kreator.
                                    </p>
                                @else
                                    <p
                                        class="border-2 border-black bg-yellow-100 p-3 text-xs font-black uppercase text-center">
                                        Belum tayang:
                                        {{ $service->review_note ? 'ditolak, ' . $service->review_note : 'menunggu verifikasi Key' }}
                                    </p>
                                @endif
                                @if ($service->verified && auth()->id() !== $service->user_id)
                                    <p class="text-[11px] text-center font-bold mt-1">
                                        @auth Kreator akan melihat namamu setelah kamu klik.
                                        @else
                                            <a href="/kreator/login" class="underline">Login dulu</a> sebelum klik, supaya ordermu
                                        tercatat dan kamu bisa memberi ulasan. @endauth
                                    </p>
                                @endif
                                @if (auth()->id() !== $service->user_id && $service->verified)
                                    @include('partials.report', [
                                        'action' => '/services/' . $service->slug . '/report',
                                    ])
                                @endif
                            </div>
                        </div>
                        <div
                            class="bg-white border-2 sm:border-4 border-black shadow-[6px_6px_0px_0px_#000] sm:shadow-[8px_8px_0px_0px_#000] p-5 sm:p-6 space-y-4">
                            <div class="border-b-2 border-black pb-3 flex items-center justify-between">
                                <h3 class="font-black text-sm uppercase text-gray-900">Tentang Kreator</h3>
                                <span class="text-xs font-black bg-black text-yellow-300 px-2 py-0.5 border border-black">
                                    Level {{ $service->user->level() }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div class="relative shrink-0">
                                    <img src="{{ $service->user->avatarUrl() }}"
                                        class="w-14 h-14 sm:w-16 sm:h-16 object-cover bg-gray-100 border-2 border-black"
                                        alt="{{ $service->user->name }}">
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-black text-sm sm:text-base text-gray-950 uppercase truncate">
                                        {{ $service->user->name }}
                                    </h4>
                                    <p class="text-xs font-bold text-gray-600 truncate">
                                        {{ $service->user->headline ?: 'Kreator' }}
                                    </p>
                                    <p class="text-[11px] font-black text-indigo-700 mt-0.5">
                                        {{ $service->user->xp() }} XP • {{ $service->user->projects()->published()->count() }}
                                        Portofolio
                                    </p>
                                </div>
                            </div>
                            <a href="/u/{{ $service->user_id }}"
                                class="block text-center w-full py-2.5 bg-gray-100 text-black font-black uppercase text-xs border-2 border-black hover:bg-black hover:text-white transition">
                                <i class="fa-solid fa-user"></i> Lihat Profil Lengkap
                            </a>
                        </div>
                    </div>
                </div>
                @if ($similar->isNotEmpty())
                    <div class="mt-12 sm:mt-16 pt-8 sm:pt-10 border-t-2 sm:border-t-4 border-black">
                        <div class="flex items-center justify-between mb-6 sm:mb-8">
                            <div>
                                <span class="text-xs font-black uppercase text-gray-500">Rekomendasi Lainnya</span>
                                <h3 class="text-xl sm:text-2xl md:text-3xl font-black uppercase tracking-tight">
                                    JASA & PRODUK SERUPA
                                </h3>
                            </div>
                            <a href="/services?category={{ $service->category }}"
                                class="font-black text-xs uppercase underline hover:text-yellow-600">
                                Lihat Semua <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                            @foreach ($similar as $o)
                                <div
                                    class="bg-white border-2 sm:border-4 border-black shadow-[4px_4px_0px_0px_#000] sm:shadow-[6px_6px_0px_0px_#000] flex flex-col justify-between hover:translate-x-0.5 hover:translate-y-0.5 hover:shadow-none transition-all">
                                    <div>
                                        <div
                                            class="relative aspect-video bg-black border-b-2 sm:border-b-4 border-black overflow-hidden">
                                            <img src="{{ $o->thumbUrl() }}" class="w-full h-full object-cover">
                                            <span
                                                class="absolute top-2 left-2 px-2 py-0.5 bg-yellow-300 text-black font-black text-[10px] uppercase border border-black">
                                                {{ $o->categoryLabel() }}
                                            </span>
                                        </div>
                                        <div class="p-3.5 sm:p-4">
                                            <h4 class="font-black text-xs sm:text-sm uppercase line-clamp-2 mb-1.5">
                                                <a href="/services/{{ $o->slug }}" class="hover:underline">
                                                    {{ $o->title }}
                                                </a>
                                            </h4>
                                            <p class="text-xs font-black text-emerald-700 mb-1.5">{{ $o->priceLabel() }}</p>
                                            <p class="text-[11px] text-gray-600 font-bold truncate">Oleh {{ $o->user->name }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="p-3.5 sm:p-4 pt-0">
                                        <a href="/services/{{ $o->slug }}"
                                            class="block text-center w-full py-2 bg-black text-white font-black text-xs uppercase hover:bg-yellow-400 hover:text-black transition">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endsection
