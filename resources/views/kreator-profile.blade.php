@extends('layouts.kreator', ['title' => 'Profil Saya - Key Studio'])
@section('page')
    @php
        $input =
            'w-full bg-gray-50 border-2 border-black px-3 py-3.5 text-base font-bold focus:outline-none focus:bg-white';
        $label = 'block font-black uppercase text-sm mb-2';
        $card = 'bg-white border-4 border-black p-5 sm:p-8 shadow-[8px_8px_0px_0px_#000] space-y-6';
        $social = fn(string $key) => collect($user->socials)->firstWhere('icon', \App\Models\User::SOCIALS[$key][1])[
            'url'
        ] ?? '';
        $colours = [
            'github' => 'bg-black',
            'whatsapp' => 'bg-[#25d366]',
            'linkedin' => 'bg-[#0077b5]',
            'instagram' => 'bg-gradient-to-tr from-yellow-400 via-pink-500 to-purple-600',
            'tiktok' => 'bg-black',
            'facebook' => 'bg-[#1877f2]',
            'twitter' => 'bg-black',
            'youtube' => 'bg-[#ff0000]',
            'website' => 'bg-slate-700',
        ];
        $heading = fn(
            string $number,
            string $text,
        ) => '<h2 class="flex items-center gap-4 border-b-4 border-black pb-3 !mb-2 text-2xl font-black italic uppercase">
