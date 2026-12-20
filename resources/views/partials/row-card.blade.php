<a href="/project/{{ $p->slug }}" class="w-full flex items-center gap-3 p-3 bg-white border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:bg-yellow-100">
<img src="{{ $p->thumbUrl() }}" class="w-24 h-16 object-cover border-2 border-black shrink-0">
<div class="min-w-0"><h3 class="font-black text-sm uppercase truncate">{{ $p->title }}</h3><span class="text-[10px] font-mono text-gray-500">{{ $p->type }} • {{ $p->user->name }} • {{ $p->views }} views • {{ $p->likes_count }} likes</span></div>
</a>
