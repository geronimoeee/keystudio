@php
    $member = auth()->user();
    $unread = $member->unreadNotifications()->count();
    $latest = $member->notifications()->latest()->take(8)->get();
@endphp
<header class="sticky top-0 z-40 bg-white border-b-4 border-black">
<div class="px-4 h-[70px] flex items-center justify-between gap-3">
<a href="/" class="flex items-center gap-2" title="Ke beranda">
<span class="w-10 h-10 bg-black flex items-center justify-center"><img src="/images/keystudio.svg" alt="" class="w-7 h-7"></span>
<span class="flex flex-col">
<span class="font-display font-black text-xl leading-none italic">KEY STUDIO</span>
<span class="text-[10px] font-black uppercase bg-blue-500 text-white px-1.5 w-max">{{ $member->roleLabel() }}</span>
</span>
</a>
<div class="flex items-center gap-3 sm:gap-6">
<div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
<button type="button" @click="open = ! open" :aria-expanded="open" aria-label="Notifikasi{{ $unread ? ', '.$unread.' belum dibaca' : '' }}" class="relative w-10 h-10 border-[3px] border-black bg-white hover:bg-yellow-300 shadow-[2px_2px_0px_0px_#000] flex items-center justify-center text-lg transition-colors">
<i class="fa-solid fa-bell"></i>
@if ($unread)<span class="absolute -top-2 -right-2 min-w-5 h-5 px-1 bg-red-600 text-white text-[11px] font-black border-2 border-black flex items-center justify-center">{{ $unread > 9 ? '9+' : $unread }}</span>@endif
</button>
<div x-show="open" @click.outside="open = false" style="display:none" class="fixed sm:absolute inset-x-4 sm:inset-x-auto sm:right-0 top-[74px] sm:top-auto sm:mt-3 sm:w-96 bg-white border-4 border-black shadow-[6px_6px_0px_0px_#000] z-50">
<div class="flex items-center justify-between gap-2 p-3 border-b-4 border-black">
<span class="font-black uppercase text-sm">Notifikasi</span>
@if ($unread)<form method="POST" action="/kreator/notifications/read">@csrf<button class="text-[11px] font-black uppercase underline">Tandai sudah dibaca</button></form>@endif
</div>
<ul class="max-h-80 overflow-y-auto">
@forelse ($latest as $note)
<li class="border-b-2 border-black last:border-b-0"><a href="/kreator/notifications/{{ $note->id }}" class="block p-3 hover:bg-yellow-100 {{ $note->read_at ? '' : 'bg-blue-50' }}">
<span class="block text-sm font-bold break-words">{{ $note->data['text'] }}</span>
<span class="block text-[11px] font-mono text-gray-500">{{ $note->created_at->locale('id')->diffForHumans() }}</span>
</a></li>
@empty
<li class="p-6 text-center font-black uppercase text-xs text-gray-400">Belum ada notifikasi.</li>
@endforelse
</ul>
</div>
</div>
<span class="hidden sm:block w-1 h-8 bg-black"></span>
<a href="/kreator/profile" class="flex items-center gap-3 group">
<span class="hidden sm:block text-right leading-tight">
<span class="block max-w-[14rem] truncate font-black uppercase text-sm group-hover:underline">{{ $member->name }}</span>
<span class="block text-[11px] font-bold text-gray-500">{{ '@'.$member->username }}</span>
</span>
<img src="{{ $member->avatarUrl() }}" alt="Profil" class="w-10 h-10 rounded-full object-cover border-2 border-black">
</a>
</div>
</div>
</header>
