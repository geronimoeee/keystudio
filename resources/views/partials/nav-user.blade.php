<a href="/kreator/dashboard" title="Buka dashboard" class="flex flex-1 items-center gap-3 px-4 py-2 bg-white border-2 border-black rounded-md shadow-hard hover:bg-z-yellow hover:-translate-y-0.5 transition-all">
<img src="{{ auth()->user()->avatarUrl() }}" alt="" class="w-10 h-10 shrink-0 rounded-full object-cover border-2 border-black">
<span class="leading-tight min-w-0">
<span class="block max-w-[9rem] truncate font-black text-sm uppercase">{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
<span class="block text-[10px] font-bold uppercase text-gray-500">{{ auth()->user()->roleLabel() }}</span>
</span>
</a>
<form method="POST" action="/logout">@csrf<button title="Keluar" aria-label="Keluar" class="w-12 h-12 flex items-center justify-center bg-red-600 hover:bg-red-700 text-white text-xl border-2 border-black rounded-md shadow-hard hover:-translate-y-0.5 transition-all"><i class="fa-solid fa-power-off"></i></button></form>
