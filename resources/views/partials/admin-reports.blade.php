@foreach ($reports as $report)
<div class="bg-rose-50 border-4 border-black p-4 flex flex-wrap items-center gap-3">
<div class="flex-1 min-w-[200px]"><div class="font-black uppercase text-sm break-words">{{ $report->title }}</div><p class="text-sm break-words">{{ $report->reason }}</p><span class="text-[11px] font-mono text-gray-500">Dari {{ $report->user->name }} • {{ $report->updated_at->locale('id')->diffForHumans() }}</span></div>
<a href="{{ $report->url }}" class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-white">Buka</a>
<form method="POST" action="/admin/reports/{{ $report->id }}">@csrf @method('DELETE')<button class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-emerald-400">Selesai</button></form>
</div>
@endforeach
