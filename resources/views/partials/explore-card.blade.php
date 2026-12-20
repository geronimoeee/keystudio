<div class="group w-full bg-white border-4 border-black shadow-[6px_6px_0px_0px_#000] hover:shadow-[10px_10px_0px_0px_#000] hover:-translate-y-1.5 transition-all duration-200 flex flex-col justify-between overflow-hidden relative">
<div class="p-3.5 border-b-4 border-black bg-gray-50 flex items-center justify-between gap-2">
<div class="flex items-center gap-2.5 overflow-hidden">
<a href="/u/{{ $p->user_id }}" class="shrink-0 w-10 h-10 rounded-full border-2 border-black overflow-hidden bg-gray-200"><img src="{{ $p->user->avatarUrl() }}" alt="{{ $p->user->name }}" class="w-full h-full object-cover"></a>
<div class="overflow-hidden leading-tight">
<a href="/u/{{ $p->user_id }}" class="font-black text-xs uppercase truncate hover:underline block">{{ $p->user->name }}</a>
<div class="text-[10px] font-mono text-gray-500 truncate mt-0.5"><span class="font-bold text-black">{{ $p->user->level() > 1 ? '🛡️' : '🔰' }} Lv.{{ $p->user->level() }}</span> • {{ $p->user->headline ?: 'Kreator' }}</div>
</div>
</div>
@if ($team = $p->team())<span class="bg-black text-yellow-300 px-2 py-1 text-[10px] font-black border border-black shrink-0"><i class="fa-solid fa-users"></i> +{{ count($team) }}</span>@endif
</div>
<div class="relative w-full aspect-[16/10] bg-gray-900 border-b-4 border-black overflow-hidden group/media">
<img src="{{ $p->thumbUrl() }}" alt="{{ $p->title }}" loading="lazy" class="w-full h-full object-cover group-hover/media:scale-105 transition-transform duration-500">
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 group-hover/media:opacity-80 transition-opacity"></div>
<div class="absolute top-3 left-3 z-10"><span class="bg-yellow-300 text-black px-2.5 py-0.5 font-black text-[10px] uppercase border-2 border-black shadow-[2px_2px_0px_0px_#000]">{{ $p->type }}</span></div>
<div class="absolute top-3 right-3 flex items-center gap-1 z-10">
@if ($p->youtube_url)<span class="bg-rose-600 text-white w-6 h-6 flex items-center justify-center border-2 border-black" title="Tersedia Video Demo"><i class="fa-solid fa-play text-[8px]"></i></span>@endif
@if ($p->demo_url)<span class="bg-emerald-400 text-black w-6 h-6 flex items-center justify-center border-2 border-black" title="Tersedia Link Demo"><i class="fa-solid fa-arrow-up-right-from-square text-[8px]"></i></span>@endif
</div>
<div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/media:opacity-100 transition-opacity z-20">
<button @click="openQuickView({{ \Illuminate\Support\Js::from([
    'title' => $p->title, 'slug' => $p->slug, 'category' => $p->category, 'type' => $p->type,
    'owner_name' => $p->user->name, 'owner_headline' => $p->user->headline, 'owner_avatar' => $p->user->avatarUrl(),
    'thumbnail' => $p->thumbUrl(), 'description' => \App\Support\RichText::plain($p->description), 'views' => $p->views, 'likes' => $p->likes_count,
    'reviews' => $p->reviews_count, 'platforms' => $p->platforms ?? [], 'youtube_url' => \App\Models\Project::youtubeLink($p->youtube_url),
    'primary_link' => $p->demo_url, 'repository_link' => $p->repo_url, 'created_at' => $p->created_at->translatedFormat('d M Y'),
]) }})" class="px-4 py-2 bg-white text-black font-black text-xs uppercase border-3 border-black shadow-[4px_4px_0px_0px_#000] hover:bg-yellow-300 flex items-center gap-2 cursor-pointer"><i class="fa-solid fa-eye"></i> QUICK VIEW</button>
</div>
<div class="absolute bottom-2 left-3 right-3 flex flex-wrap gap-1 z-10 pointer-events-none">
@foreach ($p->platforms ?? [] as $pf)<span class="bg-black/80 text-yellow-300 px-2 py-0.5 text-[9px] font-mono font-bold uppercase border border-yellow-400/40">{{ $pf }}</span>@endforeach
</div>
</div>
<div class="p-4 sm:p-5 flex-1 flex flex-col justify-between bg-white">
<div>
<a href="/project/{{ $p->slug }}" class="block"><h3 class="font-black text-base md:text-lg uppercase leading-tight mb-2 group-hover:text-blue-600 transition-colors line-clamp-2" title="{{ $p->title }}">{{ $p->title }}</h3></a>
<p class="text-xs text-gray-600 font-sans leading-relaxed line-clamp-2 mb-4">{{ $p->summary }}</p>
</div>
<div class="pt-3 border-t-2 border-gray-200 flex items-center justify-between gap-2">
<div class="flex items-center gap-2.5 font-mono font-bold text-gray-500 text-xs">
<span><i class="fa-solid fa-eye text-blue-500"></i> {{ $p->views }}</span>
<span><i class="fa-solid fa-heart text-red-500"></i> {{ $p->likes_count }}</span>
<span><i class="fa-solid fa-comment text-amber-500"></i> {{ $p->reviews_count }}</span>
</div>
<a href="/project/{{ $p->slug }}" class="px-3 py-1.5 bg-black text-yellow-300 font-black text-xs uppercase border-2 border-black shadow-[2px_2px_0px_0px_#000] hover:bg-yellow-400 hover:text-black transition flex items-center gap-1.5 shrink-0"><span>DETAIL</span><i class="fa-solid fa-arrow-right text-[10px]"></i></a>
</div>
</div>
</div>
