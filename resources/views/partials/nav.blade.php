<div class="bg-tech"></div>
<div class="fixed bottom-0 left-0 h-24 z-[50] pointer-events-none animate-walk-screen w-auto opacity-100">
<img src="/images/animwalk.gif" 
alt="Key Animation" 
class="h-full w-auto object-contain drop-shadow-md"
onerror="this.style.display='none'"> 
</div>
<nav x-data="{ mobileMenu: false, logoError: false }" 
@keydown.escape.window="mobileMenu = false"
class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b-4 border-black transition-all">
<div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
<a href="/" class="flex items-center gap-3 group hover:animate-pop">
<div class="w-12 h-12 bg-black border-2 border-black flex items-center justify-center shadow-hard-sm group-hover:bg-z-blue transition-colors relative overflow-hidden">
<img x-show="!logoError" 
src="/images/keystudio.svg" 
x-on:error="logoError = true"
class="w-8 h-8 object-contain relative z-10" 
alt="Logo">
<div x-show="logoError" class="absolute inset-0 flex items-center justify-center bg-black text-white font-black text-xl z-0" x-cloak>
KS
</div>
</div>
<div class="flex flex-col">
<span class="font-display font-black text-2xl leading-none italic">KEY STUDIO</span>
<span class="font-sans text-[10px] font-bold bg-z-yellow text-black px-2 py-0.5 w-max border border-black rounded-sm shadow-sm">CREATIVE HUB</span>
</div>
</a>
<div class="hidden xl:flex items-center gap-1.5">
<button @click="$dispatch('open-search')" class="font-bold text-xs xl:text-sm uppercase tracking-wider px-2 xl:px-3 py-1.5 xl:py-2 rounded-md transition-all border-2 border-transparent flex items-center gap-1 hover:bg-gray-100 text-gray-500 hover:text-black mr-2" title="Pencarian Global (Ctrl+K)">
<i class="fa-solid fa-magnifying-glass"></i> <span class="hidden 2xl:inline">Search</span> <span class="bg-gray-200 text-gray-600 px-1 py-0.5 rounded text-[9px] border border-gray-300 ml-1">Ctrl+K</span>
</button>
<a href="/" class="font-bold text-xs xl:text-sm uppercase tracking-wider px-2 xl:px-3 py-1.5 xl:py-2 rounded-md transition-all border-2 border-transparent flex items-center gap-1 {{ request()->is('/') ? 'bg-z-yellow border-black shadow-hard-sm' : 'hover:bg-gray-100' }}"><i class="fa-solid fa-house"></i> Home</a>
<div x-data="{ open: false }" class="relative" @click.outside="open = false" @mouseenter="open = true" @mouseleave="open = false">
<button @click="open = !open" class="font-bold text-xs xl:text-sm uppercase tracking-wider px-2 xl:px-3 py-1.5 xl:py-2 rounded-md transition-all border-2 border-transparent flex items-center gap-1 {{ request()->is('explore', 'students', 'leaderboard', 'services*') ? 'bg-z-yellow border-black shadow-hard-sm' : 'hover:bg-gray-100' }}">
<i class="fa-solid fa-compass"></i> Eksplorasi <i class="fa-solid fa-chevron-down text-[10px] ml-1 transition-transform" :class="open ? 'rotate-180' : ''"></i>
</button>
<div x-show="open" style="display: none;" x-transition class="absolute top-full left-0 mt-1 w-48 bg-white border-2 border-black shadow-hard rounded-md overflow-hidden flex flex-col z-50">
<a href="/explore" class="px-4 py-2 text-sm font-bold uppercase hover:bg-z-yellow flex items-center gap-2 border-b-2 border-black ">
<i class="fa-solid fa-palette w-5"></i> Galeri Karya
</a>
<a href="/services" class="px-4 py-2 text-sm font-bold uppercase hover:bg-emerald-400 flex items-center gap-2 border-b-2 border-black ">
<i class="fa-solid fa-store w-5"></i> Toko Kreatif
</a>
<a href="/kreator/jobs" class="px-4 py-2 text-sm font-bold uppercase hover:bg-yellow-200 flex items-center gap-2 border-b-2 border-black ">
<i class="fa-solid fa-briefcase w-5"></i> Job Board
</a>
<a href="/kreator" class="px-4 py-2 text-sm font-bold uppercase hover:bg-blue-300 flex items-center gap-2 border-b-2 border-black ">
<i class="fa-solid fa-users w-5"></i> Direktori Talenta
</a>
<a href="/leaderboard" class="px-4 py-2 text-sm font-bold uppercase hover:bg-orange-300 flex items-center gap-2 ">
<i class="fa-solid fa-ranking-star w-5"></i> Papan Peringkat
</a>
</div>
</div>

