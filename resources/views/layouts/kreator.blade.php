@extends('layouts.app')
@section('body', 'bg-gray-50 max-lg:!overflow-x-clip lg:h-screen lg:overflow-hidden')
@section('main', 'lg:min-h-0 lg:flex')
@section('topbar')
    @include('partials.kreator-top')
@endsection
@section('footer')
    <!-- footer ada di dalam area gulir -->
@endsection
@section('content')
    @php
        $here = '/' . request()->path();
        // Each button has its own hover colour. Written out in full so Tailwind can see the classes.
        $menu = [
            ['Dashboard', 'fa-bolt', '/kreator/dashboard', 'hover:bg-yellow-300'],
            ['Leaderboard', 'fa-ranking-star', '/leaderboard', 'hover:bg-orange-300'],
            ['Karya Saya', 'fa-folder-open', '/kreator/my-projects', 'hover:bg-pink-400'],
            ['Upload Karya', 'fa-cloud-arrow-up', '/kreator/projects/create', 'hover:bg-blue-400'],
            ['Cari Lowongan', 'fa-briefcase', '/kreator/jobs', 'hover:bg-lime-300'],
            ['Jasa & Wirausaha', 'fa-store', '/kreator/services', 'hover:bg-amber-300'],
            ['Galeri Foto', 'fa-images', '/kreator/gallery', 'hover:bg-teal-300'],
            ['Rewards & Poin', 'fa-gift', '/kreator/rewards', 'hover:bg-violet-400'],
            ['Profil Saya', 'fa-id-badge', '/kreator/profile', 'hover:bg-sky-300'],
            ['Password & Email', 'fa-key', '/kreator/account', 'hover:bg-rose-300'],
        ];
        if (auth()->user()->can('admin')) {
            $menu[] = ['Key Hub', 'fa-user-shield', '/admin', 'hover:bg-yellow-300'];
        }
        $member = auth()->user();
        $plain = $here === '/kreator/profile';
    @endphp
    <aside
        class="min-w-0 px-4 pt-6 lg:z-30 lg:w-72 lg:shrink-0 lg:flex lg:flex-col lg:min-h-0 lg:relative lg:p-0 lg:bg-white lg:border-r-4 lg:border-black">
        <div id="menu-gulir"
            class="{{ $plain ? '' : 'hide-scrollbar' }} min-h-0 lg:flex-1 lg:overflow-y-auto lg:px-6 lg:pt-[58px] lg:pb-4">
            <a href="/kreator/rewards"
                class="hidden lg:flex items-center gap-3 bg-black text-white p-4 pr-5 mb-8 shadow-[4px_4px_0px_0px_#000] hover:-translate-y-0.5 transition-transform">
                <span
                    class="w-11 h-11 shrink-0 rounded-full bg-[#FFCC00] border-2 border-white flex items-center justify-center text-2xl"
                    aria-hidden="true">{{ $member->levelIcon() }}</span>
                <span class="min-w-0 flex-1">
                    <span class="flex justify-between gap-2 text-xs font-black uppercase"><span
                            class="text-[#FFCC00]">Lv.{{ $member->level() }}</span><span
                            class="text-gray-400">{{ $member->levelTitle() }}</span></span>
                    <span class="block font-black"><i class="fa-solid fa-coins text-[#FFCC00]"></i>
                        {{ number_format($member->coins(), 0, ',', '.') }} <span
                            class="text-[10px] font-mono text-gray-400">COINS</span></span>
                </span>
            </a>
            <p class="hidden lg:block px-2 mb-[19px] text-[11px] font-black uppercase tracking-widest text-gray-400">
                Navigasi utama</p>
            <nav aria-label="Menu kreator"
                class="flex lg:flex-col gap-3 overflow-x-auto lg:overflow-visible hide-scrollbar p-1 lg:p-0">
                @foreach ($menu as [$text, $icon, $href, $hover])
                    <a href="{{ $href }}" @if ($here === $href) aria-current="page" @endif
                        class="shrink-0 flex items-center gap-5 px-5 py-3 min-h-[56px] border-2 border-black font-black uppercase text-sm transition-all duration-150 {{ $here === $href ? 'bg-black text-white' : 'bg-white text-black shadow-[4px_4px_0px_0px_#000] hover:-translate-y-0.5 hover:shadow-[6px_6px_0px_0px_#000] ' . $hover }}">
                        <i
                            class="fa-solid {{ $icon }} w-6 text-center text-base"></i><span>{{ $text }}</span>
                    </a>
                @endforeach
                <form method="POST" action="/logout" class="shrink-0 lg:hidden">@csrf<button
                        class="h-full flex items-center gap-3 px-4 py-3 border-4 border-black font-black uppercase text-sm bg-red-600 text-white"><i
                            class="fa-solid fa-power-off"></i> Keluar</button></form>
            </nav>
        </div>
        <form method="POST" action="/logout" class="hidden lg:block px-6 py-[22px] border-t-4 border-black">@csrf<button
                class="w-full flex items-center justify-center gap-3 h-12 border-2 border-black font-black uppercase text-sm bg-red-600 text-white shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all"><i
                    class="fa-solid fa-power-off"></i> Keluar</button></form>
        @unless ($plain)
            <span id="garis-menu" aria-hidden="true"
                class="hidden lg:block absolute right-0 top-0 w-[6px] rounded-full bg-black cursor-grab touch-none"
                style="height:0"></span>
        @endunless
    </aside>
    <div id="area-gulir" tabindex="-1" class="min-w-0 lg:flex-1 lg:flex lg:flex-col lg:overflow-y-auto focus:outline-none">
        <div class="w-full mx-auto lg:grow lg:shrink-0 @yield('wrap', 'max-w-[1600px] px-4 sm:px-8 pt-8 pb-16')">
            @yield('page')
        </div>
        @include('partials.footer', ['gap' => ''])
    </div>
    <script>
        // Garis gulir sidebar: panjangnya 27% dari tinggi menu, bisa ditarik.
        (function() {
            const box = document.getElementById('menu-gulir');
            const line = document.getElementById('garis-menu');
            if (!line) return;
            const hidden = () => box.scrollHeight - box.clientHeight;
            const travel = () => box.clientHeight - line.offsetHeight;
            const draw = () => {
                line.style.visibility = hidden() > 1 ? '' : 'hidden';
                line.style.height = Math.max(40, Math.round(box.clientHeight * 0.27)) + 'px';
                line.style.transform = 'translateY(' + (hidden() > 1 ? (box.scrollTop / hidden()) * travel() : 0) +
                    'px)';
            };
            let from = null;
            line.addEventListener('pointerdown', (e) => {
                from = [e.clientY, box.scrollTop];
                line.setPointerCapture(e.pointerId);
                e.preventDefault();
            });
            line.addEventListener('pointermove', (e) => {
                if (from) box.scrollTop = from[1] + ((e.clientY - from[0]) * hidden()) / travel();
            });
            line.addEventListener('pointerup', () => {
                from = null;
            });
            line.addEventListener('pointercancel', () => {
                from = null;
            });
            box.addEventListener('scroll', draw, {
                passive: true
            });
            new ResizeObserver(draw).observe(box);
        })();
        // Supaya tombol panah dan spasi langsung menggulir halaman.
        if (matchMedia('(min-width: 1024px)').matches && document.activeElement === document.body) {
            document.getElementById('area-gulir').focus({
                preventScroll: true
            });
        }
    </script>
@endsection
