@forelse ($services as $sv)
<div class="flex flex-wrap items-center gap-3 p-3 border-2 border-black mb-3">
<div class="flex-1 min-w-0"><a href="/services/{{ $sv->slug }}" class="font-black uppercase text-sm hover:underline">{{ $sv->title }}</a><div class="text-xs font-mono text-gray-500">{{ $sv->priceLabel() }} @if ($sv->review_note)<span class="bg-red-500 text-white px-1.5 font-black">Ditolak: {{ $sv->review_note }}</span>@elseif (! $sv->verified)<span class="bg-yellow-300 text-black px-1.5 font-black uppercase">Menunggu verifikasi Key</span>@endif</div></div>
<a href="/kreator/services/{{ $sv->slug }}/edit" class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-yellow-300">Edit</a>
<form method="POST" action="/kreator/services/{{ $sv->slug }}" onsubmit="return confirm('Hapus jasa ini?')">@csrf @method('DELETE')<button class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-red-500 text-white">Hapus</button></form>
@if ($sv->contacts->isNotEmpty())
<div class="w-full border-t-2 border-dashed border-gray-300 pt-2 space-y-2">
<p class="text-xs font-black uppercase">Yang menghubungi lewat WA</p>
@foreach ($sv->contacts as $client)
<form method="POST" action="/kreator/services/{{ $sv->slug }}/orders/{{ $client->id }}" class="flex items-center justify-between gap-2">
@csrf
<a href="/u/{{ $client->id }}" class="text-sm font-bold underline">{{ $client->name }}</a>
<button class="px-3 py-1 border-2 border-black font-black text-xs uppercase {{ $client->pivot->completed_at ? 'bg-emerald-400' : 'bg-white' }}">{{ $client->pivot->completed_at ? 'Order selesai ✓' : 'Tandai order selesai' }}</button>
</form>
@endforeach
</div>
@endif
</div>
@empty
<div class="border-4 border-dashed border-black px-6 py-[60px] text-center">
<i class="fa-solid fa-store-slash text-5xl text-gray-300"></i>
<p class="mt-4 font-black uppercase text-2xl text-gray-500">Belum ada listing jasa / produk</p>
<p class="text-sm font-bold text-gray-500">Mulai tawarkan keahlian teknis atau produk wirausahamu ke publik!</p>
<a href="/kreator/services/create" class="inline-block mt-4 px-6 py-3.5 bg-yellow-400 border-4 border-black font-black text-sm uppercase shadow-[4px_4px_0px_0px_#000]"><i class="fa-solid fa-plus mr-1"></i> Buat penawaran pertama</a>
</div>
@endforelse
