<div class="min-h-screen bg-slate-100/80 pb-24 font-sans text-gray-900" x-data="{
    shareCopied: false,
    activeGalleryIndex: 0,
    fullscreenModal: false,
    galleryImages: {{ \Illuminate\Support\Js::from($p->gallery()) }},
    get currentImage() { return this.galleryImages[this.activeGalleryIndex] },
    step(d) { this.activeGalleryIndex = (this.activeGalleryIndex + d + this.galleryImages.length) % this.galleryImages.length },
    copyShareLink() { if (!navigator.clipboard) return prompt('Salin tautan ini:', window.location.href);
        navigator.clipboard.writeText(window.location.href);
        this.shareCopied = true;
        setTimeout(() => this.shareCopied = false, 2500) }
}">
    <div
        class="bg-black text-white py-2.5 px-4 sm:px-6 lg:px-8 border-b-2 border-yellow-400 text-xs font-bold font-mono">
        <div class="max-w-[1600px] mx-auto flex items-center gap-2 overflow-x-auto hide-scrollbar">
            <a href="/" class="hover:text-yellow-400"><i class="fa-solid fa-house"></i> BERANDA</a><span
                class="text-gray-500">/</span>
            <a href="/explore" class="hover:text-yellow-400"><i class="fa-solid fa-compass"></i> JELAJAHI KARYA</a><span
                class="text-gray-500">/</span>
            <span class="text-yellow-400 truncate uppercase">{{ $p->title }}</span>
        </div>
    </div>
    <div
        class="bg-gradient-to-br from-[#090a0f] via-[#10121a] to-[#181524] text-white border-b-8 border-black pt-10 pb-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden shadow-2xl">
        <div class="absolute inset-0 opacity-20 pointer-events-none"
            style="background-image: linear-gradient(#f59e0b 1px, transparent 1px), linear-gradient(90deg, #f59e0b 1px, transparent 1px); background-size: 36px 36px;">
        </div>
        <div
            class="max-w-[1600px] mx-auto relative z-10 flex flex-col lg:flex-row items-center lg:items-end justify-between gap-8">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 text-center sm:text-left flex-1">
                <div class="relative shrink-0">
                    <div
                        class="w-32 h-32 sm:w-40 sm:h-40 md:w-44 md:h-44 bg-white border-4 border-black rounded-3xl shadow-[8px_8px_0px_0px_#000] overflow-hidden">
                        <img src="{{ $p->logo ? '/uploads/' . $p->logo : $p->thumbUrl() }}" alt="{{ $p->title }}"
                            class="w-full h-full object-cover"></div>
                    <div
                        class="absolute -bottom-2 -right-2 bg-yellow-400 text-black border-3 border-black p-2.5 rounded-2xl shadow-[3px_3px_0px_0px_#000] animate-bounce">
                        <i
                            class="{{ str_contains($p->type, 'Android') ? 'fa-brands fa-android' : (str_contains($p->type, 'Game') ? 'fa-solid fa-gamepad' : (str_contains($p->type, 'Web') ? 'fa-solid fa-globe' : (str_contains($p->type, 'Desktop') ? 'fa-solid fa-desktop' : 'fa-solid fa-cube'))) }} text-2xl"></i>
                    </div>
                </div>
                <div class="space-y-3 flex-1 overflow-hidden">
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                        <span
                            class="bg-yellow-400 text-black px-3 py-1 font-black text-xs uppercase border-2 border-black">{{ $p->type ?: 'Belum dipilih' }}</span>
                        <span
                            class="bg-black/90 text-gray-200 px-3 py-1 font-bold text-xs uppercase border-2 border-white/20">{{ $p->category ?: 'Belum dipilih' }}</span>
                        @if ($p->verified)
                            <span
                                class="bg-emerald-400 text-black px-2.5 py-0.5 font-black text-[11px] uppercase border-2 border-black flex items-center gap-1 shadow-[2px_2px_0px_0px_#000]"><i
                                    class="fa-solid fa-circle-check"></i> VERIFIED WORK</span>
                        @endif
                    </div>
                    <h1
                        class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black font-display text-white uppercase leading-tight tracking-tight drop-shadow-[3px_3px_0px_#000]">
                        {{ $p->title }}</h1>
                    <a href="/u/{{ $p->user_id }}"
                        class="inline-flex items-center gap-2.5 bg-black/70 border-2 border-white/20 hover:border-yellow-400 px-3.5 py-1.5 rounded-full">
                        <img src="{{ $p->user->avatarUrl() }}" class="w-8 h-8 rounded-full object-cover">
                        <span class="text-left"><span
                                class="font-black text-xs uppercase block">{{ $p->user->name }}</span><span
                                class="text-[10px] text-gray-400 font-mono block">{{ $p->user->headline }}</span></span>
                    </a>
                    <div
                        class="flex flex-wrap items-center justify-center sm:justify-start gap-4 pt-2 text-xs font-mono font-bold text-gray-300">
                        <span><i class="fa-solid fa-eye text-cyan-400"></i> <strong
                                class="text-white">{{ $p->views }}</strong> Views</span>
                        <button wire:click="openLikesList" class="hover:text-red-400"><i
                                class="fa-solid fa-heart text-red-500"></i> <strong
                                class="text-white underline decoration-dotted">{{ $p->likes_count }}</strong>
                            Likes</button>
                        <span><i class="fa-solid fa-comment text-amber-400"></i> <strong
                                class="text-white">{{ $p->reviews_count }}</strong> Ulasan</span>
                        <span><i class="fa-solid fa-star text-yellow-400"></i> <strong
                                class="text-white">{{ $p->reviews->count() ? number_format($p->reviews->avg('rating'), 1) : '–' }}</strong>
                            / 5.0</span>
                        <span class="text-gray-400"><i class="fa-solid fa-calendar"></i>
                            {{ $p->created_at->translatedFormat('d M Y') }}</span>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap lg:flex-col gap-3 w-full lg:w-auto shrink-0 justify-center">
                @if ($p->demo_url)
                    <a href="{{ $p->demo_url }}" target="_blank" rel="noopener"
                        class="w-full sm:w-auto lg:w-64 px-6 py-4 bg-emerald-400 text-black font-black text-base uppercase border-4 border-black shadow-[6px_6px_0px_0px_#000] flex items-center justify-center gap-3"><i
                            class="fa-solid fa-rocket text-xl"></i> BUKA / MAINKAN</a>
                @endif
                @if ($p->youtubeId())
                    <a href="#video-demo-section"
                        class="px-4 py-3 bg-rose-600 text-white font-black text-xs uppercase border-3 border-black shadow-[4px_4px_0px_0px_#000] flex items-center justify-center gap-2"><i
                            class="fa-brands fa-youtube text-base"></i> VIDEO DEMO</a>
                @endif
                <div class="flex gap-2.5">
                    <button wire:click="toggleLike" @disabled(auth()->id() === $p->user_id)
                        class="disabled:opacity-50 flex-1 py-3 px-4 flex items-center justify-center gap-2 border-3 border-black shadow-[4px_4px_0px_0px_#000] font-black text-xs uppercase {{ $liked ? 'bg-red-500 text-white' : 'bg-white text-black hover:bg-yellow-200' }}"><i
                            class="fa-solid fa-heart text-base"></i> {{ $liked ? 'DISUKAI' : 'SUKAI KARYA' }}</button>
                    <button @click="copyShareLink()"
                        class="py-3 px-4 flex items-center justify-center gap-2 border-3 border-black shadow-[4px_4px_0px_0px_#000] font-black text-xs uppercase bg-yellow-400 text-black"><i
                            class="fa-solid fa-share-nodes text-base"></i> <span
                            x-text="shareCopied ? 'TERSALIN! ✅' : 'BAGIKAN'"></span></button>
                </div>
                @if (auth()->id() === $p->user_id && !$p->lockedFor(auth()->user()))
                    <a href="/kreator/projects/{{ $p->id }}/edit"
                        class="px-4 py-3 bg-white text-black font-black text-xs uppercase border-3 border-black text-center">EDIT
                        KARYA</a>
                @endif
                @if (auth()->id() !== $p->user_id && $p->verified)
                    @include('partials.report', ['action' => '/project/' . $p->slug . '/report'])
                @endif
            </div>
        </div>
    </div>

    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 md:gap-10">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000]">
                    <div class="flex items-center justify-between mb-4 border-b-3 border-black pb-3">
                        <h3 class="font-display font-black text-lg sm:text-xl uppercase flex items-center gap-2"><i
                                class="fa-solid fa-images text-yellow-500"></i> GALERI PREVIEW APLIKASI</h3>
                        <span class="text-xs font-mono font-bold text-gray-500 uppercase"><span
                                x-text="activeGalleryIndex + 1"></span> / {{ count($p->gallery()) }} GAMBAR</span>
                    </div>
                    <div
                        class="relative w-full aspect-[16/9] bg-black border-4 border-black overflow-hidden mb-4 flex items-center justify-center">
                        <img :src="currentImage" alt="Preview" class="w-full h-full object-contain">
                        <button @click="step(-1)"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/80 text-yellow-300 border-2 border-black"><i
                                class="fa-solid fa-chevron-left"></i></button>
                        <button @click="step(1)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-black/80 text-yellow-300 border-2 border-black"><i
                                class="fa-solid fa-chevron-right"></i></button>
                        <button @click="fullscreenModal = true"
                            class="absolute top-3 right-3 px-3 py-1.5 bg-black/80 text-white font-black text-xs uppercase border-2 border-white/50"><i
                                class="fa-solid fa-expand"></i> PERBESAR</button>
                    </div>
                    <div class="flex items-center gap-3 overflow-x-auto pb-2">
                        <template x-for="(img, idx) in galleryImages" :key="idx">
                            <button @click="activeGalleryIndex = idx"
                                class="shrink-0 w-24 sm:w-28 aspect-[16/10] border-3 border-black overflow-hidden"
                                :class="activeGalleryIndex === idx ? 'ring-4 ring-yellow-400' : 'opacity-70'"><img
                                    :src="img" class="w-full h-full object-cover"></button>
                        </template>
                    </div>
                </div>
                @if ($p->youtubeId())
                    <div class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000]"
                        id="video-demo-section">
                        <div class="flex items-center justify-between mb-4 border-b-3 border-black pb-3">
                            <h3 class="font-display font-black text-lg sm:text-xl uppercase flex items-center gap-2"><i
                                    class="fa-brands fa-youtube text-red-600 text-2xl"></i> VIDEO DEMO KARYA & GAMEPLAY
                            </h3><span
                                class="bg-rose-500 text-white text-[10px] font-black uppercase px-2 py-0.5 border border-black">YOUTUBE</span>
                        </div>
                        <div class="aspect-video border-4 border-black"><iframe class="w-full h-full"
                                src="https://www.youtube-nocookie.com/embed/{{ $p->youtubeId() }}" title="Video demo"
                                allowfullscreen></iframe></div>
                    </div>
                @endif
                <div class="bg-white border-4 border-black shadow-[8px_8px_0px_0px_#000] overflow-hidden">
                    <div class="flex border-b-4 border-black bg-gray-100 overflow-x-auto hide-scrollbar">
                        @foreach (['description' => ['fa-align-left', 'DESKRIPSI LENGKAP'], 'specs' => ['fa-microchip', 'SPESIFIKASI & TEKNOLOGI'], 'team' => ['fa-users', 'TIM PENGEMBANG (' . ($p->invitees()->wherePivotNotNull('accepted_at')->count() + 1 + count($p->members ?? [])) . ')'], 'reviews' => ['fa-comments', 'ULASAN (' . $p->reviews_count . ')']] as $key => [$icon, $label])
                            <button wire:click="setTab('{{ $key }}')"
                                class="px-5 py-3.5 font-black text-xs sm:text-sm uppercase tracking-wider border-r-3 border-black flex items-center gap-2 shrink-0 {{ $tab === $key ? 'bg-black text-yellow-300' : 'text-gray-700 hover:bg-yellow-100' }}"><i
                                    class="fa-solid {{ $icon }}"></i> {{ $label }}</button>
                        @endforeach
                    </div>
                    <div class="p-6 sm:p-8">
                        @if ($tab === 'description')
                            <div class="bg-yellow-50 border-3 border-black p-4 mb-6 shadow-[3px_3px_0px_0px_#000]">
                                <span class="text-[10px] font-black uppercase text-gray-500 block mb-1">RINGKASAN
                                    EKSEKUTIF</span>
                                <p class="font-bold text-sm sm:text-base leading-relaxed">{{ $p->summary }}</p>
                            </div>
                            <div class="prose max-w-none leading-relaxed break-words">{!! \App\Support\RichText::render($p->description) !!}</div>
                        @elseif ($tab === 'specs')
                            <div class="flex flex-wrap gap-2">
                                @forelse ($p->platforms ?? [] as $pf)
                                    <span
                                    class="bg-black text-white px-3 py-1.5 text-xs font-black uppercase">{{ $pf }}</span>@empty<span
                                        class="font-bold text-gray-500">Belum diisi.</span>
                                @endforelse
                            </div>
                            @if ($p->repo_url)
                                <a href="{{ $p->repo_url }}" target="_blank" rel="noopener"
                                    class="inline-block mt-4 font-black underline"><i class="fa-brands fa-github"></i>
                                    SOURCE CODE</a>
                            @endif
                        @elseif ($tab === 'team')
                            <ul class="space-y-2 font-bold uppercase text-sm">
                                <li class="border-2 border-black p-3 bg-yellow-100">{{ $p->user->name }} (Ketua)</li>
                                @foreach ($p->invitees()->wherePivotNotNull('accepted_at')->get() as $mate)
                                    <li class="border-2 border-black p-3"><a href="/u/{{ $mate->id }}"
                                            class="underline">{{ $mate->name }}</a></li>
                                    @endforeach @foreach ($p->members ?? [] as $m)
                                        <li class="border-2 border-black p-3">{{ $m }}</li>
                                    @endforeach
                            </ul>
                        @else
                            @auth
                                @if (auth()->id() !== $p->user_id)
                                    <form wire:submit="addReview" class="mb-6 space-y-3">
                                        <select wire:model="rating" class="border-4 border-black p-2 font-black">
                                            @foreach ([5, 4, 3, 2, 1] as $r)
                                                <option value="{{ $r }}">{{ str_repeat('⭐', $r) }}</option>
                                            @endforeach
                                        </select>
                                        <textarea wire:model="body" rows="3" placeholder="Tulis ulasanmu..."
                                            class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white"></textarea>
                                        @error('body')
                                            <p class="text-red-600 font-bold text-xs">{{ $message }}</p>
                                        @enderror
                                        <button
                                            class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-yellow-400">KIRIM
                                            ULASAN</button>
                                        <p class="text-[11px] font-bold text-gray-500">Kirim lagi untuk mengganti ulasanmu
                                            yang lama.</p>
                                    </form>
                                @else
                                    <p class="mb-4 font-bold text-gray-500">Ulasan hanya dari orang lain.</p>
                                @endif
                            @else
                                <p class="mb-4 font-bold"><a href="/kreator/login" class="underline">Login</a> untuk
                                    memberi ulasan.</p>
                            @endauth
                            @forelse ($p->reviews as $r)
                                <div class="border-3 border-black p-4 mb-3">
                                    <div class="flex justify-between text-xs font-black uppercase">
                                        <span>{{ $r->user->name }}</span><span>{{ str_repeat('⭐', $r->rating) }}</span>
                                    </div>
                                    <p class="text-sm mt-2">{{ $r->body }}</p>
                                </div>
                            @empty
                                <p class="font-bold text-gray-500">Belum ada ulasan.</p>
                            @endforelse
                        @endif
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                <div class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000]">
                    <span class="text-[10px] font-black uppercase text-gray-500 block mb-3">PROFIL KREATOR UTAMA</span>
                    <div class="flex items-center gap-4 mb-4"><img src="{{ $p->user->avatarUrl() }}"
                            class="w-16 h-16 rounded-full border-3 border-black object-cover">
                        <div class="leading-tight min-w-0"><a href="/u/{{ $p->user_id }}"
                                class="font-black text-base uppercase truncate block hover:underline">{{ $p->user->name }}</a><span
                                class="text-xs font-mono font-bold text-gray-600 block mb-1">{{ $p->user->headline }}</span><span
                                class="bg-black text-yellow-300 text-[10px] font-mono font-black px-2 py-0.5 uppercase">🛡️
                                LEVEL {{ $p->user->level() }}</span></div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3 border-t-2 border-black">
                        <a href="/u/{{ $p->user_id }}"
                            class="py-2.5 bg-black text-yellow-300 text-center font-black text-xs uppercase border-2 border-black shadow-[2px_2px_0px_0px_#000]">LIHAT
                            PROFIL</a>
                        <button @click="copyShareLink()"
                            class="py-2.5 bg-gray-100 text-black font-black text-xs uppercase border-2 border-black shadow-[2px_2px_0px_0px_#000]">BAGIKAN</button>
                    </div>
                </div>
                <div
                    class="bg-yellow-300 border-4 border-black p-6 shadow-[8px_8px_0px_0px_#000] space-y-2 text-xs font-mono font-bold">
                    <h4 class="font-black text-base uppercase border-b-2 border-black pb-2 font-sans"><i
                            class="fa-solid fa-cube"></i> INFORMASI RINGKAS</h4>
                    @if ($p->platforms)
                        <div class="pb-2 border-b-2 border-black"><span
                                class="text-[10px] font-black uppercase text-black/70 block mb-1 font-sans">Platform
                                Tersedia:</span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($p->platforms as $pf)
                                    <span
                                        class="bg-black text-white px-2.5 py-1 text-xs font-black uppercase shadow-[2px_2px_0px_0px_#fff]">{{ $pf }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <div class="flex justify-between gap-2"><span>Kategori:</span><span
                            class="font-black uppercase text-right">{{ $p->category ?: 'Belum dipilih' }}</span></div>
                    <div class="flex justify-between gap-2"><span>Format:</span><span
                            class="font-black uppercase text-right">{{ $p->type ?: 'Belum dipilih' }}</span></div>
                    <div class="flex justify-between gap-2"><span>Status:</span><span
                            class="font-black uppercase">{{ $p->verified ? 'Published ✅' : ($p->draft ? 'Draft' : ($p->review_note !== null ? 'Ditolak' : 'Menunggu verifikasi')) }}</span>
                    </div>
                </div>
                @if ($similar->isNotEmpty())
                    <div class="bg-white border-4 border-black p-6 shadow-[8px_8px_0px_0px_#000] space-y-3">
                        <h4 class="font-black text-base uppercase border-b-2 border-black pb-2"><i
                                class="fa-solid fa-star text-amber-500"></i> KARYA SERUPA</h4>
                        @foreach ($similar as $s)
                            <a href="/project/{{ $s->slug }}"
                                class="flex items-center gap-3 p-2 bg-gray-50 hover:bg-yellow-100 border-2 border-black shadow-[2px_2px_0px_0px_#000]"><img
                                    src="{{ $s->thumbUrl() }}"
                                    class="w-16 h-12 object-cover border border-black shrink-0">
                                <div class="min-w-0">
                                    <h5 class="font-black text-xs uppercase truncate">{{ $s->title }}</h5><span
                                        class="text-[10px] text-gray-500 font-mono">{{ $s->type }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="fixed inset-0 z-[120] flex items-center justify-center p-4" x-show="fullscreenModal" x-cloak>
        <div class="fixed inset-0 bg-black/90" @click="fullscreenModal = false"></div>
        <div class="relative max-w-6xl z-10"><button @click="fullscreenModal = false"
                class="absolute -top-12 right-0 px-4 py-1.5 bg-red-600 text-white font-black text-xs uppercase border-2 border-black">TUTUP
                [X]</button><img :src="currentImage"
                class="max-w-full max-h-[85vh] object-contain border-4 border-black"></div>
    </div>
    @if ($showLikes)
        <div class="fixed inset-0 z-[120] flex items-center justify-center p-4 bg-black/70"
            wire:click.self="$set('showLikes', false)">
            <div class="bg-white border-4 border-black p-6 w-full max-w-sm max-h-[70vh] overflow-y-auto">
                <div class="flex justify-between border-b-4 border-black pb-2 mb-3">
                    <h3 class="font-black uppercase">Disukai oleh</h3><button wire:click="$set('showLikes', false)"
                        class="font-black">X</button>
                </div>
                @forelse ($p->likers as $u)
                    <a href="/u/{{ $u->id }}"
                    class="block py-2 font-bold uppercase text-sm hover:underline">{{ $u->name }}</a>@empty<p
                        class="text-sm font-bold text-gray-500">Belum ada.</p>
                @endforelse
                @if ($p->likes_count > $p->likers->count())
                    <p class="text-xs font-bold text-gray-500 pt-2">+{{ $p->likes_count - $p->likers->count() }} like
                        dari situs asal, tanpa nama.</p>
                @endif
            </div>
        </div>
    @endif
</div>