<div x-data="{ open: false }" class="relative" @click.outside="open = false" @mouseenter="open = true" @mouseleave="open = false">
<button @click="open = !open" class="font-bold text-xs xl:text-sm uppercase tracking-wider px-2 xl:px-3 py-1.5 xl:py-2 rounded-md transition-all border-2 border-transparent flex items-center gap-1 hover:bg-gray-100">
<i class="fa-solid fa-circle-info"></i> Informasi <i class="fa-solid fa-chevron-down text-[10px] ml-1 transition-transform" :class="open ? 'rotate-180' : ''"></i>
</button>
<div x-show="open" style="display: none;" x-transition class="absolute top-full left-0 mt-1 w-48 bg-white border-2 border-black shadow-hard rounded-md overflow-hidden flex flex-col z-50">
<a href="/articles" class="px-4 py-2 text-sm font-bold uppercase hover:bg-z-yellow flex items-center gap-2 border-b-2 border-black ">
<i class="fa-solid fa-newspaper w-5"></i> Artikel Utama
</a>
<a href="/event" class="px-4 py-2 text-sm font-bold uppercase hover:bg-z-yellow flex items-center gap-2 border-b-2 border-black ">
<i class="fa-solid fa-calendar-days w-5"></i> Kalender Event
</a>
<a href="/about" class="px-4 py-2 text-sm font-bold uppercase hover:bg-z-yellow flex items-center gap-2 ">
<i class="fa-solid fa-circle-question w-5"></i> Tentang Kami
</a>
</div>
</div>
@can('admin')
<a href="/admin" class="font-bold text-xs xl:text-sm uppercase tracking-wider px-3 py-2 rounded-md border-2 border-black bg-white hover:bg-black hover:text-white transition-all shadow-hard-sm flex items-center gap-1.5" title="Key Hub"><i class="fa-solid fa-user-tie"></i> Key Hub
@if ($pending)<span class="ml-1 bg-red-600 text-white text-[10px] font-black px-1.5 rounded-full">{{ $pending }}</span>@endif
</a>
@endcan
<div class="h-8 w-0.5 bg-black mx-1 rotate-12 opacity-20"></div>
<div class="flex items-center gap-2">
@auth
@include('partials.nav-user')
@else
<a href="/kreator/login" class="px-6 py-2 bg-black text-white font-black text-sm uppercase border-2 border-black shadow-hard hover:shadow-hard-hover hover:-translate-y-0.5 transition-all">
LOGIN
</a>
<a href="/kreator/register" class="px-6 py-2 bg-gen-yellow text-black font-black text-sm uppercase border-2 border-black shadow-hard hover:shadow-hard-hover hover:-translate-y-0.5 transition-all hidden xl:block">
DAFTAR
</a>
@endauth
</div>
</div>
<div class="xl:hidden flex items-center gap-2">
<button @click="$dispatch('open-search')" class="w-12 h-12 bg-white border-2 border-black shadow-hard flex items-center justify-center text-xl active:translate-y-1 active:shadow-none transition-all touch-manipulation">
<i class="fa-solid fa-magnifying-glass"></i>
</button>
<button @click.stop.prevent="mobileMenu = !mobileMenu"
:aria-expanded="mobileMenu"
class="xl:hidden w-12 h-12 bg-z-yellow border-2 border-black shadow-hard flex items-center justify-center text-xl active:translate-y-1 active:shadow-none transition-all touch-manipulation">
<i class="fa-solid transition-all duration-200" :class="mobileMenu ? 'fa-xmark rotate-90' : 'fa-bars'"></i>
</button>
</div>
</div>
<div x-show="mobileMenu"
x-cloak
x-transition:enter="transition ease-out duration-200"
x-transition:enter-start="opacity-0 -translate-y-2"
x-transition:enter-end="opacity-100 translate-y-0"
x-transition:leave="transition ease-in duration-150"
x-transition:leave-start="opacity-100 translate-y-0"
x-transition:leave-end="opacity-0 -translate-y-2"
@click.outside="mobileMenu = false"
class="xl:hidden absolute top-full left-0 w-full bg-white border-b-4 border-black shadow-xl z-50 overflow-y-auto max-h-[85vh]">
<div class="p-5 flex flex-col gap-1">
<a href="/" @click="mobileMenu = false"
class="flex items-center gap-3 px-4 py-3 font-black text-base uppercase rounded-lg transition-all {{ request()->is('/') ? 'bg-z-yellow border-2 border-black shadow-hard-sm' : 'hover:bg-gray-100' }}">
<i class="fa-solid fa-house w-5 text-center"></i> Home
</a>
<div x-data="{ open: false }" class="flex flex-col gap-1">
<button @click="open = !open" 
class="flex items-center gap-3 px-4 py-3 font-black text-base uppercase rounded-lg transition-all hover:bg-gray-100">
<i class="fa-solid fa-compass w-5 text-center"></i>
<span>Eksplorasi</span>
<i class="fa-solid fa-chevron-down ml-auto transition-transform" :class="open ? 'rotate-180' : ''"></i>
</button>
<div x-show="open" style="display: none;" class="flex flex-col gap-1 pl-4 border-l-4 border-gray-200 ml-6 mt-1">
<a href="/explore" @click="mobileMenu = false" class="flex items-center gap-3 px-4 py-2 font-black text-sm uppercase rounded-lg transition-all hover:bg-gray-100 text-gray-700">
<i class="fa-solid fa-palette w-5 text-center"></i> Galeri Karya
</a>
<a href="/services" @click="mobileMenu = false" class="flex items-center gap-3 px-4 py-2 font-black text-sm uppercase rounded-lg transition-all hover:bg-emerald-50 text-gray-700">
<i class="fa-solid fa-store w-5 text-center"></i> Toko Kreatif
</a>
<a href="/kreator/jobs" @click="mobileMenu = false" class="flex items-center gap-3 px-4 py-2 font-black text-sm uppercase rounded-lg transition-all hover:bg-yellow-50 text-gray-700">
<i class="fa-solid fa-briefcase w-5 text-center"></i> Job Board
</a>
<a href="/kreator" @click="mobileMenu = false" class="flex items-center gap-3 px-4 py-2 font-black text-sm uppercase rounded-lg transition-all hover:bg-blue-50 text-gray-700">
<i class="fa-solid fa-users w-5 text-center"></i> Direktori Talenta
</a>
<a href="/leaderboard" @click="mobileMenu = false" class="flex items-center gap-3 px-4 py-2 font-black text-sm uppercase rounded-lg transition-all hover:bg-orange-50 text-gray-700">
<i class="fa-solid fa-ranking-star w-5 text-center"></i> Papan Peringkat
</a>
</div>
</div>

