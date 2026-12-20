@extends('layouts.kreator', ['title' => 'Karya Saya - Key Studio'])
@section('page')
    <div class="flex flex-wrap items-end justify-between gap-4 pb-8 border-b-4 border-black">
        <div>
            <h1 class="text-5xl sm:text-[58px] font-black italic uppercase tracking-tight">Karya <span
                    class="inline-block bg-blue-400 text-white px-3 -rotate-2 shadow-[4px_4px_0px_0px_#000]">Saya</span></h1>
            <div class="mt-5 border-l-4 border-yellow-400 pl-4">
                <p class="font-bold text-sm text-gray-600">Kelola portofolio digitalmu.</p>
                <p class="mt-2 inline-block bg-black text-white text-[11px] font-black uppercase px-2 py-0.5">Total:
                    {{ $total }} project</p>
            </div>
        </div>
        <a href="/kreator/projects/create"
            class="px-8 py-[18px] bg-lime-400 border-4 border-black text-xl font-black uppercase shadow-[6px_6px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all"><i
                class="fa-solid fa-cloud-arrow-up mr-2"></i> Upload Baru</a>
    </div>
    <form method="GET" action="/kreator/my-projects"
        class="my-8 bg-white border-4 border-black p-4 shadow-[8px_8px_0px_0px_#000] flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            @foreach (['' => ['Semua', null], 'owner' => ['Owner', 'fa-crown'], 'member' => ['Member', 'fa-users']] as $key => [$label, $icon])
                <a href="{{ request()->fullUrlWithQuery(['peran' => $key ?: null, 'page' => null]) }}"
                    class="px-6 py-3 border-2 border-black font-black text-xs uppercase {{ $role === $key ? 'bg-black text-white' : 'bg-white hover:bg-yellow-200' }}">
                    @if ($icon)
                        <i class="fa-solid {{ $icon }} mr-1"></i>
                    @endif {{ $label }}
                </a>
            @endforeach
        </div>
        <div class="flex flex-wrap gap-2">
            @if ($role)
                <input type="hidden" name="peran" value="{{ $role }}">
            @endif
            <label class="relative"><span class="sr-only">Cari judul</span><input name="q" value="{{ $search }}"
                    placeholder="CARI JUDUL..."
                    class="w-[280px] max-w-full border-2 border-black py-3 pl-3 pr-9 text-xs font-bold"><button
                    class="absolute right-3 top-3 text-gray-500" aria-label="Cari"><i
                        class="fa-solid fa-magnifying-glass"></i></button></label>
            <label><span class="sr-only">Status</span><select name="status" onchange="this.form.submit()"
                    class="w-[132px] border-2 border-black py-3 px-3 text-xs font-black uppercase">
                    @foreach (['' => 'Status', 'live' => 'Live', 'menunggu' => 'Menunggu', 'ditolak' => 'Ditolak', 'draft' => 'Draft'] as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select></label>
        </div>
    </form>
    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-8 pb-8 border-b-4 border-black">
        @forelse ($projects as $p)
            @php
                $mine = $p->user_id === auth()->id();
                $locked = $p->lockedFor(auth()->user());
                [$label, $colour] = $p->status();
                $team = count($p->team());
            @endphp
            <article class="bg-white border-4 border-black shadow-[8px_8px_0px_0px_#000] flex flex-col"
                x-data="{ log: false }">
                <div
                    class="bg-yellow-400 border-b-4 border-black p-3 flex items-center gap-2 text-[10px] font-black uppercase">
                    <span class="bg-black text-white px-2 py-0.5"><i
                            class="fa-solid {{ $mine ? 'fa-crown text-yellow-400' : 'fa-users' }} mr-1"></i>{{ $mine ? 'Owner' : 'Member' }}</span>
                    <span
                        class="bg-white border border-black px-2 py-0.5 truncate">{{ $p->category ?: 'Belum dipilih' }}</span>
                    <span class="ml-auto border-2 border-black px-2 py-0.5 {{ $colour }}">{{ $label }}</span>
                </div>
                <div class="relative h-48 border-b-4 border-black bg-gray-100">
                    <img src="{{ $p->thumbUrl() }}" alt="" class="w-full h-full object-cover">
                    @if ($p->verified)
                        <span
                            class="absolute bottom-2 right-2 bg-black text-white text-[10px] font-black uppercase px-2 py-0.5"><i
                                class="fa-solid fa-globe mr-1"></i>Public</span>
                    @endif
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <h2 class="font-black text-base uppercase leading-tight line-clamp-2 min-h-[40px]">{{ $p->title }}
                    </h2>
                    <p class="mt-8 py-2.5 border-y border-gray-200 text-[11px] font-bold text-gray-500 flex gap-4"><span><i
                                class="fa-solid fa-eye text-blue-400 mr-1"></i>{{ $p->views }} Views</span><span><i
                                class="fa-solid fa-heart text-pink-400 mr-1"></i>{{ $p->likes_count }} Likes</span></p>
                    <p class="mt-3 text-[11px] font-bold italic text-gray-400"><i
                            class="fa-solid fa-user mr-1"></i>{{ $team ? 'Tim: ' . ($team + 1) . ' orang' : 'Proyek Individu' }}
                    </p>
                    <p
                        class="mt-4 pl-3 border-l-2 border-gray-300 text-xs leading-5 text-gray-600 line-clamp-2 min-h-[40px]">
                        {{ $p->summary }}</p>
                    @if ($p->review_note)
                        <p class="mt-3 text-xs font-bold text-red-600">Ditolak: {{ $p->review_note }}</p>
                    @endif
                    <div class="mt-auto pt-5">
                        @if ($mine)
                            <button type="button" @click="log = ! log"
                                class="w-full py-3 border-2 border-black bg-yellow-100 text-yellow-800 text-[11px] font-black uppercase"><i
                                    class="fa-solid fa-envelope-open-text mr-1"></i> Riwayat Review Key</button>
                            <ul x-show="log" x-cloak class="mt-3 text-[11px] font-bold space-y-1">
                                @forelse (array_reverse($p->review_log ?? []) as $entry)
                                    <li class="border-l-4 border-black pl-2">
                                        {{ \Illuminate\Support\Carbon::parse($entry['at'])->translatedFormat('d M Y H:i') }}:
                                        {{ $entry['action'] }}@if ($entry['note'])
                                            — {{ $entry['note'] }}
                                        @endif
                                    </li>
                                @empty
                                    <li class="text-gray-500">Belum ada catatan review.</li>
                                @endforelse
                            </ul>
                        @endif
                        <a href="{{ $p->url() }}"
                            class="mt-5 block text-center py-3 bg-black text-white border-2 border-black text-[11px] font-black uppercase hover:bg-blue-600">Lihat
                            Karya <i class="fa-solid fa-arrow-up-right-from-square ml-1"></i></a>
                        @if ($mine)
                            <div class="mt-3 grid grid-cols-2 gap-3 text-[11px] font-black uppercase text-center">
                                @if ($locked)
                                    <span class="py-2 border-2 border-gray-200 bg-gray-50 text-gray-400 cursor-not-allowed"
                                        title="Karya terverifikasi dikunci"><i class="fa-solid fa-lock mr-1"></i>Edit</span>
                                @else
                                    <a href="/kreator/projects/{{ $p->id }}/edit"
                                        class="py-2 border-2 border-black bg-yellow-300"><i
                                            class="fa-solid fa-pen mr-1"></i>Edit</a>
                                @endif
                                <form method="POST" action="/kreator/projects/{{ $p->id }}"
                                    onsubmit="return confirm('{{ $locked ? 'Karya ini sudah tayang. Hapus permanen beserta like dan ulasannya?' : 'Hapus karya ini?' }}')">
                                    @csrf @method('DELETE')<button
                                        class="w-full py-2 border-2 border-black bg-red-500 text-white font-black uppercase"><i
                                            class="fa-solid fa-trash mr-1"></i>Hapus</button></form>
                            </div>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <p
                class="col-span-full border-4 border-dashed border-gray-300 p-10 text-center font-black uppercase text-gray-500">
                Belum ada karya.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $projects->links() }}</div>
@endsection
