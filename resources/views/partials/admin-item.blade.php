@php
    $path = $item instanceof \App\Models\Project ? '/admin/works/'.$item->getRouteKey() : '/admin/services/'.$item->getRouteKey();
    [$state, $colour] = match (true) {
        $item->needs_recheck => ['Diedit', 'bg-orange-300'],
        $item->verified => ['Tayang', 'bg-emerald-400'],
        (bool) $item->review_note => ['Ditolak', 'bg-rose-400'],
        default => ['Menunggu', 'bg-yellow-300'],
    };
    $btn = 'px-3 py-1.5 border-2 border-black font-black text-xs uppercase shadow-[2px_2px_0px_0px_#000] hover:shadow-none hover:translate-x-0.5 hover:translate-y-0.5';
@endphp
<div class="bg-white border-4 border-black p-3 sm:p-4 flex flex-col sm:flex-row gap-4">
<img src="{{ $item->thumbUrl() }}" alt="" class="w-full sm:w-36 h-32 sm:h-24 object-cover border-2 border-black bg-gray-100">
<div class="flex-1 min-w-0 space-y-2">
<div class="flex flex-wrap items-center gap-2">
<span class="px-2 py-0.5 border-2 border-black text-[10px] font-black uppercase {{ $colour }}">{{ $state }}</span>
@if ($item->featured)<span class="px-2 py-0.5 border-2 border-black text-[10px] font-black uppercase bg-[#FFD600]">★ Editor's Pick</span>@endif
<a href="{{ $item->url() }}" class="font-black uppercase text-sm hover:underline truncate">{{ $item->title }}</a>
</div>
<div class="text-xs font-mono text-gray-500">{{ $item->user->name }} • {{ $item->created_at->locale('id')->diffForHumans() }} • {{ $item->views }} dilihat • {{ $item instanceof \App\Models\Project ? $item->likes_count.' suka' : $item->priceLabel() }}</div>
@if (! $item->verified && $item->review_note)<p class="text-xs font-bold text-rose-700">Alasan tolak: {{ $item->review_note }}</p>@endif
<div class="flex flex-wrap items-center gap-2">
@if ($item->needs_recheck)<form method="POST" action="{{ $path }}/checked">@csrf<input type="hidden" name="seen" value="{{ $item->fingerprint() }}"><button class="{{ $btn }} bg-orange-300">Sudah dicek</button></form>@endif
<form method="POST" action="{{ $path }}/verify" @if ($item->verified) onsubmit="return confirm('Cabut verifikasi? Item hilang dari publik.')" @endif>@csrf<input type="hidden" name="seen" value="{{ $item->fingerprint() }}"><input type="hidden" name="on" value="{{ $item->verified ? 0 : 1 }}"><button class="{{ $btn }} {{ $item->verified ? 'bg-white' : 'bg-emerald-400' }}">{{ $item->verified ? 'Cabut' : 'Verifikasi' }}</button></form>
@unless ($item->verified)<form method="POST" action="{{ $path }}/reject" class="flex gap-1">@csrf<input type="hidden" name="seen" value="{{ $item->fingerprint() }}"><input name="note" required maxlength="300" placeholder="Alasan tolak" class="border-2 border-black px-2 py-1 text-xs font-bold w-44"><button class="{{ $btn }} bg-white">Tolak</button></form>@endunless
@if ($item instanceof \App\Models\Project && ($item->verified || $item->featured))<form method="POST" action="{{ $path }}/feature">@csrf<button class="{{ $btn }} {{ $item->featured ? 'bg-[#FFD600]' : 'bg-white' }}">{{ $item->featured ? 'Lepas Pick' : 'Jadikan Pick' }}</button></form>@endif
<form method="POST" action="{{ $path }}" class="sm:ml-auto" onsubmit="return confirm('Hapus permanen?')">@csrf @method('DELETE')<button class="{{ $btn }} bg-red-500 text-white">Hapus</button></form>
</div>
</div>
</div>
