@extends('layouts.app', ['title' => $user->name . ' - Key Studio'])
@section('content')
    <script src="/js/foto.js">
    </script>
    @if ($private && $errors->any())
        <div class="bg-red-500 text-white border-b-4 border-black px-4 py-3 font-black text-sm text-center">
            {{ $errors->first() }}</div>
    @endif
    <style>
        @media print {
            html.cetak-cv body *:not(:has(#cv)):not(#cv):not(#cv *) {
                display: none !important;
            }

            html.cetak-cv body *:has(#cv) {
                display: block !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: none !important;
                border: 0 !important;
                box-shadow: none !important;
                background: none !important;
            }

            html.cetak-cv #cv {
                box-shadow: none !important;
            }
        }
    </style>
    <div @hashchange.window="if (['#gallery', '#services'].includes(location.hash)) tab = location.hash.slice(1)"
        x-data="{
            tab: ['#gallery', '#services'].includes(location.hash) ? location.hash.slice(1) : 'portfolio',
            showFollowModal: false,
            followModalTitle: '',
            followModalList: [],
            followSearchQuery: '',
            showShareModal: false,
            copiedToast: false,
            showProfilePic: false,
            get filteredFollowList() {
                if (!this.followSearchQuery.trim()) return this.followModalList;
                const q = this.followSearchQuery.toLowerCase();
                return this.followModalList.filter(p =>
                    (p.name && p.name.toLowerCase().includes(q)) ||
                    (p.username && p.username.toLowerCase().includes(q))
                );
            },
            openFollowers() {
                this.followModalTitle = '👥 DAFTAR PENGIKUT (FOLLOWERS)';
                this.followModalList = {{ \Illuminate\Support\Js::from($followers) }};
                this.followSearchQuery = '';
                this.showFollowModal = true;
            },
            openFollowing() {
                this.followModalTitle = '➕ MENGIKUTI (FOLLOWING)';
                this.followModalList = {{ \Illuminate\Support\Js::from($following) }};
                this.followSearchQuery = '';
                this.showFollowModal = true;
            },
            openShare() {
                this.showShareModal = true;
            },
            copyProfileUrl() {
                const url = window.location.href;
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(url).then(() => {
                        this.copiedToast = true;
                        setTimeout(() => this.copiedToast = false, 2500);
                    });
                } else {
                    prompt('Salin URL Profil ini:', url);
                }
            },
            nativeShare() {
                const url = window.location.href;
                if (navigator.share) {
                    navigator.share({
                        title: 'Profil Portofolio: {{ substr(json_encode($user->name, 15), 1, -1) }} | Key Studio',
                        text: 'Lihat portofolio karya teknis, wirausaha, dan curriculum vitae {{ substr(json_encode($user->name, 15), 1, -1) }} di Key Studio!',
                        url: url
                    }).catch(() => {});
                } else {
                    this.copyProfileUrl();
                }
            }
        }" class="min-h-screen bg-slate-100 font-sans text-black pb-28">
        <style>
            @keyframes nameGradAnim {

                0%,
                100% {
                    background-position: 0% 50%;
                }

                50% {
                    background-position: 100% 50%;
                }
            }

            @keyframes spinSlow {
                to {
                    transform: rotate(360deg);
                }
            }

            .frame-spin-slow {
                animation: spinSlow 8s linear infinite;
            }

            @keyframes galaxyGlow {

                0%,
                100% {
                    box-shadow: 0 0 15px #a855f7, 0 0 30px #3b82f6;
                }

                50% {
                    box-shadow: 0 0 25px #ec4899, 0 0 50px #06b6d4;
                }
            }

            @keyframes flameGlow {

                0%,
                100% {
                    box-shadow: 0 0 15px #f97316, 0 0 30px #ef4444;
                }

                50% {
                    box-shadow: 0 0 30px #fbbf24, 0 0 60px #f97316;
                }
            }

            .no-scroll::-webkit-scrollbar {
                width: 4px;
                height: 4px;
            }

            .no-scroll::-webkit-scrollbar-track {
                background: #f1f1f1;
            }

            .no-scroll::-webkit-scrollbar-thumb {
                background: #000;
                border-radius: 2px;
            }
        </style>
        <div class="relative w-full bg-slate-900 h-64 md:h-84 overflow-hidden border-b-4 border-black">
            <div
                class="absolute inset-0 pointer-events-none opacity-25
bg-[linear-gradient(rgba(255,255,255,.15)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,.15)_1px,transparent_1px)]
bg-[size:32px_32px]">
            </div>
            @if ($user->cover)
                <img src="/uploads/{{ $user->cover }}" class="absolute inset-0 w-full h-full object-cover" alt="Cover Header">
            @else
                <div
                    class="absolute -top-10 -left-10 w-44 h-44 bg-yellow-400 border-4 border-black rotate-12 opacity-80 pointer-events-none">
                </div>
                <div
                    class="absolute top-8 right-16 w-24 h-24 bg-lime-400 border-4 border-black frame-spin-slow hidden md:block pointer-events-none">
                </div>
                <div
                    class="absolute bottom-8 right-48 w-28 h-28 bg-pink-500 border-4 border-black rounded-full animate-bounce hidden md:block pointer-events-none">
                </div>
                <div
                    class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-indigo-600 rounded-full blur-3xl opacity-30 pointer-events-none">
                </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/10 pointer-events-none">
            </div>
            <div class="absolute top-4 right-4 z-10 flex items-center gap-2">
                @if ($private)
                    @include('partials.image-button', [
                        'field' => 'cover',
                        'label' => 'Ganti sampul',
                        'side' => 2000,
                        'place' => '',
                    ])
                @endif
            </div>
            <div class="absolute bottom-4 left-4 z-10 hidden md:flex items-center gap-2">
                <div
                    class="bg-black/80 backdrop-blur text-white font-mono text-xs px-3.5 py-1.5 border-2 border-white/30 flex items-center gap-2 shadow-[2px_2px_0px_0px_#000]">
                    <i class="fa-solid fa-globe text-lime-400"></i>
                    <span class="truncate opacity-90 max-w-sm">{{ url('/u/' . $user->id) }}</span>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 -mt-24 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-4 space-y-5">
                    <div class="bg-white border-4 border-black shadow-[10px_10px_0px_0px_#000] p-6 relative">
                        <div class="relative mb-6 max-w-[260px] mx-auto" style="aspect-ratio:1; isolation:isolate;">
                            <div class="w-full h-full rounded-full border-4 border-black overflow-hidden relative bg-gray-100 shadow-[4px_4px_0px_0px_#000]
