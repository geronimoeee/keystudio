<div x-data="{ open: false }" @keydown.window.prevent.ctrl.k="open = true; setTimeout(() => $refs.searchInput.focus(), 50)"
    @keydown.window.prevent.cmd.k="open = true; setTimeout(() => $refs.searchInput.focus(), 50)"
    @keydown.window.escape="open = false"
    @open-search.window="open = true; setTimeout(() => $refs.searchInput.focus(), 50)">
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-white/60 backdrop-blur-sm z-[100]"
        style="display: none;" @click="open = false"></div>
    <div x-show="open" x-transition class="fixed top-20 left-1/2 -translate-x-1/2 w-full max-w-3xl z-[110] px-4"
        style="display: none;">
        <div
            class="bg-white border-4 border-black shadow-[8px_8px_0px_0px_#000] flex flex-col overflow-hidden max-h-[80vh]">
            <div class="flex items-center border-b-4 border-black bg-z-yellow px-4 py-3">
                <i class="fa-solid fa-magnifying-glass text-xl mr-3"></i>
                <input x-ref="searchInput" wire:model.live.debounce.300ms="query" type="text"
                    placeholder="Cari Karya, Kreator, atau Jasa... (Ctrl+K)"
                    class="w-full bg-transparent border-none focus:ring-0 text-xl font-black placeholder-gray-800 outline-none"
                    autocomplete="off">
                <button @click="open = false" class="w-8 h-8 font-black hover:bg-black hover:text-white rounded"><i
                        class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            <div wire:loading class="p-6 text-center text-gray-500 font-bold animate-pulse">Mencari di seluruh alam
                semesta...</div>
            <div class="overflow-y-auto bg-white" wire:loading.remove>
                @if (!$ready)
                    <div class="p-8 text-center text-gray-400"><i
                            class="fa-solid fa-keyboard text-4xl mb-3 opacity-50"></i>
                        <p class="font-bold text-sm">Ketik setidaknya 2 karakter untuk mencari</p>
                    </div>
                @elseif ($projects->isEmpty() && $users->isEmpty() && $services->isEmpty())
                    <div class="p-8 text-center font-bold text-gray-500">Tidak ada hasil.</div>
                @else
                    @foreach ($projects as $p)
                        <a href="/project/{{ $p->slug }}"
                            class="flex items-center gap-3 p-3 border-b-2 border-black hover:bg-yellow-100"><img
                                src="{{ $p->thumbUrl() }}" class="w-14 h-10 object-cover border-2 border-black"><span
                                class="font-black uppercase text-sm">{{ $p->title }}</span></a>
                    @endforeach
                    @foreach ($services as $s)
                        <a href="/services/{{ $s->slug }}"
                            class="flex items-center gap-3 p-3 border-b-2 border-black hover:bg-green-100"><i
                                class="fa-solid fa-store w-10 text-center text-lg"></i><span
                                class="font-black uppercase text-sm">{{ $s->title }}</span></a>
                    @endforeach
                    @foreach ($users as $u)
                        <a href="/u/{{ $u->id }}"
                            class="flex items-center gap-3 p-3 border-b-2 border-black hover:bg-blue-100"><img
                                src="{{ $u->avatarUrl() }}"
                                class="w-10 h-10 rounded-full border-2 border-black object-cover"><span
                                class="font-black uppercase text-sm">{{ $u->name }}</span></a>
                    @endforeach
                @endif
            </div>
            <div
                class="bg-gray-100 border-t-2 border-black p-2 text-[10px] font-mono font-bold text-gray-500 text-right">
                Tutup: Esc</div>
        </div>
    </div>
</div>
