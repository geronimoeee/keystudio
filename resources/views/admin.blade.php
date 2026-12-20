@extends('layouts.hub', ['title' => 'Key Hub - Key Studio', 'active' => $tab])
@section('hub')
    <div class="flex flex-wrap items-end justify-between gap-4 border-b-8 border-black pb-4">
        <div>
            <h1 class="text-3xl md:text-5xl font-black font-display uppercase">
                {{ ['ringkasan' => 'Halo, ' . auth()->user()->name, 'karya' => 'Karya', 'jasa' => 'Jasa', 'laporan' => 'Laporan Masuk', 'ulasan' => 'Ulasan', 'lowongan' => 'Lowongan', 'pengguna' => 'Pengguna'][$tab] }}
            </h1>
            <p class="text-xs font-bold uppercase text-gray-500">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
        </div>
        @if (in_array($tab, ['karya', 'jasa', 'pengguna']))
            <form class="flex gap-2">
                <input type="hidden" name="tab" value="{{ $tab }}"><input type="hidden" name="status"
                    value="{{ $status }}">
                <input name="q" value="{{ $search }}" placeholder="Cari..." aria-label="Cari"
                    class="border-4 border-black p-2 font-bold w-48 bg-white">
                <button class="px-4 border-4 border-black font-black text-xs uppercase bg-[#FFD600]">Cari</button>
            </form>
        @endif
    </div>

    @if ($tab === 'ringkasan')
        <div class="grid grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($stats as [$label, $value, $icon, $colour, $href])
                <a href="{{ $href }}"
                    class="border-4 border-black p-4 shadow-[6px_6px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all {{ $colour }}">
                    <div class="flex items-center justify-between"><span
                            class="text-[11px] font-black uppercase">{{ $label }}</span><i
                            class="fa-solid {{ $icon }}"></i></div>
                    <div class="text-4xl font-black mt-2">{{ number_format($value, 0, ',', '.') }}</div>
                </a>
            @endforeach
        </div>

        <div class="flex flex-wrap gap-3">
            @foreach (['/kreator/projects/create' => ['Unggah karya', 'fa-upload', 'hover:bg-blue-400'], '/admin/content/articles' => ['Tulis artikel', 'fa-pen-nib', 'hover:bg-orange-300'], '/admin/content/events' => ['Buat event', 'fa-calendar-plus', 'hover:bg-teal-300'], '/admin/content/rewards' => ['Tambah hadiah', 'fa-gift', 'hover:bg-violet-400'], '/' => ['Lihat situs', 'fa-arrow-up-right-from-square', 'hover:bg-yellow-300']] as $href => [$text, $icon, $hover])
                <a href="{{ $href }}"
                    class="px-4 py-2 border-4 border-black bg-white {{ $hover }} font-black text-xs uppercase shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all"><i
                        class="fa-solid {{ $icon }} mr-1"></i> {{ $text }}</a>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)] items-start">
            <div class="space-y-6 min-w-0">
                <div class="space-y-3">
                    <h2 class="font-black uppercase text-lg">Perlu tindakan ({{ $queue->count() }})</h2>
                    @forelse ($queue as $item)
                        @include('partials.admin-item', ['item' => $item])
                    @empty
                        <p
                            class="border-4 border-dashed border-gray-300 bg-white p-8 text-center font-black uppercase text-sm text-gray-400">
                            Semua sudah beres.</p>
                    @endforelse
                </div>
                @if ($reports->isNotEmpty())
                    <div class="space-y-3">
                        <h2 class="font-black uppercase text-lg">Laporan Masuk ({{ $reports->total() }})</h2>
                        @include('partials.admin-reports')
                        <a href="/admin?tab=laporan" class="text-xs font-black uppercase underline">Semua laporan</a>
                    </div>
                @endif
            </div>
            <div class="bg-white border-4 border-black p-5 shadow-[8px_8px_0px_0px_#000]">
                <h2 class="font-black uppercase text-lg mb-3">Aktivitas terbaru</h2>
                <ul class="space-y-3">
                    @forelse ($activity as [$icon, $text, $href, $at])
                        <li class="flex gap-3">
                            <span
                                class="w-8 h-8 shrink-0 border-2 border-black bg-[#FFD600] flex items-center justify-center"><i
                                    class="fa-solid {{ $icon }} text-xs"></i></span>
                            <div class="min-w-0"><a href="{{ $href }}"
                                    class="block text-sm font-bold hover:underline break-words">{{ $text }}</a><span
                                    class="text-[11px] font-mono text-gray-500">{{ $at->locale('id')->diffForHumans() }}</span>
                            </div>
                        </li>
                    @empty
                        <li class="font-bold text-sm text-gray-400">Belum ada aktivitas.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    @endif

    @if ($tab === 'karya' || $tab === 'jasa')
        <div class="flex flex-wrap gap-2">
            @foreach (['' => 'Semua', 'pending' => 'Menunggu', 'edited' => 'Diedit', 'published' => 'Tayang', 'rejected' => 'Ditolak'] as $key => $text)
                <a href="{{ '/admin?' . http_build_query(array_filter(['tab' => $tab, 'status' => $key, 'q' => $search])) }}"
                    class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase {{ $status === $key ? 'bg-black text-white' : 'bg-white' }}">{{ $text }}</a>
            @endforeach
        </div>
        <div class="space-y-3">
            @forelse ($items as $item)
                @include('partials.admin-item', ['item' => $item])
            @empty
                <p
                    class="border-4 border-dashed border-gray-300 bg-white p-8 text-center font-black uppercase text-sm text-gray-400">
                    Tidak ada data.</p>
            @endforelse
        </div>
        {{ $items->links() }}
    @endif

    @if ($tab === 'laporan')
        @if ($reports->isEmpty())
            <p
                class="border-4 border-dashed border-gray-300 bg-white p-8 text-center font-black uppercase text-sm text-gray-400">
                Tidak ada laporan.</p>
        @else
            <div class="space-y-3">@include('partials.admin-reports')</div>
            {{ $reports->links() }}
        @endif
    @endif

    @if ($tab === 'ulasan')
        @foreach ([['Ulasan karya', $reviews, '/admin/reviews/', 'project'], ['Ulasan jasa', $serviceReviews, '/admin/service-reviews/', 'service']] as [$title, $list, $action, $on])
            <div class="space-y-3">
                <h2 class="font-black uppercase text-lg">{{ $title }} ({{ $list->total() }})</h2>
                @forelse ($list as $r)
                    <div class="bg-white border-4 border-black p-4 flex flex-wrap items-center gap-3">
                        <div class="flex-1 min-w-[200px]">
                            <div class="text-xs font-black uppercase">{{ $r->user->name }} → <a
                                    href="{{ $r->$on->url() }}" class="underline">{{ $r->$on->title }}</a></div>
                            <div class="text-amber-500 text-xs">{{ str_repeat('★', $r->rating) }}</div>
                            <p class="text-sm break-words">{{ $r->body }}</p>
                        </div>
                        <form method="POST" action="{{ $action }}{{ $r->id }}"
                            onsubmit="return confirm('Hapus ulasan ini?')">@csrf @method('DELETE')<button
                                class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-red-500 text-white">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p
                        class="border-4 border-dashed border-gray-300 bg-white p-8 text-center font-black uppercase text-sm text-gray-400">
                        Belum ada ulasan.</p>
                @endforelse
                {{ $list->links() }}
            </div>
        @endforeach
    @endif

    @if ($tab === 'lowongan')
        <div class="space-y-3">
            @forelse ($vacancies as $v)
                <div class="bg-white border-4 border-black p-4 flex flex-wrap items-center gap-3">
                    <div class="flex-1 min-w-[200px]"><a href="{{ $v->url() }}"
                            class="font-black uppercase text-sm hover:underline">{{ $v->title }}</a>
                        <div class="text-xs font-mono text-gray-500">{{ $v->user->name }} •
                            {{ $v->created_at->locale('id')->diffForHumans() }}</div>
                        <p class="text-sm break-words">{{ \Illuminate\Support\Str::limit($v->description, 160) }}</p>
                    </div>
                    <form method="POST" action="/kreator/jobs/{{ $v->id }}"
                        onsubmit="return confirm('Hapus lowongan ini?')">@csrf @method('DELETE')<button
                            class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-red-500 text-white">Hapus</button>
                    </form>
                </div>
            @empty
                <p
                    class="border-4 border-dashed border-gray-300 bg-white p-8 text-center font-black uppercase text-sm text-gray-400">
                    Belum ada lowongan.</p>
            @endforelse
        </div>
        {{ $vacancies->links() }}
    @endif

    @if ($tab === 'pengguna')
        <div class="bg-white border-4 border-black shadow-[8px_8px_0px_0px_#000] overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-black text-white text-[11px] uppercase text-left">
                    <tr>
                        <th class="p-3">Pengguna</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Level</th>
                        <th class="p-3">Karya</th>
                        <th class="p-3">Jasa</th>
                        <th class="p-3">Bergabung</th>
                        <th class="p-3"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr class="border-t-2 border-black">
                            <td class="p-3">
                                <div class="flex items-center gap-2"><img src="{{ $u->avatarUrl() }}" alt=""
                                        class="w-9 h-9 rounded-full object-cover border-2 border-black">
                                    <div><a href="/u/{{ $u->id }}"
                                            class="font-black uppercase hover:underline whitespace-nowrap">{{ $u->name }}</a>
                                        <div class="text-[11px] font-bold text-gray-500">{{ $u->roleLabel() }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3 font-mono text-xs">{{ $u->email }}</td>
                            <td class="p-3 whitespace-nowrap"><span class="font-black">{{ $u->level() }}</span> <span
                                    class="text-xs text-gray-500">{{ $u->xp() }} XP</span></td>
                            <td class="p-3 font-bold">{{ $u->projects_count }}</td>
                            <td class="p-3 font-bold">{{ $u->services_count }}</td>
                            <td class="p-3 text-xs whitespace-nowrap">
                                {{ $u->created_at->locale('id')->translatedFormat('d M Y') }}</td>
                            <td class="p-3 text-right">
                                @if (!$u->is(auth()->user()))
                                    <form method="POST" action="/admin/users/{{ $u->id }}"
                                        onsubmit="return confirm(event.submitter && event.submitter.name === 'ban' ? 'Hapus pengguna dan blokir emailnya?' : 'Hapus pengguna beserta semua karyanya?')"
                                        class="flex justify-end gap-1">@csrf @method('DELETE')<button
                                            class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-red-500 text-white">Hapus</button><button
                                            name="ban" value="1"
                                            class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-black text-white whitespace-nowrap">Blokir</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center font-black uppercase text-gray-400">Tidak ada
                                pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    @endif
@endsection
