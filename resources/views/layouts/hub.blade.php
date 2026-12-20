@extends('layouts.app')
@section('content')
    @php
        $badge = [
            'karya' => \App\Models\Project::needsOwner()->count(),
            'jasa' => \App\Models\Service::needsOwner()->count(),
            'laporan' => \App\Models\Report::count(),
        ];
        $menu = [
            'Moderasi' => [
                'ringkasan' => ['Ringkasan', 'fa-gauge-high', '/admin', 'hover:bg-yellow-300'],
                'karya' => ['Karya', 'fa-layer-group', '/admin?tab=karya', 'hover:bg-pink-400'],
                'jasa' => ['Jasa', 'fa-briefcase', '/admin?tab=jasa', 'hover:bg-amber-300'],
                'laporan' => ['Laporan', 'fa-flag', '/admin?tab=laporan', 'hover:bg-rose-400'],
                'ulasan' => ['Ulasan', 'fa-comments', '/admin?tab=ulasan', 'hover:bg-blue-400'],
                'lowongan' => ['Lowongan', 'fa-bullhorn', '/admin?tab=lowongan', 'hover:bg-lime-300'],
                'pengguna' => ['Pengguna', 'fa-users', '/admin?tab=pengguna', 'hover:bg-sky-300'],
            ],
            'Konten' => [
                'articles' => ['Artikel', 'fa-newspaper', '/admin/content/articles', 'hover:bg-orange-300'],
                'events' => ['Event', 'fa-calendar-days', '/admin/content/events', 'hover:bg-teal-300'],
                'rewards' => ['Hadiah', 'fa-gift', '/admin/content/rewards', 'hover:bg-violet-400'],
            ],
        ];
    @endphp
    <div
        class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-[minmax(0,1fr)] gap-6 lg:grid-cols-[230px_minmax(0,1fr)] items-start">
        <aside class="bg-black text-white border-4 border-black shadow-[8px_8px_0px_0px_#FFD600] lg:sticky lg:top-28">
            <div class="p-4 border-b-4 border-[#FFD600]">
                <div class="font-display font-black text-2xl uppercase leading-none">Key Hub</div>
                <div class="text-[11px] font-bold uppercase text-gray-400 mt-1">Ruang pemilik</div>
            </div>
            <nav aria-label="Menu Key Hub" class="p-2 flex lg:block gap-2 overflow-x-auto hide-scrollbar">
                @foreach ($menu as $group => $links)
                    <div
                        class="hidden lg:block px-3 pt-3 pb-1 text-[10px] font-black uppercase tracking-widest text-gray-500">
                        {{ $group }}</div>
                    @foreach ($links as $key => [$text, $icon, $href, $hover])
                        <a href="{{ $href }}" @if ($active === $key) aria-current="page" @endif
                            class="shrink-0 flex items-center gap-3 px-3 py-2 text-sm font-black uppercase border-2 {{ $active === $key ? 'bg-[#FFD600] text-black border-[#FFD600]' : 'border-transparent hover:text-black hover:border-black transition-colors ' . $hover }}">
                            <i class="fa-solid {{ $icon }} w-4 text-center"></i><span
                                class="flex-1">{{ $text }}</span>
                            @if ($badge[$key] ?? 0)
                                <span class="bg-rose-500 text-white text-[11px] px-1.5">{{ $badge[$key] }}</span>
                            @endif
                        </a>
                    @endforeach
                @endforeach
            </nav>
        </aside>
        <div class="space-y-6 min-w-0">
            @if ($errors->any())
                <div class="bg-red-500 text-white border-4 border-black p-3 font-bold text-sm">{{ $errors->first() }}</div>
            @endif
            @yield('hub')
        </div>
    </div>
@endsection
