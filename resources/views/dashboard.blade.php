@extends('layouts.kreator', ['title' => 'Dashboard - Key Studio'])
@section('page')
    @if ($errors->any())
        <div class="bg-red-500 text-white border-4 border-black p-3 mb-4 font-bold text-sm">
            {{ $errors->first() }}</div>
    @endif
    <div class="space-y-10">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1
                    class="inline-block border-4 border-black px-3 py-2 text-3xl md:text-[34px] font-black font-display uppercase italic bg-white">
                    Devlog &amp; Jurnal Riset</h1>
                <p class="mt-2 max-w-[31rem] text-sm font-bold uppercase tracking-wide text-gray-600">Timeline progres
                    koding, riset, dan wirausaha kreator Key Studio</p>
            </div>
            <button type="button" onclick="document.getElementById('tulis-devlog').showModal()"
                class="px-5 py-4 bg-black text-white font-black text-sm uppercase border-4 border-black hover:-translate-y-0.5 transition-transform"><i
                    class="fa-solid fa-circle-plus"></i> Tulis Devlog <span
                    class="ml-2 px-2 py-1 bg-lime-400 text-black text-[11px]">+{{ \App\Models\Devlog::XP }}
                    XP</span></button>
        </div>

        @php
            [$xp, $level, $title] = [$user->xp(), $user->level(), $user->levelTitle()];
            $claimed = $user->daily_claimed_on >= today()->toDateString();
        @endphp
        <div
            class="bg-slate-900 text-white border-4 border-black px-6 py-4 shadow-[8px_8px_0px_0px_#cbd5e1] flex flex-wrap items-center justify-between gap-5">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 shrink-0 rounded-full bg-white border-4 border-black flex items-center justify-center text-3xl"
                    aria-hidden="true">{{ $user->levelIcon() }}</div>
                <div>
                    <span class="block text-xs font-black uppercase text-gray-400">Level {{ $level }}</span>
                    <span class="block text-2xl font-black uppercase">{{ $title }} <span
                            class="inline-block align-middle bg-lime-400 text-black text-sm px-2 py-0.5 border-2 border-black -rotate-2">Level
                            {{ $level }}</span></span>
                    <span class="block text-lg font-black uppercase">{{ $user->name }}</span>
                </div>
            </div>
            <div class="w-full sm:w-48 text-right">
                <span class="text-4xl font-black text-[#FFCC00]">{{ number_format($xp, 0, ',', '.') }}</span> <span
                    class="text-sm font-black text-gray-400">XP</span>
                <div class="h-3 mt-2 rounded-full border-2 border-white bg-slate-800 overflow-hidden" role="progressbar"
                    aria-valuenow="{{ $xp % 200 }}" aria-valuemin="0" aria-valuemax="200"
                    aria-label="Menuju level berikutnya">
                    <div class="h-full bg-gradient-to-r from-blue-500 to-purple-500" style="width: {{ ($xp % 200) / 2 }}%">
                    </div>
                </div>
                <span class="block mt-1 text-xs font-mono text-gray-400">{{ $level * 200 - $xp }} XP menuju Level
                    {{ $level + 1 }}</span>
            </div>
        </div>

        <section class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000]">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                <h2 class="font-black uppercase text-2xl"><i class="fa-solid fa-chart-area text-blue-600"></i> Analitik Portofolio</h2>
                <span
                    class="px-3 py-1 bg-blue-200 text-blue-900 border-2 border-black font-black text-xs uppercase shadow-[2px_2px_0px_0px_#000]">7
                    hari terakhir</span>
            </div>
            <div class="relative h-72"><canvas id="analitik" role="img"
                    aria-label="XP didapat per hari dan jumlah profil dilihat, 7 hari terakhir"></canvas></div>
            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js" integrity="sha384-dug+JxfBvklEQdJ4AYuBBAIScUz0bVN73xpy273gcAwHjb3qI0fXmuYNaNfdyYJG" crossorigin="anonymous"></script>
            <script>
                (function() {
                    const week = {{ \Illuminate\Support\Js::from($week) }};
                    const days = Object.keys(week);
                    const line = (label, key, axis, colour, fill) => ({
                        label,
                        data: days.map(d => week[d][key]),
                        yAxisID: axis,
                        borderColor: colour,
                        backgroundColor: fill,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 4,
                        pointBackgroundColor: colour,
                        pointBorderColor: '#000',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 10,
                        pointHoverBorderWidth: 2,
                    });
                    const axis = (title, side, grid) => ({
                        type: 'linear',
                        position: side,
                        beginAtZero: true,
                        suggestedMax: 1,
                        grid: {
                            drawOnChartArea: grid
                        },
                        title: {
                            display: true,
                            text: title,
                            color: '#000',
                            font: {
                                weight: 'bold',
                                size: 13
                            }
                        },
                        ticks: {
                            color: '#000',
                            font: {
                                weight: 'bold'
                            }
                        },
                    });
                    new Chart(document.getElementById('analitik'), {
                        type: 'line',
                        data: {
                            labels: days.map(d => new Date(d + 'T00:00:00').toLocaleDateString('en-GB', {
                                day: '2-digit',
                                month: 'short'
                            })),
                            datasets: [
                                line('XP Didapat (Harian)', 'xp', 'y', '#f59e0b', 'rgba(245,158,11,0.3)'),
                                line('Profil Dilihat', 'views', 'y1', '#65a30d', 'rgba(132,204,22,0.3)'),
                            ],
                        },
                        options: {
                            locale: 'en-US',
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                mode: 'index',
                                intersect: false
                            },
                            plugins: {
                                legend: {
                                    labels: {
                                        usePointStyle: true,
                                        pointStyle: 'circle',
                                        boxWidth: 12,
                                        boxHeight: 12,
                                        color: '#000',
                                        font: {
                                            weight: 'bold',
                                            size: 13
                                        }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: '#000',
                                    padding: 12,
                                    cornerRadius: 0,
                                    titleFont: {
                                        size: 14
                                    },
                                    bodyFont: {
                                        size: 13,
                                        weight: 'bold'
                                    }
                                },
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: '#000',
                                        font: {
                                            weight: 'bold'
                                        }
                                    }
                                },
                                y: axis('Jumlah XP', 'left', true),
                                y1: axis('Jumlah Views', 'right', false)
                            },
                        },
                    });
                })();
            </script>
        </section>

        <section
            class="bg-white border-4 border-black p-6 shadow-[8px_8px_0px_0px_#f97316] flex flex-wrap items-center gap-4">
            <span
                class="w-16 h-16 shrink-0 rounded-full bg-orange-100 border-4 border-black flex items-center justify-center text-3xl"
                aria-hidden="true">🎁</span>
            <div class="flex-1 min-w-[14rem]">
                <h2 class="font-black uppercase text-2xl">Misi Harian: Check-in</h2>
                <p class="font-bold text-gray-600">Streak saat ini: <span
                        class="text-orange-600 text-xl font-black">{{ $streak }}</span> hari 🔥</p>
                <p class="text-xs text-gray-500">+10 XP &amp; +5 KeyCoins per hari. Hari ke-7 beruntun: bonus +30 XP, +25
                    KeyCoins.</p>
            </div>
            <form method="POST" action="/kreator/daily-xp">@csrf<button @disabled($claimed)
                    class="px-10 py-4 bg-orange-500 text-white font-black uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all disabled:bg-gray-200 disabled:text-gray-500"><i
                        class="fa-solid fa-hand-sparkles"></i> {{ $claimed ? 'Sudah diklaim' : 'Klaim Hadiah' }}</button>
            </form>
        </section>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach ([['Karya Saya', $projects->count(), 'fa-folder-open', '/kreator/my-projects', 'bg-blue-400 text-white'], ['Pengikut', $user->followers()->count(), 'fa-users', '/u/' . $user->id, 'bg-pink-400 text-white'], ['Undangan', $invites->filter(fn($w) => !$w->pivot->accepted_at)->count(), 'fa-envelope-open-text', '#undangan', 'bg-lime-400 text-black'], ['Mengikuti', $user->following()->count(), 'fa-user-check', '/u/' . $user->id, 'bg-yellow-400 text-black']] as [$text, $number, $icon, $href, $colour])
                <a href="{{ $href }}"
                    class="group relative overflow-hidden border-4 border-black p-4 shadow-[6px_6px_0px_0px_#000] hover:-translate-y-1 transition-transform {{ $colour }}">
                    <span aria-hidden="true"
                        class="absolute -top-8 -right-8 w-28 h-28 rounded-full bg-white/25 transition-transform duration-500 ease-out group-hover:scale-150 group-focus-visible:scale-150 group-active:scale-[2.6]"></span>
                    <span class="flex items-start justify-between"><i
                            class="fa-solid {{ $icon }} text-2xl"></i><span
                            class="relative text-5xl font-black">{{ $number }}</span></span>
                    <span
                        class="inline-block mt-3 px-2 py-1 bg-black text-white text-xs font-black uppercase">{{ $text }}</span>
                </a>
            @endforeach
        </div>

        @if ($invites->isNotEmpty())
            <section id="undangan"
                class="scroll-mt-4 bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000]">
                <h2 class="font-black uppercase text-xl mb-4"><i class="fa-solid fa-envelope-open-text"></i> Undangan Tim
                </h2>
                @foreach ($invites as $work)
                    <div class="flex flex-wrap items-center gap-3 p-3 border-2 border-black mb-3">
                        <div class="flex-1 min-w-0">
                            @if ($work->verified)
                                <a href="{{ $work->url() }}"
                                class="font-black uppercase text-sm hover:underline">{{ $work->title }}</a>@else<span
                                    class="font-black uppercase text-sm">{{ $work->title }}</span>
                            @endif
                            <div class="text-xs font-mono text-gray-500">dari {{ $work->user->name }} •
                                {{ $work->pivot->accepted_at ? 'kamu anggota tim' : 'menunggu jawabanmu' }}</div>
                        </div>
                        <form method="POST" action="/kreator/invites/{{ $work->id }}" class="flex gap-2">
                            @csrf
                            @if (!$work->pivot->accepted_at)
                                <button name="action" value="accept"
                                    class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-emerald-400">Terima</button>
                            @endif
                            <button name="action" value="decline"
                                class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-white">{{ $work->pivot->accepted_at ? 'Keluar tim' : 'Tolak' }}</button>
                        </form>
                    </div>
                @endforeach
            </section>
        @endif

        <section id="pencapaian" class="scroll-mt-4 bg-white border-4 border-black p-6 shadow-[8px_8px_0px_0px_#7c3aed]">
            <h2 class="font-black uppercase text-xl mb-4">🏆 Pencapaian Saya <span
                    class="ml-1 px-2 py-0.5 bg-purple-600 text-white border-2 border-black text-xs">{{ count($unlocked) }}/{{ count(\App\Support\Achievements::LIST) }}</span>
            </h2>
            <ul class="grid grid-cols-3 sm:grid-cols-5 xl:grid-cols-9 gap-3">
                @foreach (\App\Support\Achievements::LIST as $key => [$name, $icon, $coins, , , $how])
                    @php $got = in_array($key, $unlocked, true); @endphp
                    <li title="{{ $how }}"
                        class="border-2 p-2 text-center {{ $got ? 'border-gray-500 bg-white' : 'border-gray-200 bg-gray-50 text-gray-400 opacity-60' }}">
                        <i class="fa-solid {{ $icon }} text-3xl {{ $got ? 'text-red-500' : '' }}"></i>
                        <span class="block mt-2 text-[10px] font-black leading-tight">{{ $name }}</span>
                        <span
                            class="block text-[10px] font-bold {{ $got ? 'text-emerald-600' : '' }}">{{ $got ? '✅ Didapat!' : '+' . $coins . ' 🪙' }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section id="jurnal" class="scroll-mt-4 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-black uppercase text-lg"><i class="fa-solid fa-code-branch text-blue-500"></i> Jurnal
                    Kreator Terkini</h2>
                <button type="button" onclick="document.getElementById('tulis-devlog').showModal()"
                    class="font-black uppercase text-sm underline">+ Post jurnal baru</button>
            </div>
            <div
                class="bg-white border-4 border-black p-5 shadow-[8px_8px_0px_0px_#000] flex items-center gap-5 overflow-x-auto">
                <button type="button" onclick="document.getElementById('tulis-devlog').showModal()"
                    class="shrink-0 text-center">
                    <span
                        class="relative w-20 h-20 rounded-full border-4 border-dashed border-black bg-gray-50 flex items-center justify-center text-3xl text-gray-400">+<span
                            class="absolute bottom-0 right-0 w-5 h-5 rounded-full bg-black text-white text-sm flex items-center justify-center">+</span></span>
                    <span
                        class="inline-block mt-2 px-2 py-0.5 bg-black text-white text-[11px] font-black uppercase">Tulis</span>
                </button>
                @forelse ($stories as $story)
                    <a href="{{ $story->url() }}" class="shrink-0 text-center">
                        <img src="{{ $story->user->avatarUrl() }}" alt=""
                            class="w-20 h-20 rounded-full object-cover border-4 border-black">
                        <span
                            class="block mt-2 max-w-[5rem] truncate text-[11px] font-black uppercase">{{ $story->user->name }}</span>
                    </a>
                @empty
                    <p class="text-xs font-black uppercase italic text-gray-400">Belum ada devlog aktif. Mulai bagikan
                        progresmu!</p>
                @endforelse
            </div>

            <div class="grid gap-8 lg:grid-cols-12 items-start !mt-10">
                <div class="space-y-4 min-w-0 lg:col-span-8">
                    <form action="/kreator/dashboard#jurnal"
                        class="flex border-4 border-black bg-white shadow-[6px_6px_0px_0px_#000]">
                        <input type="hidden" name="kategori" value="{{ $category }}">
                        <input name="q" value="{{ $search }}"
                            placeholder="Cari devlog, koding, riset, atau kreator..." aria-label="Cari devlog"
                            class="flex-1 min-w-0 p-5 font-black uppercase text-base focus:outline-none">
                        <button class="w-14 shrink-0 bg-black text-white" aria-label="Cari"><i
                                class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                    <div class="flex gap-2 overflow-x-auto hide-scrollbar">
                        @foreach (['' => ['Semua Devlog', 'fa-star']] + \App\Models\Devlog::CATEGORIES as $key => [$text, $icon])
                            <a href="{{ '/kreator/dashboard' . ($key ? '?kategori=' . $key : '') . '#jurnal' }}"
                                class="shrink-0 px-4 py-1.5 border-2 border-black font-black text-xs uppercase {{ $category === $key ? 'bg-black text-white' : 'bg-white hover:bg-yellow-200' }}"><i
                                    class="fa-solid {{ $icon }}"></i> {{ $text }}</a>
                        @endforeach
                    </div>

                    @forelse ($devlogs as $log)
                        <article id="devlog-{{ $log->id }}"
                            class="bg-white border-4 border-black p-4 shadow-[6px_6px_0px_0px_#000] space-y-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <img src="{{ $log->user->avatarUrl() }}" alt=""
                                    class="w-10 h-10 rounded-full object-cover border-2 border-black">
                                <div class="flex-1 min-w-0">
                                    <a href="/u/{{ $log->user_id }}"
                                        class="font-black uppercase text-sm hover:underline">{{ $log->user->name }}</a>
                                    <div class="text-[11px] font-mono text-gray-500">
                                        {{ $log->created_at->locale('id')->diffForHumans() }}</div>
                                </div>
                                <span
                                    class="px-2 py-0.5 border-2 border-black text-[11px] font-black uppercase bg-yellow-200">{{ \App\Models\Devlog::CATEGORIES[$log->category][0] ?? $log->category }}</span>
                            </div>
                            <p class="text-sm whitespace-pre-line break-words">{{ $log->body }}</p>
                            @if ($log->project && $log->project->verified)
                                <a href="{{ $log->project->url() }}"
                                    class="inline-block px-2 py-1 border-2 border-black text-xs font-black uppercase"><i
                                        class="fa-solid fa-layer-group"></i> {{ $log->project->title }}</a>
                            @endif
                            <div class="flex flex-wrap items-center gap-3">
                                @if ($log->user_id === $user->id || $user->can('admin'))
                                    <form method="POST" action="/kreator/devlogs/{{ $log->id }}"
                                        onsubmit="return confirm('Hapus devlog ini?')">@csrf @method('DELETE')<button
                                            class="px-3 py-1 border-2 border-black font-black text-xs uppercase bg-red-500 text-white">Hapus</button>
                                    </form>
                                @endif
                                @if ($log->user_id !== $user->id)
                                    @include('partials.report', [
                                        'action' => '/kreator/devlogs/' . $log->id . '/report',
                                    ])
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="!mt-8 border-4 border-dashed border-gray-400 bg-white px-6 py-20 text-center">
                            <i class="fa-solid fa-code text-5xl text-gray-300"></i>
                            <h3 class="mt-3 font-black uppercase text-xl text-gray-500">Belum ada devlog</h3>
                            <p class="text-sm font-bold text-gray-400">
                                {{ $search !== '' || $category !== '' ? 'Tidak ada yang cocok dengan pencarianmu.' : 'Jadilah yang pertama membagikan progres koding atau riset terbarumu!' }}
                            </p>
                            <button type="button" onclick="document.getElementById('tulis-devlog').showModal()"
                                class="mt-4 px-6 py-3 bg-black text-white font-black text-xs uppercase"><i
                                    class="fa-solid fa-circle-plus"></i> Tulis Devlog (+{{ \App\Models\Devlog::XP }}
                                XP)</button>
                        </div>
                    @endforelse
                    {{ $devlogs->links() }}
                    @if (request()->query('devlog'))
                        <a href="/kreator/dashboard#jurnal"
                            class="inline-block font-black uppercase text-xs underline">Lihat semua devlog</a>
                    @endif
                    <div class="!mt-10 border-t-4 border-black"></div>
                </div>
                <aside class="lg:col-span-4 bg-white border-4 border-black p-5 shadow-[6px_6px_0px_0px_#000]">
                    <h3 class="font-black uppercase border-b-2 border-black pb-3 mb-3"><i
                            class="fa-solid fa-shield-halved text-blue-500"></i> Panduan Devlog &amp; Jurnal</h3>
                    <ul class="space-y-2 text-xs font-bold">
                        <li class="flex gap-2"><i class="fa-solid fa-check text-emerald-600 mt-1"></i> Bagikan progres
                            koding, arsitektur, dan cara memecahkan masalah.</li>
                        <li class="flex gap-2"><i class="fa-solid fa-check text-emerald-600 mt-1"></i> Kaitkan postingan
                            dengan portofolio karyamu.</li>
                        <li class="flex gap-2"><i class="fa-solid fa-check text-emerald-600 mt-1"></i>
                            +{{ \App\Models\Devlog::XP }} XP per devlog, maksimal {{ \App\Models\Devlog::DAILY_CAP }}
                            devlog per hari yang dihitung.</li>
                        <li class="flex gap-2 text-red-600"><i class="fa-solid fa-ban mt-1"></i> Dilarang keras menawarkan
                            jasa curang.</li>
                        <li class="flex gap-2 text-red-600"><i class="fa-solid fa-ban mt-1"></i> Dilarang spam, SARA, dan
                            konten di luar karya.</li>
                    </ul>
                </aside>
            </div>
        </section>

        <dialog id="tulis-devlog"
            class="w-[min(36rem,92vw)] border-4 border-black p-0 shadow-[8px_8px_0px_0px_#000] backdrop:bg-black/60">
            <form method="POST" action="/kreator/devlogs" class="p-5 space-y-4">
                @csrf
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-black uppercase text-xl">Tulis Devlog</h2><button type="button"
                        onclick="this.closest('dialog').close()" aria-label="Tutup"
                        class="w-9 h-9 border-2 border-black font-black">✕</button>
                </div>
                @if ($errors->devlog->any())
                    <div class="bg-red-500 text-white border-4 border-black p-3 font-bold text-sm">
                        {{ $errors->devlog->first() }}</div>
                @endif
                <label class="block font-black uppercase text-xs">Kategori
                    <select name="category" class="mt-1 w-full bg-gray-50 border-4 border-black p-3 font-bold">
                        @foreach (\App\Models\Devlog::CATEGORIES as $key => [$text])
                            <option value="{{ $key }}" @selected(old('category') === $key)>{{ $text }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block font-black uppercase text-xs">Apa progresmu?
                    <textarea name="body" rows="5" maxlength="2000" required
                        class="mt-1 w-full bg-gray-50 border-4 border-black p-3 font-bold">{{ old('body') }}</textarea>
                </label>
                <label class="block font-black uppercase text-xs">Kaitkan karya (opsional)
                    <select name="project_id" class="mt-1 w-full bg-gray-50 border-4 border-black p-3 font-bold">
                        <option value="">-</option>
                        @foreach ($projects->where('verified', true) as $p)
                            <option value="{{ $p->id }}" @selected((int) old('project_id') === $p->id)>{{ $p->title }}</option>
                        @endforeach
                    </select></label>
                <button class="w-full px-5 py-3 bg-black text-white font-black uppercase border-4 border-black">Terbitkan
                    (+{{ \App\Models\Devlog::XP }} XP)</button>
            </form>
        </dialog>
        @if ($errors->devlog->any())
            <script>
                document.getElementById('tulis-devlog').showModal()
            </script>
        @endif

    </div>
@endsection