"
                                style="{{ ($frame = $user->equipped('frame')) ? 'border-color:' . $frame->value . ';border-width:8px' : '' }}">
                                <button @click="showProfilePic = true"
                                    class="w-full h-full p-0 bg-transparent border-0 outline-none cursor-pointer">
                                    <img src="{{ $user->avatarUrl() }}"
                                        class="w-full h-full object-cover transition-all duration-500"
                                        alt="{{ $user->name }}">
                                </button>
                            </div>
                            @if ($private)
                                @include('partials.image-button', [
                                    'field' => 'avatar',
                                    'label' => 'Ganti foto',
                                    'side' => 800,
                                    'place' => 'absolute -bottom-2 -left-2 z-40',
                                ])
                            @endif
                            <div
                                class="absolute -bottom-2 -right-2 z-40 flex flex-col items-end gap-1.5 pointer-events-none">
                                <div
                                    class="text-white text-[11px] font-black px-3 py-0.5 rounded-full border-2 border-black shadow-[3px_3px_0px_0px_#000] uppercase
bg-emerald-500">
                                    {{ $user->roleLabel() }}
                                </div>
                            </div>
                        </div>
                        <div class="text-center md:text-left">
                            <h1 class="text-2xl md:text-3xl font-black uppercase leading-tight mb-1 break-words
