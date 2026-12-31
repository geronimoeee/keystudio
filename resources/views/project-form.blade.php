@extends('layouts.kreator', ['title' => ($project->exists ? 'Edit' : 'Upload') . ' Karya - Key Studio'])
@section('wrap', 'max-w-[1088px] px-4 sm:px-12 pt-8 lg:pt-[70px] pb-16')
@section('page')
    <script src="/js/foto.js">
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.21/dist/trix.css" integrity="sha384-oAhj/VjSAPg5z2AnFhyneewQ4UryiDlQ/9ad+mL4XWBj7N1oG6QplSzVzcddlmPA" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/trix@2.1.21/dist/trix.umd.min.js" integrity="sha384-tdgBGjrUQ25wuNt/6uNlJ/ldHujsA2vDcqG4B5O+6AM5PAz4dS0HeQ9StWQLUBqo" crossorigin="anonymous"></script>
    <style>
        .trix-button-group--file-tools {
            display: none !important;
        }

        trix-editor {
            min-height: 300px;
            border: 4px solid #000;
            background: #f9fafb;
        }
    </style>
    @php
        $description = old('description', $project->description);
        $youtube = old('youtube_url', $project->youtubeId() ?? '');
        // hasOldInput, not old(): an emptied list arrives as null and must stay empty.
        $team = session()->hasOldInput('invites')
            ? \App\Models\User::whereIn(
                'username',
                array_filter(array_map('trim', explode(',', (string) old('invites')))),
            )->get()
            : ($project->exists
                ? $project->invitees
                : collect());
        $team = $team
            ->map(fn($u) => ['name' => $u->name, 'username' => $u->username, 'avatar' => $u->avatarUrl()])
            ->values();
    @endphp
    <div>
        <div class="flex flex-wrap items-end justify-between gap-3 mb-12">
            <div>
                <h1 class="text-4xl sm:text-[59px] leading-[60px] font-black italic uppercase tracking-tight">
                    {{ $project->exists ? 'Edit' : 'Upload' }}<span
                        class="inline-block bg-blue-400 text-white px-3 -rotate-2 shadow-[4px_4px_0px_0px_#000]">Karya</span>
                </h1>
                <p class="mt-2 border-l-4 border-yellow-400 pl-4 text-lg leading-7 font-bold text-gray-500">Tunjukkan
                    inovasimu kepada dunia. Isi data dengan lengkap dan teliti.</p>
            </div>
            <a href="/kreator/my-projects"
                class="group mb-3 text-sm font-black uppercase transition-colors hover:text-pink-500"><i
                    class="fa-solid fa-arrow-left mr-3 text-lg align-middle transition-transform group-hover:-translate-x-1.5"></i>
                Batal &amp; Kembali</a>
        </div>
        @if ($errors->any())
            <div role="alert" class="mb-6 bg-red-500 text-white border-4 border-black p-3 font-bold text-sm">
                {{ $errors->first() }}</div>
        @endif
        <form method="POST" action="/kreator/projects{{ $project->exists ? '/' . $project->id : '' }}"
            enctype="multipart/form-data" class="space-y-12" x-data="uploadForm" @submit="check">
            @csrf
            @if ($project->exists)
                @method('PUT')
            @endif

            <section
                class="relative bg-white border-4 border-black p-5 sm:p-8 shadow-[10px_10px_0px_0px_#000] hover:shadow-[14px_14px_0px_0px_#000] transition-shadow duration-300">
                <span class="absolute -top-1 -right-1 bg-black text-white text-2xl font-black px-6 py-2.5">01</span>
                <h2
                    class="flex items-center gap-3 pr-14 sm:pr-0 text-lg sm:text-3xl font-black uppercase pb-4 mb-8 border-b-4 border-black">
                    <span
                        class="w-12 h-12 rounded-lg border-2 border-black bg-yellow-400 flex items-center justify-center text-xl"><i
                            class="fa-solid fa-fingerprint"></i></span>Identitas Project</h2>
                <div class="space-y-8">
                    <div><label for="title" class="font-black uppercase text-sm block mb-2">Judul lengkap <span
                                class="text-red-500">*</span></label><input id="title" name="title" required
                            maxlength="200" value="{{ old('title', $project->title) }}"
                            class="w-full bg-gray-50 border-4 border-black px-4 py-[18px] font-bold text-base uppercase focus:outline-none focus:bg-white">
                    </div>
                    <div class="grid sm:grid-cols-2 gap-8" x-data="{ bidang: @js((string) old('category', $project->category)) }">
                        @foreach (['category' => ['Bidang', 'Kategori', \App\Models\Project::CATEGORIES, 'bg-black text-white', 'fa-chevron-down'], 'type' => ['Tipe spesifik', 'Tipe', \App\Models\Project::TYPES, 'bg-pink-400 text-black border-2 border-black', 'fa-filter']] as $f => [$name, $ask, $options, $badge, $icon])
                            <div><label for="{{ $f }}"
                                    class="font-black uppercase text-sm block mb-2">{{ $name }} <span
                                        class="text-red-500">*</span></label>
                                <div class="relative"><select id="{{ $f }}" name="{{ $f }}"
                                        @if ($f === 'category') x-model="bidang" @endif
                                        class="appearance-none w-full bg-gray-50 border-4 border-black pl-4 pr-16 py-[18px] font-bold text-sm uppercase cursor-pointer transition-shadow hover:shadow-[4px_4px_0px_0px_#000] focus:shadow-[4px_4px_0px_0px_#000] focus:outline-none focus:bg-white">
                                        <option value="">-- Pilih {{ $ask }} --</option>
                                        @foreach ($options as $o)
                                            <option class="normal-case" @selected(old($f, $project->$f) === $o)
                                                @if (in_array($o, \App\Models\Project::OTHER_TYPES, true)) :hidden="! bidang || bidang === '{{ \App\Models\Project::CATEGORIES[0] }}'" @endif>
                                                {{ $o }}</option>
                                        @endforeach
                                    </select><span aria-hidden="true"
                                        class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 w-8 h-8 rounded-md flex items-center justify-center {{ $badge }}"><i
                                            class="fa-solid {{ $icon }}"></i></span></div>
                            </div>
                        @endforeach
                    </div>
                    <div><label for="platforms" class="font-black uppercase text-sm block mb-2">Platform /
                            Output</label><input id="platforms" name="platforms"
                            value="{{ old('platforms', implode(', ', $project->platforms ?? [])) }}"
                            placeholder="Android, Web"
                            class="w-full bg-gray-50 border-4 border-black px-4 py-5 font-bold text-sm focus:outline-none focus:bg-white">
                        <p class="mt-1 text-[11px] font-bold text-gray-500"><i
                                class="fa-solid fa-circle-info mr-1"></i>Pisahkan dengan koma jika lebih dari satu.</p>
                    </div>
                </div>
            </section>

            <section
                class="relative bg-white border-4 border-black p-5 sm:p-8 shadow-[10px_10px_0px_0px_#000] hover:shadow-[14px_14px_0px_0px_#000] transition-shadow duration-300">
                <span class="absolute -top-1 -right-1 bg-black text-white text-2xl font-black px-6 py-2.5">02</span>
                <h2
                    class="flex items-center gap-3 pr-14 sm:pr-0 text-lg sm:text-3xl font-black uppercase pb-4 mb-8 border-b-4 border-black">
                    <span
                        class="w-12 h-12 rounded-lg border-2 border-black bg-pink-400 flex items-center justify-center text-xl"><i
                            class="fa-solid fa-align-left"></i></span>Detail Lengkap</h2>
                <div class="space-y-8">
                    <div>
                        <div class="flex justify-between items-center"><label for="summary"
                                class="font-black uppercase text-sm block mb-2">Ringkasan singkat <span
                                    class="text-red-500">*</span></label><span
                                class="text-[10px] font-black border-2 border-black px-2">MAX 300 CHAR</span></div>
                        <textarea id="summary" name="summary" maxlength="300" rows="3"
                            class="w-full bg-gray-50 border-4 border-black p-4 font-bold text-sm focus:outline-none focus:bg-white">{{ old('summary', $project->summary) }}</textarea>
                    </div>
                    <div><span class="font-black uppercase text-sm block mb-2">Deskripsi lengkap <span
                                class="text-red-500">*</span></span>
                        <input id="description" type="hidden" name="description"
                            value="{{ $description ? \App\Support\RichText::render($description) : '' }}">
                        <trix-editor input="description" class="prose max-w-none"
                            placeholder="Ceritakan latar belakang, tujuan, fitur utama, teknologi yang digunakan, dan manfaat karyamu secara detail di sini."></trix-editor>
                    </div>
                </div>
            </section>

            <section
                class="relative bg-white border-4 border-black p-5 sm:p-8 shadow-[10px_10px_0px_0px_#000] hover:shadow-[14px_14px_0px_0px_#000] transition-shadow duration-300">
                <span class="absolute -top-1 -right-1 bg-black text-white text-2xl font-black px-6 py-2.5">03</span>
                <h2
                    class="flex items-center gap-3 pr-14 sm:pr-0 text-lg sm:text-3xl font-black uppercase pb-4 mb-8 border-b-4 border-black">
                    <span
                        class="w-12 h-12 rounded-lg border-2 border-black bg-blue-400 text-white flex items-center justify-center text-xl"><i
                            class="fa-solid fa-photo-film"></i></span>Visual & Media</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">
                    <div class="space-y-8">
                        <div>
                            <div class="flex justify-between"><span
                                    class="font-black uppercase text-sm block mb-2">Thumbnail cover <span
                                        class="text-red-500">*</span></span><span
                                    class="text-[10px] font-black bg-black text-white px-2">MAX 2MB</span></div>
                            <label
                                class="relative flex flex-col items-center justify-center gap-2 h-48 border-4 border-dashed border-black bg-gray-50 cursor-pointer overflow-hidden">
                                <i class="fa-solid fa-image text-2xl text-gray-400"></i><span
                                    class="text-[11px] font-black uppercase text-gray-500">Klik untuk upload (16:9)</span>
                                <img :src="thumb" x-show="thumb" alt=""
                                    class="absolute inset-0 w-full h-full object-cover">
                                <input type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp"
                                    class="sr-only" onchange="kecilkanFoto(this, 1600, 1048576)"
                                    @change="preview($event, 'thumb')"></label>
                        </div>
                        <div><span class="font-black uppercase text-sm block mb-2">Logo / Icon app <span
                                    class="text-red-500">*</span></span>
                            <label class="flex items-center gap-4 cursor-pointer">
                                <span
                                    class="relative w-24 h-24 shrink-0 border-4 border-dashed border-black bg-gray-50 flex items-center justify-center overflow-hidden"><i
                                        class="fa-solid fa-icons text-gray-400"></i><img :src="logo"
                                        x-show="logo" alt=""
                                        class="absolute inset-0 w-full h-full object-cover"></span>
                                <span class="text-[11px] font-bold text-gray-500 uppercase">Upload logo aplikasi (rasio
                                    1:1)<span class="block text-red-500 font-black">Maksimal ukuran file: 2MB</span></span>
                                <input type="file" name="logo" accept="image/png,image/jpeg,image/webp"
                                    class="sr-only" onchange="kecilkanFoto(this, 800, 1048576)"
                                    @change="preview($event, 'logo')"></label>
                        </div>
                        <div>
                            <div class="flex justify-between"><span
                                    class="font-black uppercase text-sm block mb-2">Screenshots (max 6) <span
                                        class="text-red-500">*</span></span><span
                                    class="text-[10px] font-black bg-black text-white px-2">MAX 2MB / FILE</span></div>
                            <label
                                class="flex items-center justify-between gap-3 border-4 border-black p-5 cursor-pointer shadow-[4px_4px_0px_0px_#000]">
                                <span class="text-xs font-black uppercase"><i
                                        class="fa-solid fa-layer-group mr-2"></i><span x-text="shots">Pilih file
                                        galeri</span></span><span
                                    class="bg-black text-white text-[10px] font-black px-2 py-1">BROWSE</span>
                                <input type="file" name="screenshots[]" multiple
                                    accept="image/png,image/jpeg,image/webp" class="sr-only"
                                    onchange="kecilkanFoto(this, 1600, 1048576)" @change="pick($event)"></label>
                            @if ($project->screenshots)
                                <p class="mt-1 text-[11px] font-bold text-gray-500">Memilih file baru mengganti semua
                                    screenshot lama.</p>
                            @endif
                        </div>
                    </div>
                    <div>
                        <label for="youtube_url" class="font-black uppercase text-sm block mb-2">Link YouTube (demo) <span
                                class="text-red-500">*</span></label>
                        <p class="mb-2 text-[11px] font-bold text-gray-500">Masukkan 11 karakter ID video (contoh:
                            dQw4w9WgXcQ).</p>
                        <div class="flex border-4 border-black mb-4"><span
                                class="bg-gray-200 border-r-4 border-black px-3 py-3.5 text-[11px] font-black">youtube.com/watch?v=</span><input
                                id="youtube_url" name="youtube_url" x-model="video" placeholder="dQw4w9WgXcQ"
                                class="flex-1 min-w-0 px-2 text-sm font-bold focus:outline-none"></div>
                        <div
                            class="aspect-video bg-black border-4 border-black shadow-[6px_6px_0px_0px_#000] flex flex-col items-center justify-center gap-2 text-gray-500">
                            <template x-if="videoId"><iframe :src="'https://www.youtube-nocookie.com/embed/' + videoId"
                                    class="w-full h-full" title="Preview video" allowfullscreen></iframe></template>
                            <template x-if="! videoId"><span class="text-center"><i
                                        class="fa-solid fa-circle-play text-4xl"></i><span
                                        class="block mt-2 text-[11px] font-black uppercase">Preview
                                        video</span></span></template>
                        </div>
                    </div>
                </div>
            </section>

            <section
                class="relative bg-white border-4 border-black p-5 sm:p-8 shadow-[10px_10px_0px_0px_#000] hover:shadow-[14px_14px_0px_0px_#000] transition-shadow duration-300">
                <span class="absolute -top-1 -right-1 bg-black text-white text-2xl font-black px-6 py-2.5">04</span>
                <h2
                    class="flex items-center gap-3 pr-14 sm:pr-0 text-lg sm:text-3xl font-black uppercase pb-4 mb-8 border-b-4 border-black">
                    <span
                        class="w-12 h-12 rounded-lg border-2 border-black bg-lime-400 flex items-center justify-center text-xl"><i
                            class="fa-solid fa-users"></i></span>Anggota Tim & Tautan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">
                    <div class="space-y-8">
                        <div><label for="demo_url" class="font-black uppercase text-sm block mb-2">Tautan eksternal
                                pendukung <span class="text-red-500">*</span></label>
                            <div class="flex border-4 border-black"><span
                                    class="bg-blue-400 text-white border-r-4 border-black px-3 flex items-center"><i
                                        class="fa-solid fa-globe"></i></span><input id="demo_url" type="url"
                                    name="demo_url" value="{{ old('demo_url', $project->demo_url) }}"
                                    placeholder="Google Drive / GitHub / Figma / Vercel"
                                    class="flex-1 min-w-0 px-3 py-3.5 text-sm font-bold focus:outline-none"></div>
                        </div>
                        <div><label for="repo_url" class="font-black uppercase text-sm block mb-2">Repository (source
                                code)</label>
                            <div class="flex border-4 border-black"><span
                                    class="bg-black text-white px-3 flex items-center"><i
                                        class="fa-brands fa-github"></i></span><input id="repo_url" type="url"
                                    name="repo_url" value="{{ old('repo_url', $project->repo_url) }}"
                                    placeholder="GitHub / GitLab"
                                    class="flex-1 min-w-0 px-3 py-3.5 text-sm font-bold focus:outline-none"></div>
                        </div>
                    </div>
                    <div class="relative border-4 border-black p-4">
                        <span
                            class="absolute -top-3 right-2 rotate-2 bg-yellow-400 border-2 border-black px-2 text-[10px] font-black uppercase">Wajib
                            untuk kelompok!</span>
                        <label for="friend" class="font-black uppercase text-sm block mb-2">Undang teman</label>
                        <div class="relative">
                            <input id="friend" x-model="query" @input.debounce.300ms="search" @keydown.enter.prevent
                                autocomplete="off" placeholder="Ketik nama atau username..."
                                class="w-full border-4 border-black p-3 pr-9 text-xs font-bold uppercase">
                            <i class="fa-solid fa-magnifying-glass absolute right-3 top-4 text-gray-500"></i>
                            <ul x-show="found.length" x-cloak
                                class="absolute z-20 inset-x-0 bg-white border-4 border-black">
                                <template x-for="person in found" :key="person.username">
                                    <li><button type="button" @click="add(person)"
                                            class="w-full flex items-center gap-2 p-2 text-left text-xs font-black hover:bg-yellow-200"><img
                                                :src="person.avatar" alt=""
                                                class="w-7 h-7 rounded-full border-2 border-black"><span
                                                x-text="person.name + ' @' + person.username"></span></button></li>
                                </template>
                            </ul>
                        </div>
                        <input type="hidden" name="invites" :value="team.map((p) => p.username).join(',')">
                        <div x-show="! team.length"
                            class="mt-3 border-2 border-dashed border-gray-300 p-8 text-center text-[10px] font-bold uppercase text-gray-400">
                            <i class="fa-solid fa-user-group text-lg block mb-1"></i>Belum ada anggota.</div>
                        <template x-for="person in team" :key="person.username">
                            <div class="mt-3 flex items-center gap-2 border-2 border-black p-2"><img :src="person.avatar"
                                    alt="" class="w-7 h-7 rounded-full border-2 border-black"><span
                                    class="flex-1 text-xs font-black uppercase" x-text="person.name"></span><button
                                    type="button" @click="team = team.filter((p) => p.username !== person.username)"
                                    class="text-red-600" aria-label="Keluarkan"><i
                                        class="fa-solid fa-xmark"></i></button></div>
                        </template>
                    </div>
                </div>
            </section>

            <div
                class="sticky bottom-4 z-20 bg-white/95 border-t-4 border-black p-4 flex flex-wrap items-center justify-between gap-3 shadow-lg">
                <p class="text-[13px] font-bold text-gray-500"><i class="fa-solid fa-circle-info mr-1"></i>Pastikan semua
                    data valid sebelum submit.</p>
                <div class="flex gap-4">
                    @unless ($project->verified)
                        <button name="action" value="draft" formnovalidate
                            class="px-8 py-3 border-4 border-gray-400 bg-gray-200 text-gray-700 font-black text-base uppercase"><i
                                class="fa-solid fa-floppy-disk mr-1"></i> Draft</button>
                    @endunless
                    <button name="action" value="send"
                        class="px-8 py-3 border-4 border-black bg-lime-400 font-black text-base uppercase shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all"><i
                            class="fa-solid fa-rocket mr-1"></i>
                        {{ $project->verified ? 'Simpan' : 'Kirim Sekarang' }}</button>
                </div>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('trix-file-accept', (event) => event.preventDefault());
        document.addEventListener('alpine:init', () => {
            Alpine.data('uploadForm', () => ({
                thumb: {{ \Illuminate\Support\Js::from($project->thumbnail ? $project->thumbUrl() : '') }},
                logo: {{ \Illuminate\Support\Js::from($project->logo ? '/uploads/' . $project->logo : '') }},
                shots: {{ \Illuminate\Support\Js::from($project->screenshots ? count($project->screenshots) . ' screenshot tersimpan' : 'Pilih file galeri') }},
                video: {{ \Illuminate\Support\Js::from($youtube) }},
                query: '',
                found: [],
                team: {{ \Illuminate\Support\Js::from($team) }},
                get videoId() {
                    const match = this.video.match(
                        /^[\w-]{11}$|(?:v=|youtu\.be\/|embed\/|shorts\/)([\w-]{11})/);
                    return match ? match[1] || match[0] : '';
                },
                preview(event, field) {
                    const file = event.target.files[0];
                    if (file) this[field] = URL.createObjectURL(file);
                },
                pick(event) {
                    const count = event.target.files.length;
                    if (count > 6) {
                        alert('Maksimal 6 screenshot.');
                        event.target.value = '';
                        return;
                    }
                    this.shots = count ? count + ' file dipilih' : 'Pilih file galeri';
                },
                async search() {
                    if (this.query.trim().length < 2) {
                        this.found = [];
                        return;
                    }
                    const response = await fetch('/kreator/creators?q=' + encodeURIComponent(this
                        .query), {
                        headers: {
                            Accept: 'application/json'
                        }
                    });
                    this.found = response.ok ? (await response.json()).filter((p) => !this.team
                        .some((t) => t.username === p.username)) : [];
                },
                add(person) {
                    this.team.push(person);
                    this.found = [];
                    this.query = '';
                },
                check(event) {
                    const size = [...this.$root.querySelectorAll('input[type=file]')].flatMap((i) => [
                        ...i.files
                    ]).reduce((sum, f) => sum + f.size, 0);
                    if (size > 9.5 * 1048576) {
                        event.preventDefault();
                        alert('Total gambar maksimal 9,5 MB.');
                    }
                },
            }));
        });
    </script>
@endsection