<span class="not-italic w-10 h-10 shrink-0 flex items-center justify-center text-lg bg-black text-white">' .
            $number .
            '</span>' .
            e($text) .
            '</h2>';
    @endphp
    <script src="/js/foto.js"></script>
    <div class="space-y-10">
        @if ($errors->any())
            <div class="bg-red-500 text-white border-4 border-black p-3 font-bold text-sm">{{ $errors->first() }}</div>
        @endif

        <div>
            <div
                class="relative h-56 md:h-72 border-4 border-black bg-slate-900 shadow-[8px_8px_0px_0px_#000] overflow-hidden">
                @if ($user->cover)
                    <img src="/uploads/{{ $user->cover }}" alt="Sampul"
                        class="absolute inset-0 w-full h-full object-cover opacity-70">
                @endif
                <div
                    class="absolute inset-0 flex items-center justify-center transition md:opacity-0 md:hover:opacity-100 md:hover:bg-black/30 focus-within:opacity-100">
                    @include('partials.image-button', [
                        'field' => 'cover',
                        'label' => 'Ganti sampul',
                        'side' => 2000,
                        'place' => '',
                        'style' => 'cover',
                    ])
                </div>
            </div>
            <div
                class="flex flex-wrap items-end gap-6 px-4 sm:px-10 -mt-16 sm:-mt-32 relative pointer-events-none [&>div]:pointer-events-auto">
                <div class="relative">
                    <img src="{{ $user->avatarUrl() }}" alt="Foto profil"
                        class="w-36 h-36 sm:w-48 sm:h-48 rounded-full object-cover bg-white border-4 border-black shadow-[6px_6px_0px_0px_#000]">
                    @include('partials.image-button', [
                        'field' => 'avatar',
                        'label' => 'Ganti foto',
                        'side' => 800,
                        'place' => 'absolute bottom-2 right-2',
                        'style' => 'pencil',
                    ])
                </div>
                <div class="pb-6 min-w-0">
                    <h1
                        class="inline-block bg-white border-2 border-black px-3 py-0 text-2xl md:text-4xl font-black italic uppercase break-words">
                        {{ $user->name }}</h1>
                    @if ($user->headline)
                        <p
                            class="mt-2 block w-max max-w-full bg-white border border-gray-300 px-3 py-1 font-mono font-bold text-sm">
                            {{ $user->headline }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 !mt-12">
            @foreach (['Karya' => $karya, 'Pengikut' => $user->followers()->count(), 'Mengikuti' => $user->following()->count(), 'Appreciation' => $likes] as $text => $number)
                <div class="bg-white border-4 border-black py-3.5 px-4 text-center shadow-[6px_6px_0px_0px_#000]"><span
                        class="block text-4xl font-black">{{ $number }}</span><span
                        class="inline-block px-2 py-0.5 bg-black text-white text-xs font-black uppercase">{{ $text }}</span>
                </div>
            @endforeach
        </div>

        <form method="POST" action="/kreator/profile" enctype="multipart/form-data"
            onsubmit="if ([...this.querySelectorAll('input[type=file]')].flatMap(i => [...i.files]).reduce((s, f) => s + f.size, 0) > 9.5 * 1048576) { event.preventDefault(); alert('Total berkas maksimal 9,5 MB.') }"
            class="grid gap-8 lg:grid-cols-12 items-start">
            @csrf
            <div class="space-y-10 min-w-0 lg:col-span-8">
                <section class="{{ $card }}">
                    {!! $heading('01', 'Data Pribadi') !!}
                    <div class="grid md:grid-cols-2 gap-6">
                        <div><label class="{{ $label }}" for="name">Nama lengkap</label><input id="name"
                                name="name" required maxlength="100" value="{{ old('name', $user->name) }}"
                                class="{{ $input }} h-14"></div>
                        <div><label class="{{ $label }}" for="gender">Jenis kelamin</label><select id="gender"
                                name="gender" class="{{ $input }} h-14 appearance-none">
                                <option value="">-</option>
                                @foreach (['Laki-laki', 'Perempuan'] as $g)
                                    <option @selected(old('gender', $user->gender) === $g)>{{ $g }}</option>
                                @endforeach
                            </select></div>
                        <div><label class="{{ $label }}" for="username">Username<span
                                    class="text-red-500">*</span></label>
                            <div class="relative"><span aria-hidden="true"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 font-bold text-gray-400">@</span><input
                                    id="username" name="username" required maxlength="30"
                                    value="{{ old('username', $user->username) }}" class="{{ $input }} h-14 !pl-8">
                            </div>
                        </div>
                    </div>
                </section>

                <section class="{{ $card }}">
                    {!! $heading('02', 'Branding') !!}
                    <div><label class="{{ $label }}" for="headline">Job title / tagline</label><input id="headline"
                            name="headline" maxlength="60" value="{{ old('headline', $user->headline) }}"
                            class="{{ $input }} h-14"></div>
                    <div><label class="{{ $label }}" for="skills">Skills / keahlian</label><input id="skills"
                            name="skills" maxlength="300" value="{{ old('skills', $user->skills) }}"
                            class="{{ $input }} h-14">
                        <p class="mt-1 text-[11px] font-bold uppercase text-gray-500">* Pisahkan dengan koma ( , )</p>
                    </div>
                    <div><label class="{{ $label }}" for="bio">Bio singkat</label>
                        <textarea id="bio" name="bio" maxlength="500" class="{{ $input }} h-[130px] leading-[26px]">{{ old('bio', $user->bio) }}</textarea>
                        <p class="mt-1 text-right text-xs font-bold text-gray-500">Max 500 Karakter</p>
                    </div>
                    <div><label class="{{ $label }}" for="domicile">Alamat / domisili</label><input id="domicile"
                            name="domicile" maxlength="100" value="{{ old('domicile', $user->domicile) }}"
                            class="{{ $input }} h-14"></div>
                    <div><label class="{{ $label }}" for="languages">Bahasa yang dikuasai</label><input
                            id="languages" name="languages" maxlength="200"
                            value="{{ old('languages', $user->languages) }}" class="{{ $input }} h-14"></div>
                    <div><label class="{{ $label }}" for="experience">Pengalaman organisasi / kerja</label>
                        <textarea id="experience" name="experience" rows="5" maxlength="2000" class="{{ $input }} leading-[26px]">{{ old('experience', $user->experience) }}</textarea>
                        <p class="mt-1 text-right text-xs font-bold text-gray-500">Tampil di profil dan CV.</p>
                    </div>
                </section>

                <section class="{{ $card }} relative overflow-hidden">
                    {!! $heading('03', 'Social Media') !!}
                    <div class="grid md:grid-cols-2 gap-6">
                        @php
                            $names = [
                                'github' => 'GitHub Profile',
                                'twitter' => 'X / Twitter',
                                'youtube' => 'YouTube Channel',
                            ];
                            $hints = [
                                'github' => 'https://github.com/username',
                                'linkedin' => 'URL Profil LinkedIn',
                                'instagram' => 'URL Profil Instagram',
                                'tiktok' => 'URL Profil TikTok',
                                'facebook' => 'URL Profil Facebook',
                                'twitter' => 'URL Profil X',
                                'youtube' => 'URL Channel YouTube',
                                'website' => 'https://',
                            ];
                        @endphp
                        @foreach (\App\Models\User::SOCIALS as $key => [$title, $icon])
                            <div class="{{ in_array($key, ['github', 'youtube'], true) ? 'md:col-span-2' : '' }}">
                                <label class="{{ $label }}"
                                    for="social-{{ $key }}">{{ $names[$key] ?? $title }}</label>
                                <div class="flex border-2 border-black bg-white">
                                    <span
                                        class="w-12 shrink-0 flex items-center justify-center text-white {{ $key === 'github' ? 'text-3xl' : 'text-2xl' }} {{ $colours[$key] }}"><i
                                            class="{{ $key === 'linkedin' ? 'fa-brands fa-linkedin-in' : $icon }}"></i></span>
                                    @if ($key === 'whatsapp')
                                        <input id="social-whatsapp" name="whatsapp" inputmode="tel"
                                            value="{{ old('whatsapp', preg_replace('/\D/', '', $social('whatsapp'))) }}"
                                            placeholder="62812345678"
                                            class="flex-1 min-w-0 px-4 py-3 text-sm font-bold focus:outline-none">
                                    @else
                                        <input id="social-{{ $key }}" type="url"
                                            name="socials[{{ $key }}]"
                                            value="{{ old('socials.' . $key, $social($key)) }}"
                                            placeholder="{{ $hints[$key] }}"
                                            class="flex-1 min-w-0 px-4 py-3 text-sm font-bold focus:outline-none">
                                    @endif
                                </div>
                                @if ($key === 'whatsapp')
                                    <p class="mt-1 text-[11px] font-bold text-gray-500">*Format: 628xxx (Tanpa +)</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <span aria-hidden="true"
                        class="absolute top-3 -right-10 w-40 rotate-45 bg-black text-white text-center text-xs font-black uppercase py-1.5">Connect</span>
                </section>
            </div>

            <div class="space-y-8 min-w-0 lg:col-span-4">
                <section
                    class="relative bg-yellow-400 border-4 border-black p-6 shadow-[8px_8px_0px_0px_#000] space-y-4 transition-transform duration-300 hover:-rotate-1">
                    <h2 class="font-black uppercase text-xl"><i class="fa-solid fa-file-pdf"></i> Resume / CV</h2>
                    <div class="bg-white border-2 border-black p-4 space-y-4">
                        @if ($user->resume)
                            <a href="/uploads/{{ $user->resume }}" target="_blank"
                                class="block bg-lime-300 border-2 border-black p-3 font-black uppercase text-sm text-center hover:bg-lime-400">CV
                                terpasang, lihat</a>
                            <label class="flex items-center gap-2 font-black uppercase text-xs"><input type="checkbox"
                                    name="remove_resume" value="1" class="w-5 h-5 accent-black"> Hapus CV</label>
                        @else
                            <p
                                class="bg-red-100 border-2 border-red-500 text-red-600 py-2 px-2 font-black uppercase text-sm text-center">
                                <i class="fa-solid fa-circle-xmark mr-1"></i> Belum ada CV</p>
                        @endif
                        <label
                            class="group flex flex-col items-center justify-center gap-2 min-h-[125px] border-2 border-dashed border-black bg-gray-50 p-3 text-center cursor-pointer hover:bg-yellow-50 focus-within:ring-4 focus-within:ring-blue-500">
                            <i
                                class="fa-solid fa-cloud-arrow-up text-4xl text-gray-400 group-hover:text-black transition-colors"></i>
                            <span class="text-[11px] font-black uppercase text-gray-500 break-all">Klik untuk upload PDF
                                (max 5MB)</span>
                            <input type="file" name="resume" accept="application/pdf" aria-label="Unggah CV (PDF)"
                                class="sr-only"
                                onchange="this.previousElementSibling.textContent = this.files[0] ? this.files[0].name : 'Klik untuk upload PDF (max 5MB)'">
                        </label>
                    </div>
                    <span
                        class="absolute -top-3 -right-2 rotate-3 bg-black text-white text-[11px] font-black uppercase px-3 py-1">Opsional</span>
                </section>
                <section class="bg-white border-4 border-black p-6 shadow-[8px_8px_0px_0px_#000] space-y-4">
                    <h2 class="font-black uppercase text-xl"><i class="fa-solid fa-shield-halved"></i> Akun</h2>
                    <div><label class="{{ $label }}" for="email">Email (login)</label>
                        <input id="email" value="{{ $user->email }}" readonly
                            class="w-full bg-gray-200 border-2 border-black px-3 py-3 font-bold text-gray-500">
                        <p
                            class="bg-gray-100 border border-gray-300 mt-2 p-3 text-[11px] leading-[15px] font-bold text-gray-500">
                            <i class="fa-solid fa-circle-info mr-1"></i> Email tidak dapat diubah di sini demi keamanan
                            akun. Ganti lewat <a href="/kreator/account" class="underline hover:text-black">Password &amp;
                                Email</a>.</p>
                    </div>
                </section>
                <button
                    class="sticky bottom-6 z-10 w-full px-5 py-[18px] bg-black text-white text-xl font-black uppercase tracking-widest border-4 border-white hover:bg-blue-700 transition-colors"><i
                        class="fa-solid fa-floppy-disk"></i> Simpan Profil</button>
            </div>
        </form>
    </div>
@endsection
