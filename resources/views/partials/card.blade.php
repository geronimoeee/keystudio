<div class="group h-full flex flex-col bg-white border-4 border-black shadow-hard hover:shadow-[10px_10px_0px_0px_#000] hover:-translate-y-2 transition-all duration-300 rounded-xl overflow-hidden relative">
<div class="px-5 py-4 border-b-4 border-black bg-white flex items-center justify-between">
<div class="flex items-center gap-3 overflow-hidden">
<div class="flex -space-x-4 shrink-0">
<img src="{{ $p->user->avatarUrl() }}" class="w-10 h-10 rounded-full border-2 border-black bg-white object-cover relative z-10" title="{{ $p->user->name }}">
@php $team = $p->team(); @endphp
@foreach (array_slice($team, 0, 2) as $mate)
<img src="{{ $mate['avatar'] }}" class="w-10 h-10 rounded-full border-2 border-black bg-white object-cover relative" title="{{ $mate['name'] }}">
@endforeach
</div>
<div class="flex flex-col min-w-0">
<span class="text-[10px] font-black uppercase {{ $team ? 'text-white bg-blue-600' : 'text-black bg-gray-200' }} px-1.5 py-0.5 border border-black w-max">{{ $team ? 'TEAM' : 'SOLO' }}</span>
<span class="text-xs font-bold truncate uppercase text-black">{{ $team ? \Illuminate\Support\Str::limit($p->user->name, 10) . ' CS.' : \Illuminate\Support\Str::limit($p->user->name, 14) }}</span>
</div>
</div>
</div>
<a href="/project/{{ $p->slug }}" class="block relative w-full aspect-[4/3] bg-gray-100 border-b-4 border-black overflow-hidden group">
<img src="{{ $p->thumbUrl() }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
<div class="absolute top-3 left-3 flex flex-col items-start gap-1">
<span class="bg-yellow-400 text-black px-2 py-1 text-[10px] font-black border-2 border-black uppercase shadow-sm">{{ $p->category }}</span>
<span class="bg-white text-black px-2 py-1 text-[10px] font-bold border-2 border-black uppercase shadow-sm">{{ $p->type }}</span>
</div>
<div class="absolute bottom-3 right-3 flex gap-1">
@foreach ($p->platforms ?? [] as $pf)
<span class="bg-black/80 backdrop-blur-sm text-white px-1.5 py-0.5 font-bold text-[8px] uppercase border border-gray-600">{{ $pf }}</span>
@endforeach
</div>
</a>
<div class="p-5 flex-1 flex flex-col justify-between bg-white">
<div>
<h3 class="font-black text-xl leading-tight uppercase group-hover:text-blue-600 transition-colors line-clamp-2 mb-3" title="{{ $p->title }}">{{ $p->title }}</h3>
<p class="text-xs text-gray-500 font-bold font-mono line-clamp-2 border-l-4 border-gray-200 pl-3">{{ $p->summary }}</p>
</div>
<div class="mt-5 pt-4 border-t-2 border-black flex items-center justify-between text-xs font-black text-gray-500">
<div class="flex gap-4">
<span class="flex items-center gap-1.5" title="Views"><i class="fa-solid fa-eye"></i> {{ $p->views }}</span>
<span class="flex items-center gap-1.5" title="Likes"><i class="fa-solid fa-heart"></i> {{ $p->likes_count }}</span>
</div>
<div class="text-[9px] font-mono text-gray-400 bg-gray-50 px-2 py-1 rounded border border-gray-200 text-right">
<div class="uppercase tracking-widest text-[8px]">Upload</div>
<div class="text-black font-black">{{ $p->created_at->translatedFormat('d M Y') }}</div>
</div>
</div>
</div>
</div>