<div x-data="{ open: false }" class="flex flex-col gap-1">
<button @click="open = !open" 
class="flex items-center gap-3 px-4 py-3 font-black text-base uppercase rounded-lg transition-all hover:bg-gray-100">
<i class="fa-solid fa-circle-info w-5 text-center"></i>
<span>Informasi</span>
<i class="fa-solid fa-chevron-down ml-auto transition-transform" :class="open ? 'rotate-180' : ''"></i>
</button>
<div x-show="open" style="display: none;" class="flex flex-col gap-1 pl-4 border-l-4 border-gray-200 ml-6 mt-1">
<a href="/articles" @click="mobileMenu = false" class="flex items-center gap-3 px-4 py-2 font-black text-sm uppercase rounded-lg transition-all hover:bg-gray-100 text-gray-700">
<i class="fa-solid fa-newspaper w-5 text-center"></i> Artikel Utama
</a>
<a href="/event" @click="mobileMenu = false" class="flex items-center gap-3 px-4 py-2 font-black text-sm uppercase rounded-lg transition-all hover:bg-gray-100 text-gray-700">
<i class="fa-solid fa-calendar-days w-5 text-center"></i> Kalender Event
</a>
<a href="/about" @click="mobileMenu = false" class="flex items-center gap-3 px-4 py-2 font-black text-sm uppercase rounded-lg transition-all hover:bg-gray-100 text-gray-700">
<i class="fa-solid fa-circle-question w-5 text-center"></i> Tentang Kami
</a>
</div>
</div>
<a href="/guidelines" @click="mobileMenu = false"
class="flex items-center gap-3 px-4 py-3 font-black text-base uppercase rounded-lg transition-all text-lime-700 hover:bg-lime-50">
<i class="fa-solid fa-scale-balanced w-5 text-center"></i> Panduan & Kebijakan
</a>
@can('admin')
<a href="/admin"
class="flex items-center gap-3 px-4 py-3 font-black text-base uppercase rounded-lg transition-all text-blue-700 hover:bg-blue-50">
<i class="fa-solid fa-user-tie w-5 text-center"></i>
<span>Key Hub</span>
<i class="fa-solid fa-arrow-up-right-from-square text-xs ml-auto"></i>

@if ($pending)<span class="ml-1 bg-red-600 text-white text-[10px] font-black px-1.5 rounded-full">{{ $pending }}</span>@endif
</a>
@endcan
<div class="my-2 border-t-2 border-dashed border-gray-200"></div>
@auth
<div class="flex items-center gap-2">
@include('partials.nav-user')
</div>
@else
<a href="/kreator/login" @click="mobileMenu = false"
class="flex items-center justify-center gap-2 bg-black text-white text-center py-4 font-black text-base border-2 border-black shadow-hard uppercase rounded">
<i class="fa-solid fa-right-to-bracket"></i> LOGIN SEKARANG
</a>
<a href="/kreator/register" @click="mobileMenu = false"
class="flex items-center justify-center gap-2 bg-z-yellow text-black text-center py-3 font-black text-sm border-2 border-black uppercase rounded">
<i class="fa-solid fa-user-plus"></i> Daftar Gratis
</a>
@endauth
</div>
</div>
</nav>