text-black"
                                style="{{ ($colour = $user->equipped('name')) ? 'color:' . $colour->value : '' }}">
                                {{ $user->name }} @if ($pet = $user->equipped('pet'))
                                    {{ $pet->value }}
                                @endif
                            </h1>
                            @if ($gelar = $user->equipped('title'))
                                <p class="text-xs font-black uppercase text-amber-600">{{ $gelar->value }}</p>
                            @endif
                            <p class="font-mono text-sm font-bold text-gray-600 mb-3">
                                <span>@</span>{{ $user->username ?: \Illuminate\Support\Str::slug($user->name, '') }}
                            </p>
                        </div>
                        <div class="flex flex-wrap gap-1.5 mb-5 justify-center md:justify-start">
                            <span
                                class="bg-black text-yellow-300 px-2.5 py-1 text-xs font-black uppercase border-2 border-black flex items-center gap-1 shadow-[2px_2px_0px_0px_#000]">
                                🛡️ Lv.{{ $user->level() }} {{ $user->levelTitle() }}
                            </span>
                            @if ($user->headline)
                                <span
                                    class="bg-gray-100 text-gray-800 px-2.5 py-1 text-xs font-bold uppercase border-2 border-black shadow-[2px_2px_0px_0px_#000]">{{ $user->headline }}</span>
                            @endif
                        </div>
                        <div class="space-y-2.5 mb-5">
                            @if ($private)
                                <a href="/kreator/profile"
                                    class="flex items-center justify-center gap-2 w-full py-3 bg-blue-600 text-white font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000]"><i
                                        class="fa-solid fa-pen"></i> Edit Profil</a>
                            @else
                                <livewire:follow-button :user-id="$user->id" />
                            @endif
                            <button @click="openShare()"
                                class="flex items-center justify-center gap-2 w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all cursor-pointer">
                                <i class="fa-solid fa-share-nodes text-lg"></i> BAGIKAN PROFIL & SOSMED
                            </button>
                            @if ($user->resume)
                                <a href="/uploads/{{ $user->resume }}" download="CV {{ $user->name }}.pdf"
                                    class="flex items-center justify-center gap-2 w-full py-3 bg-yellow-400 hover:bg-yellow-500 text-black font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all cursor-pointer"><i
                                        class="fa-solid fa-file-pdf text-lg"></i> UNDUH CV / RESUME (PDF)</a>
                            @else
                                <a href="#"
                                    @click.prevent="tab='resume'; document.documentElement.classList.add('cetak-cv'); addEventListener('afterprint', () => document.documentElement.classList.remove('cetak-cv'), { once: true }); setTimeout(() => window.print(), 300)"
                                    class="flex items-center justify-center gap-2 w-full py-3 bg-yellow-400 hover:bg-yellow-500 text-black font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all cursor-pointer">
                                    <i class="fa-solid fa-file-pdf text-lg"></i> UNDUH CV / RESUME (PDF)
                                </a>
                            @endif
                            @if (!$private)
                                @include('partials.report', ['action' => '/u/' . $user->id . '/report'])
                            @endif
                        </div>
                        <div class="border-t-4 border-black pt-4">
                            <p
                                class="font-black text-xs uppercase mb-3 text-gray-500 tracking-widest flex items-center justify-between">
                                <span>Media Sosial</span>
                                <span class="text-[10px] font-mono text-gray-400">{{ count($user->socials ?? []) }}
                                    Link</span>
                            </p>
                            <div class="grid grid-cols-4 sm:grid-cols-5 gap-2">
                                @foreach ($user->socials ?? [] as $s)
                                    <a href="{{ $s['url'] }}" target="_blank" rel="noopener"
                                        class="aspect-square flex items-center justify-center bg-black text-white border-2 border-black hover:bg-lime-400 hover:text-black transition shadow-[3px_3px_0px_0px_#000]"
                                        title="{{ $s['title'] }}"><i class="{{ $s['icon'] }}"></i></a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-300 border-4 border-black p-5 shadow-[8px_8px_0px_0px_#000]">
                        <h3
                            class="font-black uppercase text-base border-b-4 border-black pb-2 mb-3 flex items-center justify-between">
                            <span class="flex items-center gap-2"><i class="fa-solid fa-id-card text-lg"></i> SPEK
                                KREATOR</span>
                            @if ($user->email_verified_at)
                                <span
                                    class="bg-black text-yellow-300 text-[10px] font-mono px-2 py-0.5">TERVERIFIKASI</span>
                            @endif
                        </h3>
                        <ul class="space-y-2.5 font-mono text-sm font-bold">
                            <li class="flex justify-between border-b-2 border-black border-dashed pb-1.5">
                                <span class="text-gray-800">Tingkat Level</span>
                                <span
                                    class="bg-black text-yellow-300 px-2 py-0.5 text-xs font-black">Lv.{{ $user->level() }}
                                    — {{ $user->levelTitle() }}</span>
                            </li>
                            <li class="flex justify-between border-b-2 border-black border-dashed pb-1.5">
                                <span class="text-gray-800">Total XP</span>
                                <span class="bg-black text-white px-2 py-0.5 text-xs font-black">{{ $user->xp() }}
                                    XP</span>
                            </li>
                            @if ($private)
                                <li>
                                    <form method="POST" action="/kreator/daily-xp">@csrf<button
                                            @disabled($user->daily_claimed_on >= today()->toDateString())
                                            class="w-full px-3 py-2 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-lime-400 disabled:bg-gray-200 disabled:text-gray-500">{{ $user->daily_claimed_on >= today()->toDateString() ? 'XP HARI INI SUDAH DIKLAIM' : 'KLAIM XP HARIAN +10' }}</button>
                                    </form>
                                </li>
                            @endif
                            <li class="flex justify-between border-b-2 border-black border-dashed pb-1.5">
                                <span class="text-gray-800">KeyCoins</span>
                                <span
                                    class="bg-emerald-700 text-white px-2 py-0.5 text-xs font-black">{{ number_format($user->coins()) }}
                                    Pts</span>
                            </li>
                            <li class="flex justify-between border-b-2 border-black border-dashed pb-1.5">
                                <span class="text-gray-800">Bergabung</span>
                                <span class="text-black">{{ $user->created_at?->translatedFormat('d M Y') }}</span>
                            </li>
                            <li class="flex justify-between items-center">
                                <span class="text-gray-800">Status Akun</span>
                                <span
                                    class="bg-lime-500 text-black px-2.5 py-0.5 text-xs font-black border border-black shadow-[2px_2px_0px_0px_#000]">●
                                    {{ $user->open_to_collab ? 'AKTIF & SIAP KOLABORASI' : 'AKTIF' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="lg:col-span-8 space-y-5">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div @click="tab='portfolio'"
                            class="bg-white border-4 border-black p-4 text-center shadow-[6px_6px_0px_0px_#FF90E8] hover:-translate-y-1 transition cursor-pointer group">
                            <span
                                class="block text-4xl font-black group-hover:scale-105 transition">{{ $projects->count() }}</span>
                            <span
                                class="text-[10px] font-black uppercase bg-black text-white px-2 py-0.5 mt-1 inline-block">KARYA
                                TEKNIS</span>
                        </div>
                        <div @click="tab='services'"
                            class="bg-white border-4 border-black p-4 text-center shadow-[6px_6px_0px_0px_#FFD600] hover:-translate-y-1 transition cursor-pointer group">
                            <span
                                class="block text-4xl font-black group-hover:scale-105 transition">{{ $services->count() }}</span>
                            <span
                                class="text-[10px] font-black uppercase bg-amber-400 text-black px-2 py-0.5 mt-1 inline-block border border-black">WIRAUSAHA
                                & JASA</span>
                        </div>
                        <button @click="openFollowers()"
                            class="bg-white border-4 border-black p-4 text-center shadow-[6px_6px_0px_0px_#ADFF02] hover:-translate-y-1 transition cursor-pointer hover:bg-lime-50 group">
                            <span
                                class="block text-4xl font-black group-hover:scale-110 transition">{{ $followerCount }}</span>
                            <span
                                class="text-[10px] font-black uppercase bg-black text-white px-2 py-0.5 mt-1 inline-flex items-center gap-1">
                                <i class="fa-solid fa-users text-[9px]"></i> PENGIKUT
                            </span>
                        </button>
                        <button @click="openFollowing()"
                            class="bg-white border-4 border-black p-4 text-center shadow-[6px_6px_0px_0px_#2E9AFF] hover:-translate-y-1 transition cursor-pointer hover:bg-blue-50 group">
                            <span
                                class="block text-4xl font-black group-hover:scale-110 transition">{{ $followingCount }}</span>
                            <span
                                class="text-[10px] font-black uppercase bg-black text-white px-2 py-0.5 mt-1 inline-flex items-center gap-1">
                                <i class="fa-solid fa-user-check text-[9px]"></i> MENGIKUTI
                            </span>
                        </button>
                    </div>
                    <div class="bg-white border-4 border-black p-6 md:p-7 shadow-[8px_8px_0px_0px_#000] relative">
                        <div
                            class="absolute -top-3 -right-3 bg-pink-500 border-3 border-black w-10 h-10 flex items-center justify-center font-black text-xl text-white rotate-12 pointer-events-none shadow-sm">
                            "</div>
                        <h2
                            class="font-black text-lg uppercase mb-3 inline-block bg-lime-300 px-3 py-0.5 border-2 border-black -rotate-1 shadow-[2px_2px_0px_0px_#000]">
                            <i class="fa-solid fa-user-astronaut mr-1"></i> TENTANG SAYA
                        </h2>
                        <div class="mb-5">
                            <p class="font-medium text-base leading-relaxed text-gray-800">
                                {{ $user->bio ?: 'Belum ada deskripsi.' }}
                            </p>
                        </div>
                        @if ($user->experience)
                            <div class="mb-5">
                                <h3 class="font-black text-xs uppercase text-gray-500 mb-2 tracking-wider">PENGALAMAN</h3>
                                <p
                                    class="text-sm font-medium leading-relaxed text-gray-800 whitespace-pre-line break-words">
                                    {{ $user->experience }}</p>
                            </div>
                        @endif
                        <div class="border-t-2 border-dashed border-gray-300 pt-4">
                            <h3 class="font-black text-xs uppercase text-gray-500 mb-3 tracking-wider">Informasi Lengkap
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 font-mono text-sm">
                                <div class="flex justify-between border-b border-gray-100 pb-1">
                                    <span class="text-gray-500 font-bold">Jenis Kelamin</span>
                                    <span class="font-black text-black text-right">{{ $user->gender ?: 'Rahasia' }}</span>
                                </div>
                                <div class="flex justify-between border-b border-gray-100 pb-1">
                                    <span class="text-gray-500 font-bold">Email Utama</span>
                                    <span class="font-black text-black text-right truncate max-w-[140px]"
                                        title="">{{ $private ? $user->email : 'Rahasia' }}</span>
                                </div>
                                <div class="flex justify-between border-b border-gray-100 pb-1">
                                    <span class="text-gray-500 font-bold">Domisili</span>
                                    <span class="font-black text-black text-right truncate max-w-[140px]"
                                        title="">{{ $user->domicile ?: 'Belum diisi' }}</span>
                                </div>
                                <div class="flex justify-between border-b border-gray-100 pb-1">
                                    <span class="text-gray-500 font-bold">Bahasa</span>
                                    <span
                                        class="font-black text-black text-right">{{ $user->languages ?: 'Belum diisi' }}</span>
                                </div>
                                <div class="flex justify-between border-b border-gray-100 pb-1">
                                    <span class="text-gray-500 font-bold">Role</span>
                                    <span
                                        class="font-black text-black text-right uppercase">{{ $user->roleLabel() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white border-4 border-black shadow-[10px_10px_0px_0px_#000] p-6 md:p-7">
                        <div class="flex gap-3 border-b-4 border-black pb-4 overflow-x-auto snap-x snap-mandatory scrollbar-thin scrollbar-thumb-black scrollbar-track-gray-200"
                            style="scrollbar-width: thin; scrollbar-color: black #e5e7eb;">
                            <button @click="tab='portfolio'"
                                :class="tab === 'portfolio' ?
                                    'bg-black text-yellow-300 shadow-[4px_4px_0px_0px_#f59e0b] translate-y-1' :
                                    'bg-white text-black hover:bg-gray-100 shadow-[4px_4px_0px_0px_#000] hover:-translate-y-0.5'"
                                class="snap-start shrink-0 px-6 py-3.5 font-black text-sm uppercase border-4 border-black transition-all focus:outline-none flex items-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-code text-lg"></i>
                                <span>PORTFOLIO TEKNIS</span>
                                <span class="text-xs px-2 py-0.5 rounded-sm font-mono font-black border border-current"
                                    :class="tab === 'portfolio' ? 'bg-yellow-400 text-black' : 'bg-black text-white'">
                                    {{ $projects->count() }}
                                </span>
                            </button>
                            <button @click="tab='services'"
                                :class="tab === 'services' ?
                                    'bg-amber-400 text-black shadow-[4px_4px_0px_0px_#000] translate-y-1' :
                                    'bg-white text-black hover:bg-gray-100 shadow-[4px_4px_0px_0px_#000] hover:-translate-y-0.5'"
                                class="snap-start shrink-0 px-6 py-3.5 font-black text-sm uppercase border-4 border-black transition-all focus:outline-none flex items-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-store text-lg"></i>
                                <span>WIRAUSAHA & JASA</span>
                                <span class="text-xs px-2 py-0.5 rounded-sm font-mono font-black border border-current"
                                    :class="tab === 'services' ? 'bg-black text-yellow-300' : 'bg-black text-white'">
                                    {{ $services->count() }}
                                </span>
                            </button>
                            <button @click="tab='gallery'"
                                :class="tab === 'gallery' ?
                                    'bg-pink-500 text-white shadow-[4px_4px_0px_0px_#000] translate-y-1' :
                                    'bg-white text-black hover:bg-gray-100 shadow-[4px_4px_0px_0px_#000] hover:-translate-y-0.5'"
                                class="snap-start shrink-0 px-6 py-3.5 font-black text-sm uppercase border-4 border-black transition-all focus:outline-none flex items-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-image text-lg"></i>
                                <span>GALERI FOTO</span>
                                <span class="text-xs px-2 py-0.5 rounded-sm font-mono font-black border border-current"
                                    :class="tab === 'gallery' ? 'bg-black text-white' : 'bg-black text-white'">
                                    {{ $photos->count() }}
                                </span>
                            </button>
                            <button @click="tab='rewards'"
                                :class="tab === 'rewards' ?
                                    'bg-emerald-500 text-white shadow-[4px_4px_0px_0px_#000] translate-y-1' :
                                    'bg-white text-black hover:bg-gray-100 shadow-[4px_4px_0px_0px_#000] hover:-translate-y-0.5'"
                                class="snap-start shrink-0 px-6 py-3.5 font-black text-sm uppercase border-4 border-black transition-all focus:outline-none flex items-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-gift text-lg"></i>
                                <span>KOLEKSI REWARD</span>
                                <span class="text-xs px-2 py-0.5 rounded-sm font-mono font-black border border-current"
                                    :class="tab === 'rewards' ? 'bg-black text-white' : 'bg-black text-white'">
                                    {{ $user->rewards->count() }}
                                </span>
                            </button>
                            <button @click="tab='resume'"
                                :class="tab === 'resume' ?
                                    'bg-indigo-600 text-white shadow-[4px_4px_0px_0px_#818cf8] translate-y-1' :
                                    'bg-white text-black hover:bg-gray-100 shadow-[4px_4px_0px_0px_#000] hover:-translate-y-0.5'"
                                class="snap-start shrink-0 px-6 py-3.5 font-black text-sm uppercase border-4 border-black transition-all focus:outline-none flex items-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-file-lines text-lg"></i>
                                <span>CURRICULUM VITAE (CV)</span>
                            </button>
                            <button @click="tab='likes'"
                                :class="tab === 'likes' ? 'bg-rose-500 text-white shadow-[4px_4px_0px_0px_#000] translate-y-1' :
                                    'bg-white text-black hover:bg-gray-100 shadow-[4px_4px_0px_0px_#000] hover:-translate-y-0.5'"
                                class="snap-start shrink-0 px-6 py-3.5 font-black text-sm uppercase border-4 border-black transition-all focus:outline-none flex items-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-heart text-lg"></i>
                                <span>APRESIASI</span>
                                <span class="text-xs px-2 py-0.5 rounded-sm font-mono font-black border border-current"
                                    :class="tab === 'likes' ? 'bg-black text-white' : 'bg-black text-white'">
                                    {{ $likes }}
                                </span>
                            </button>
                        </div>
                        <div class="pt-6 min-h-[350px]">
                            <div x-show="tab==='portfolio'" x-cloak>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @forelse ($projects as $p)
                                        <div
                                            class="group bg-white border-4 border-black shadow-[6px_6px_0px_0px_#000] hover:shadow-[10px_10px_0px_0px_#000] hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
                                            <div class="relative h-48 border-b-4 border-black overflow-hidden bg-gray-200">
                                                <img src="{{ $p->thumbUrl() }}"
                                                    class="w-full h-full object-cover group-hover:scale-105 transition-all duration-500"
                                                    alt="{{ $p->title }}">
                                                @unless ($p->verified)
                                                    <span
                                                        class="absolute top-2.5 right-2.5 z-10 bg-white border-2 border-black px-2.5 py-0.5 text-xs font-black uppercase">{{ $p->status()[0] }}</span>
                                                @endunless
                                                <div
                                                    class="absolute top-2.5 left-2.5 bg-yellow-400 border-2 border-black px-2.5 py-0.5 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#000]">
                                                    {{ $p->category }}
                                                </div>
                                            </div>
                                            <div class="p-5 flex-1 flex flex-col justify-between">
                                                <div>
                                                    <h3 class="text-lg font-black uppercase leading-tight mb-2">
                                                        <a href="/project/{{ $p->slug }}"
                                                            class="hover:text-blue-600 transition-colors">
                                                            {{ $p->title }}
                                                        </a>
                                                    </h3>
                                                    <p class="text-gray-600 text-sm mb-3.5 line-clamp-2 font-medium">
                                                        {{ $p->summary }}
                                                    </p>
                                                    <div class="flex flex-wrap gap-1.5 mb-3.5">
                                                        @foreach ($p->platforms ?? [] as $pf)
                                                            <span
                                                                class="bg-black text-white text-[10px] font-bold px-2 py-0.5 border border-black">{{ $pf }}</span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div
                                                    class="flex items-center justify-between border-t-2 border-black pt-3.5 mt-2">
                                                    <div class="flex gap-3 text-xs font-black text-gray-600 font-mono">
                                                        <span><i
                                                                class="fa-solid fa-heart text-red-500 mr-1"></i>{{ $p->likes_count }}</span>
                                                        <span><i
                                                                class="fa-solid fa-eye text-blue-500 mr-1"></i>{{ $p->views }}</span>
                                                    </div>
                                                    <a href="/project/{{ $p->slug }}"
                                                        class="px-4 py-2 bg-black text-white font-black text-xs uppercase border-2 border-black hover:bg-lime-400 hover:text-black transition shadow-[3px_3px_0px_0px_#555] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 flex items-center gap-1">
                                                        LIHAT KARYA →
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <p
                                            class="col-span-full border-4 border-dashed border-gray-300 p-10 text-center font-black uppercase text-gray-500">
                                            Belum ada karya.</p>
                                    @endforelse
                                </div>
                            </div>
                            <div x-show="tab==='services'" x-cloak>
                                @if ($user->open_to_collab)
                                    <div class="mb-6">
                                        <div
                                            class="border-4 border-black p-8 bg-amber-50 shadow-[6px_6px_0px_0px_#000] text-center">
                                            <div
                                                class="w-16 h-16 bg-amber-400 border-3 border-black rounded-full flex items-center justify-center text-3xl mx-auto mb-4 shadow-[4px_4px_0px_0px_#000]">
                                                💼
                                            </div>
                                            <h3 class="text-xl font-black uppercase text-black mb-2">TERBUKA UNTUK PROJECT
                                                INQUIRY & FREELANCE</h3>
                                            <p class="text-gray-700 text-sm max-w-lg mx-auto mb-6">
                                                Kreator ini siap menerima penawaran proyek pembuatan website, aplikasi
                                                mobile, desain UI/UX, atau integrasi sistem IT.
                                            </p>
                                            <div class="flex flex-wrap justify-center gap-3">
                                                @if ($wa = collect($user->socials)->firstWhere('icon', 'fa-brands fa-whatsapp'))
                                                    <a href="{{ $wa['url'] }}" target="_blank" rel="noopener"
                                                        class="px-5 py-3 bg-emerald-400 border-4 border-black font-black text-sm uppercase shadow-[4px_4px_0px_0px_#000]"><i
                                                            class="fa-brands fa-whatsapp"></i> Ajak kolaborasi</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($private)
                                    <a href="/kreator/services/create"
                                        class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-emerald-400 inline-block mb-4">+
                                        TAWARKAN JASA</a>
                                @endif
                                <div class="grid sm:grid-cols-2 gap-4">
                                    @forelse ($services as $sv)
                                        <a href="/services/{{ $sv->slug }}"
                                            class="bg-white border-4 border-black shadow-[6px_6px_0px_0px_#000] block">
                                            <img src="{{ $sv->thumbUrl() }}" alt="{{ $sv->title }}"
                                                class="w-full aspect-video object-cover border-b-4 border-black">
                                            <span class="block p-3"><span
                                                    class="block font-black uppercase text-sm">{{ $sv->title }}</span><span
                                                    class="font-mono font-black text-emerald-600">{{ $sv->priceLabel() }}</span>
                                                @unless ($sv->verified)
                                                    <span class="block text-[10px] font-black uppercase">Belum
                                                        diverifikasi</span>
                                                @endunless
                                            </span>
                                        </a>
                                    @empty
                                        <p
                                            class="col-span-full border-4 border-dashed border-gray-300 p-10 text-center font-black uppercase text-gray-500">
                                            Belum ada jasa.</p>
                                    @endforelse
                                </div>
                            </div>
                            <div x-show="tab==='resume'" x-cloak>
                                <div class="space-y-6">
                                    <div
                                        class="bg-indigo-50 border-4 border-black p-5 shadow-[6px_6px_0px_0px_#000] flex flex-col sm:flex-row items-center justify-between gap-4">
                                        <div>
                                            <h4 class="font-black text-lg uppercase flex items-center gap-2">
                                                <i class="fa-solid fa-file-signature text-indigo-600"></i> DOKUMEN RESUME
                                                KANDIDAT
                                            </h4>
                                            <p class="text-xs font-medium text-gray-700">Profil kurikulum vitae standar
                                                industri yang siap untuk direkrut perusahaan dan klien.</p>
                                        </div>
                                        <div class="flex items-center gap-3 shrink-0">
                                        </div>
                                    </div>
                                    <div id="cv"
                                        class="bg-white border-4 border-black p-6 md:p-8 shadow-[8px_8px_0px_0px_#000] space-y-6">
                                        <div
                                            class="border-b-4 border-black pb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                            <div>
                                                <h2 class="text-3xl font-black uppercase tracking-tight">
                                                    {{ $user->name }}</h2>
                                                <p class="text-base font-black text-indigo-600 uppercase">
                                                    {{ $user->headline ?: 'Kreator' }}</p>
                                            </div>
                                            <div class="flex flex-wrap gap-2 text-xs font-bold">
                                                @if ($private)
                                                    <span class="bg-gray-100 border-2 border-black px-2.5 py-1"><i
                                                            class="fa-solid fa-envelope mr-1 text-gray-600"></i>{{ $user->email }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div>
                                            <h3
                                                class="font-black text-sm uppercase bg-black text-yellow-300 px-3 py-1 inline-block border-2 border-black mb-3">
                                                RINGKASAN EKSEKUTIF / PROFIL
                                            </h3>
                                            <p class="text-sm font-medium leading-relaxed text-gray-800">
                                                {{ $user->bio ?: 'Belum ada deskripsi.' }}
                                            </p>
                                        </div>
                                        @if ($user->experience)
                                            <div class="mb-5">
                                                <h3
                                                    class="font-black text-sm uppercase bg-black text-yellow-300 px-3 py-1 inline-block border-2 border-black mb-3">
                                                    PENGALAMAN</h3>
                                                <p
                                                    class="text-sm font-medium leading-relaxed text-gray-800 whitespace-pre-line break-words">
                                                    {{ $user->experience }}</p>
                                            </div>
                                        @endif
                                        <div>
                                            <h3
                                                class="font-black text-sm uppercase bg-black text-yellow-300 px-3 py-1 inline-block border-2 border-black mb-3">
                                                KOMPETENSI & KEAHLIAN TEKNIS
                                            </h3>
                                            <div class="flex flex-wrap gap-2">
                                                @forelse (array_filter(array_map('trim', explode(',', (string) $user->skills))) as $skill)
                                                    <span
                                                        class="bg-yellow-300 border-2 border-black text-black font-black text-xs px-3 py-1">{{ $skill }}</span>
                                                @empty
                                                    <span class="text-sm font-bold text-gray-500">Belum diisi.</span>
                                                @endforelse
                                            </div>
                                        </div>
                                        <div>
                                            <h3
                                                class="font-black text-sm uppercase bg-black text-yellow-300 px-3 py-1 inline-block border-2 border-black mb-3">
                                                PROYEK & PORTOFOLIO TEKNOLOGI
                                            </h3>
                                            <div class="space-y-3">
                                                @foreach ($projects->where('verified', true) as $p)
                                                    <div
                                                        class="border-2 border-black p-4 bg-gray-50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                                                        <div>
                                                            <h4 class="font-black text-sm uppercase text-black">
                                                                {{ $p->title }}</h4>
                                                            <p class="text-xs text-gray-600 line-clamp-1 mt-0.5">
                                                                {{ $p->summary }}</p>
                                                            <span
                                                                class="text-[10px] font-mono font-bold bg-blue-100 text-blue-800 px-2 py-0.5 border border-blue-300 mt-1 inline-block">
                                                                {{ $p->category }}
                                                            </span>
                                                        </div>
                                                        <a href="/project/{{ $p->slug }}"
                                                            class="shrink-0 px-3 py-1 bg-black text-white text-xs font-bold uppercase border border-black hover:bg-lime-400 hover:text-black transition">
                                                            Detail →
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div>
                                            <h3
                                                class="font-black text-sm uppercase bg-black text-yellow-300 px-3 py-1 inline-block border-2 border-black mb-3">
                                                PENCAPAIAN & SERTIFIKASI KREATOR
                                            </h3>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                <div
                                                    class="border-2 border-black p-3 bg-yellow-50 flex items-center gap-3">
                                                    <i class="fa-solid fa-award text-2xl text-amber-500"></i>
                                                    <div>
                                                        <div class="text-xs font-black uppercase">Level
                                                            {{ $user->level() }} {{ $user->levelTitle() }}</div>
                                                        <div class="text-[10px] text-gray-600 font-mono">
                                                            {{ $user->xp() }} Total XP Diperoleh</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div x-show="tab==='gallery'" x-cloak>
                                @if ($private)
                                    <form method="POST" action="/kreator/photos" enctype="multipart/form-data"
                                        class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000] mb-4 flex flex-wrap gap-3 items-center">
                                        @csrf
                                        <input type="file" name="photo" accept="image/*"
                                            onchange="kecilkanFoto(this, 1600)" required aria-label="Foto"
                                            class="font-bold text-sm"><input name="caption" maxlength="150"
                                            placeholder="Keterangan"
                                            class="flex-1 border-4 border-black p-2 font-bold"><button
                                            class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-lime-400">UNGGAH
                                            FOTO</button>
                                    </form>
                                    @error('photo')
                                        <p class="text-red-600 font-bold text-sm mb-2">{{ $message }}</p>
                                    @enderror
                                @endif
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                    @forelse ($photos as $photo)
                                        <figure class="bg-white border-4 border-black">
                                            <a href="/uploads/{{ $photo->path }}" target="_blank"><img
                                                    src="/uploads/{{ $photo->path }}" alt="{{ $photo->caption }}"
                                                    class="w-full aspect-square object-cover"></a>
                                            <figcaption class="p-2 text-xs font-bold flex justify-between gap-2">
                                                <span>{{ $photo->caption }}</span>
                                                @if ($private || auth()->user()?->can('admin'))
                                                    <form method="POST" action="/kreator/photos/{{ $photo->id }}"
                                                        onsubmit="return confirm('Hapus foto ini?')">@csrf
                                                        @method('DELETE')<button
                                                            class="text-red-600 font-black">Hapus</button></form>
                                                @endif
                                            </figcaption>
                                        </figure>
                                    @empty
                                        <p
                                            class="col-span-full border-4 border-dashed border-gray-300 p-10 text-center font-black uppercase text-gray-500">
                                            Belum ada foto galeri.</p>
                                    @endforelse
                                </div>
                            </div>
                            <div x-show="tab==='rewards'" x-cloak>
                                @if ($private)
                                    <a href="/kreator/rewards"
                                        class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-yellow-400 inline-block mb-4">BUKA
                                        REWARDS HUB</a>
                                @endif
                                <div class="grid sm:grid-cols-2 gap-4">
                                    @forelse ($user->rewards as $reward)
                                        <div
                                            class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000]">
                                            <span
                                                class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-yellow-400">{{ $reward->kindLabel() }}</span>
                                            <p class="font-black uppercase mt-2">{{ $reward->name }}</p>
                                        </div>
                                    @empty
                                        <p
                                            class="col-span-full border-4 border-dashed border-gray-300 p-10 text-center font-black uppercase text-gray-500">
                                            Belum ada reward yang dikoleksi.</p>
                                    @endforelse
                                </div>
                            </div>
                            <div x-show="tab==='likes'" x-cloak>
                                <div class="bg-white border-4 border-black p-8 shadow-[8px_8px_0px_0px_#000] text-center">
                                    <div class="text-7xl font-black text-red-500 mb-2 animate-pulse">{{ $likes }}
                                    </div>
                                    <h3 class="font-black uppercase text-xl mb-2">Total Apresiasi Diterima</h3>
                                    <p class="text-gray-600 text-sm font-medium mb-8 max-w-md mx-auto">
                                        Total tanda suka (likes) yang diberikan oleh komunitas, rekan kreator, dan Key
                                        terhadap seluruh karya dan kontribusi.
                                    </p>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center max-w-2xl mx-auto">
                                        <div class="bg-slate-50 border-4 border-black p-5 shadow-[4px_4px_0px_0px_#000]">
                                            <div class="text-3xl font-black text-blue-600">{{ $views }}</div>
                                            <div class="text-xs font-black uppercase text-gray-700 mt-1">Total Kunjungan
                                                (Views)</div>
                                        </div>
                                        <div class="bg-slate-50 border-4 border-black p-5 shadow-[4px_4px_0px_0px_#000]">
                                            <div class="text-3xl font-black text-red-500">{{ $likes }}</div>
                                            <div class="text-xs font-black uppercase text-gray-700 mt-1">Total Like
                                                Diterima</div>
                                        </div>
                                        <div class="bg-slate-50 border-4 border-black p-5 shadow-[4px_4px_0px_0px_#000]">
                                            <div class="text-3xl font-black text-emerald-600">
                                                {{ $projects->where('verified', true)->count() }}</div>
                                            <div class="text-xs font-black uppercase text-gray-700 mt-1">Karya Terpublikasi
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div x-show="showFollowModal" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="showFollowModal=false"></div>
            <div
                class="relative z-10 w-full max-w-lg bg-white border-4 border-black shadow-[12px_12px_0px_0px_#000] p-6 max-h-[85vh] flex flex-col">
                <div class="flex items-center justify-between mb-4 pb-3 border-b-4 border-black shrink-0">
                    <h3 class="text-lg md:text-xl font-black uppercase bg-yellow-300 px-3 py-1 border-2 border-black -rotate-1 shadow-[2px_2px_0px_0px_#000]"
                        x-text="followModalTitle"></h3>
                    <button @click="showFollowModal=false"
                        class="w-9 h-9 bg-red-500 border-2 border-black text-white flex items-center justify-center font-black hover:bg-black transition cursor-pointer shadow-[2px_2px_0px_0px_#000]">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
                <div class="mb-4 shrink-0">
                    <div class="relative">
                        <i
                            class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></i>
                        <input type="text" x-model="followSearchQuery" placeholder="Cari nama, atau username..."
                            class="w-full pl-10 pr-4 py-2.5 text-sm font-bold border-3 border-black bg-gray-50 focus:bg-white focus:outline-none shadow-[2px_2px_0px_0px_#000]">
                    </div>
                </div>
                <div class="flex-1 overflow-y-auto space-y-2.5 no-scroll pr-1">
                    <template x-if="filteredFollowList && filteredFollowList.length > 0">
                        <template x-for="person in filteredFollowList" :key="person.id">
                            <div
                                class="flex items-center gap-3 p-3 bg-white border-2 border-black shadow-[3px_3px_0px_0px_#000] hover:bg-yellow-50 transition">
                                <a :href="'/u/' + person.id"
                                    class="shrink-0 w-12 h-12 rounded-full border-2 border-black overflow-hidden bg-gray-200 shadow-sm">
                                    <img :src="person.avatar_url ? (person.avatar_url.startsWith('http') ? person.avatar_url :
                                            person.avatar_url) :
                                        'https://ui-avatars.com/api/?name='+encodeURIComponent(person.name)+' & bold =
                                        true & background = 000 & color = fff '"
                                        class="w-full h-full object-cover" :alt="person.name">
                                </a>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-1">
                                        <a :href="'/u/' + person.id"
                                            class="block font-black text-sm uppercase truncate hover:text-blue-600 transition"
                                            x-text="person.name"></a>
                                        <template x-if="person.is_verified">
                                            <i class="fa-solid fa-circle-check text-blue-500 text-xs"></i>
                                        </template>
                                    </div>
                                    <p class="text-xs text-gray-600 font-mono truncate"
                                        x-text="person.headline || 'Kreator'"></p>
                                    <template x-if="person.level">
                                        <span
                                            class="text-[9px] font-black bg-black text-yellow-300 px-1.5 py-0.2 rounded mt-0.5 inline-block"
                                            x-text="'Lv.' + person.level"></span>
                                    </template>
                                </div>
                                <a :href="'/u/' + person.id"
                                    class="shrink-0 px-3.5 py-2 bg-black text-white text-xs font-black uppercase hover:bg-lime-400 hover:text-black border-2 border-black transition shadow-[2px_2px_0px_0px_#555] hover:shadow-none">
                                    PROFIL →
                                </a>
                            </div>
                        </template>
                    </template>
                    <template x-if="!filteredFollowList || filteredFollowList.length === 0">
                        <div class="text-center py-12">
                            <i class="fa-solid fa-users-slash text-5xl text-gray-300 mb-3 block"></i>
                            <p class="font-black uppercase text-gray-500 text-sm">Tidak ditemukan data pengikut</p>
                        </div>
                    </template>
                </div>
            </div>
        </div>
        <div x-show="showShareModal" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100">
            <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="showShareModal=false"></div>
            <div
                class="relative z-10 w-full max-w-md bg-white border-4 border-black shadow-[12px_12px_0px_0px_#000] p-6 flex flex-col">
                <div class="flex items-center justify-between mb-5 pb-3 border-b-4 border-black">
                    <h3
                        class="text-xl font-black uppercase bg-lime-300 px-3 py-1 border-2 border-black -rotate-1 shadow-[2px_2px_0px_0px_#000]">
                        <i class="fa-solid fa-share-nodes mr-1"></i> BAGIKAN PROFIL
                    </h3>
                    <button @click="showShareModal=false"
                        class="w-9 h-9 bg-red-500 border-2 border-black text-white flex items-center justify-center font-black hover:bg-black transition cursor-pointer shadow-[2px_2px_0px_0px_#000]">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>
                <div class="mb-5">
                    <label class="block text-xs font-black uppercase text-gray-600 mb-1.5">Tautan / Link Profil
                        Publik:</label>
                    <div class="flex gap-2">
                        <input type="text" readonly :value="window.location.href"
                            class="flex-1 bg-gray-100 border-3 border-black px-3 py-2 text-xs font-mono font-bold select-all focus:outline-none">
                        <button @click="copyProfileUrl()"
                            class="px-4 py-2 bg-black text-yellow-300 hover:bg-lime-400 hover:text-black font-black text-xs uppercase border-3 border-black transition shadow-[2px_2px_0px_0px_#000] flex items-center gap-1.5 cursor-pointer">
                            <i class="fa-solid fa-copy"></i>
                            <span x-text="copiedToast ? 'TERSALIN!' : 'SALIN'"></span>
                        </button>
                    </div>
                    <template x-if="copiedToast">
                        <p class="text-xs font-black text-emerald-600 mt-1.5 flex items-center gap-1 animate-pulse">
                            <i class="fa-solid fa-circle-check"></i> Link berhasil disalin ke clipboard!
                        </p>
                    </template>
                </div>
                <div class="mb-5">
                    <label class="block text-xs font-black uppercase text-gray-600 mb-2.5">Bagikan Langsung ke Media
                        Sosial:</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 font-black text-xs uppercase">
                        <a :href="'https://api.whatsapp.com/send?text=' + encodeURIComponent(
                            'Lihat profil portofolio {{ substr(json_encode($user->name, 15), 1, -1) }} di Key Studio: ' +
                            window.location.href)"
                            target="_blank" rel="noopener"
                            class="p-2.5 bg-[#25D366] text-white border-3 border-black shadow-[3px_3px_0px_0px_#000] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition flex items-center justify-center gap-2">
                            <i class="fa-brands fa-whatsapp text-lg"></i> WhatsApp
                        </a>
                        <a :href="'https://t.me/share/url?url=' + encodeURIComponent(window.location.href) +
                            '&text=' + encodeURIComponent('Lihat profil portofolio {{ substr(json_encode($user->name, 15), 1, -1) }} di Key Studio ')"
                            target="_blank" rel="noopener"
                            class="p-2.5 bg-[#0088cc] text-white border-3 border-black shadow-[3px_3px_0px_0px_#000] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition flex items-center justify-center gap-2">
                            <i class="fa-brands fa-telegram text-lg"></i> Telegram
                        </a>
                        <a :href="'https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(window.location
                            .href)"
                            target="_blank" rel="noopener"
                            class="p-2.5 bg-[#0077b5] text-white border-3 border-black shadow-[3px_3px_0px_0px_#000] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition flex items-center justify-center gap-2">
                            <i class="fa-brands fa-linkedin-in text-lg"></i> LinkedIn
                        </a>
                        <a :href="'https://twitter.com/intent/tweet?text=' + encodeURIComponent(
                                'Cek profil dan karya {{ substr(json_encode($user->name, 15), 1, -1) }} di @Key Studio'
                                ) +
                            '&url=' + encodeURIComponent(window.location.href)"
target="_blank" rel="noopener"
class="p-2.5 bg-black text-white border-3 border-black shadow-[3px_3px_0px_0px_#000] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition flex items-center justify-center gap-2">
<i class="fa-brands fa-x-twitter text-lg"></i> X / Twitter
</a>
<a :href="'https: //www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(window.location.href)"
                            target="_blank" rel="noopener"
                            class="p-2.5 bg-[#1877F2] text-white border-3 border-black shadow-[3px_3px_0px_0px_#000] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition flex items-center justify-center gap-2 sm:col-span-2">
                            <i class="fa-brands fa-facebook-f text-lg"></i> Facebook
                        </a>
                    </div>
                </div>
                <button @click="nativeShare()"
                    class="w-full py-3 bg-yellow-400 text-black font-black text-xs uppercase border-3 border-black shadow-[3px_3px_0px_0px_#000] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5 transition flex items-center justify-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-mobile-screen text-lg"></i> OPSI BAGIKAN LAINNYA
                </button>
            </div>
        </div>
        <div x-show="showProfilePic" style="display: none;"
            class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/90 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <button @click="showProfilePic = false"
                class="absolute top-4 right-4 bg-red-500 hover:bg-red-600 text-white w-12 h-12 flex items-center justify-center border-4 border-black z-50 transition-transform hover:scale-110 shadow-[4px_4px_0px_0px_#000]">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>
            <div @click.away="showProfilePic = false"
                class="relative max-w-3xl max-h-[90vh] w-full flex justify-center items-center">
                <img src="{{ $user->avatarUrl() }}"
                    class="max-w-full max-h-[85vh] object-contain border-4 border-black shadow-[16px_16px_0px_0px_#facc15]"
                    alt="{{ $user->name }}">
            </div>
        </div>
    </div>
@endsection
