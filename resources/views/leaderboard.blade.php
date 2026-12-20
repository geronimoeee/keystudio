@extends('layouts.app', ['title' => 'Leaderboard - Key Studio'])
@section('content')
    <div class="space-y-8 animate-fade-in max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ tab: 'inovator' }">
        <div
            class="bg-gradient-to-r from-amber-400 to-orange-500 border-4 border-black p-6 md:p-10 shadow-[8px_8px_0px_0px_#000] text-black mb-8 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 text-9xl opacity-20 pointer-events-none rotate-12">🏆</div>
            <h1 class="text-4xl md:text-5xl font-black uppercase italic tracking-tighter mb-2 relative z-10">HALL OF FAME
            </h1>
            <p class="font-bold text-lg md:text-xl relative z-10">Jadilah yang terbaik dan raih pengakuan tertinggi di Key
                Studio!</p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 relative z-10">
                <button @click="tab = 'inovator'"
                    :class="tab === 'inovator' ?
                        'bg-black text-amber-400 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,0.5)]' :
                        'bg-white text-black border-black shadow-[4px_4px_0px_0px_#000] hover:-translate-y-1 hover:shadow-[6px_6px_0px_0px_#000]'"
                    class="px-6 py-3 font-black text-lg uppercase border-4 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-users"></i> Top Inovator
                </button>
                <button @click="tab = 'proyek'"
                    :class="tab === 'proyek' ?
                        'bg-black text-amber-400 border-black shadow-[4px_4px_0px_0px_rgba(0,0,0,0.5)]' :
                        'bg-white text-black border-black shadow-[4px_4px_0px_0px_#000] hover:-translate-y-1 hover:shadow-[6px_6px_0px_0px_#000]'"
                    class="px-6 py-3 font-black text-lg uppercase border-4 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-rocket"></i> Proyek Terpopuler
                </button>
            </div>
        </div>
        <div x-show="tab === 'inovator'" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            style="display: none;">
            <div class="flex flex-col md:flex-row justify-center items-end gap-6 mb-12 mt-8">
                @isset($people[0])
                    <div class="order-1 md:order-2 md:-translate-y-8 flex flex-col items-center group relative w-full md:w-1/3">
                        <div class="relative mb-4 z-10 group-hover:-translate-y-2 transition-transform duration-300">
                            <div class="absolute -top-6 -right-6 text-5xl z-20 drop-shadow-md animate-bounce">🥇</div>
                            <div
                                class="w-24 h-24 md:w-32 md:h-32 rounded-full border-4 border-black bg-white overflow-hidden shadow-[4px_4px_0px_0px_#000] relative">
                                <img src="{{ $people[0]->avatarUrl() }}" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div
                            class="w-full bg-yellow-400 border-4 border-black p-4 text-center shadow-[6px_6px_0px_0px_#000] h-48 flex flex-col justify-between">
                            <div>
                                <a href="/u/{{ $people[0]->id }}" class="font-black text-xl truncate hover:underline block"
                                    style="background: linear-gradient(135deg, #ffffff, #ffd700, #ff007f); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900;">{{ $people[0]->name }}</a>
                                <div class="text-xs font-bold uppercase mt-1">{{ $people[0]->headline ?: 'Kreator' }}</div>
                            </div>
                            <div class="bg-black text-white px-3 py-2 font-black text-lg border-2 border-white">
                                {{ number_format($people[0]->xp()) }} SCORE
                            </div>
                        </div>
                    </div>
                @endisset
                @isset($people[1])
                    <div class="order-2 md:order-1 flex flex-col items-center group relative w-full md:w-1/3">
                        <div class="relative mb-4 z-10 group-hover:-translate-y-2 transition-transform duration-300">
                            <div class="absolute -top-6 -right-6 text-5xl z-20 drop-shadow-md animate-bounce">🥈</div>
                            <div
                                class="w-24 h-24 md:w-32 md:h-32 rounded-full border-4 border-black bg-white overflow-hidden shadow-[4px_4px_0px_0px_#000] relative">
                                <img src="{{ $people[1]->avatarUrl() }}" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div
                            class="w-full bg-gray-300 border-4 border-black p-4 text-center shadow-[6px_6px_0px_0px_#000] h-40 flex flex-col justify-between">
                            <div>
                                <a href="/u/{{ $people[1]->id }}" class="font-black text-xl truncate hover:underline block"
                                    style="background: linear-gradient(135deg, #ffffff, #ffd700, #ff007f); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900;">{{ $people[1]->name }}</a>
                                <div class="text-xs font-bold uppercase mt-1">{{ $people[1]->headline ?: 'Kreator' }}</div>
                            </div>
                            <div class="bg-black text-white px-3 py-2 font-black text-lg border-2 border-white">
                                {{ number_format($people[1]->xp()) }} SCORE
                            </div>
                        </div>
                    </div>
                @endisset
                @isset($people[2])
                    <div class="order-3 md:order-3 flex flex-col items-center group relative w-full md:w-1/3">
                        <div class="relative mb-4 z-10 group-hover:-translate-y-2 transition-transform duration-300">
                            <div class="absolute -top-6 -right-6 text-5xl z-20 drop-shadow-md animate-bounce">🥉</div>
                            <div
                                class="w-24 h-24 md:w-32 md:h-32 rounded-full border-4 border-black bg-white overflow-hidden shadow-[4px_4px_0px_0px_#000] relative">
                                <img src="{{ $people[2]->avatarUrl() }}" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div
                            class="w-full bg-orange-300 border-4 border-black p-4 text-center shadow-[6px_6px_0px_0px_#000] h-32 flex flex-col justify-between">
                            <div>
                                <a href="/u/{{ $people[2]->id }}" class="font-black text-xl truncate hover:underline block"
                                    style="">{{ $people[2]->name }}</a>
                                <div class="text-xs font-bold uppercase mt-1">{{ $people[2]->headline ?: 'Kreator' }}</div>
                            </div>
                            <div class="bg-black text-white px-3 py-2 font-black text-lg border-2 border-white">
                                {{ number_format($people[2]->xp()) }} SCORE
                            </div>
                        </div>
                    </div>
                @endisset
            </div>
            @if ($people->count() > 3)
                <div class="bg-white border-4 border-black shadow-[8px_8px_0px_0px_#000]">
                    <div class="bg-black text-white p-4 font-black uppercase tracking-widest text-lg">Peringkat 4 - 100
                    </div>
                    <div class="divide-y-4 divide-black">
                        @foreach ($people->slice(3) as $u)
                            <div class="p-4 flex items-center gap-4 hover:bg-yellow-100 transition-colors">
                                <div
                                    class="w-12 h-12 bg-black text-white font-black flex items-center justify-center text-xl shrink-0">
                                    #{{ $loop->iteration + 3 }}</div>
                                <div
                                    class="w-12 h-12 rounded-full border-2 border-black overflow-hidden bg-gray-200 shrink-0">
                                    <img src="{{ $u->avatarUrl() }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <a href="/u/{{ $u->id }}"
                                        class="font-black text-lg hover:underline truncate block"
                                        style="">{{ $u->name }}</a>
                                    <p class="text-sm font-bold text-gray-600 truncate">{{ $u->headline ?: 'Kreator' }} •
                                        Lvl {{ $u->level() }} ({{ $u->levelTitle() }})</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="font-black text-xl text-amber-500">{{ number_format($u->xp()) }} <span
                                            class="text-xs text-black">SCORE</span></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        <div x-show="tab === 'proyek'" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            style="display: none;">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($works as $p)
                    <div
                        class="{{ ['bg-yellow-400', 'bg-gray-300', 'bg-orange-300'][$loop->index] ?? 'bg-white' }} border-4 border-black p-4 shadow-[6px_6px_0px_0px_#000] hover:-translate-y-2 hover:shadow-[8px_8px_0px_0px_#000] transition-all relative flex flex-col group h-full">
                        <div
                            class="absolute -top-4 -right-4 w-12 h-12 bg-black text-white rounded-full flex items-center justify-center font-black text-xl border-4 border-white shadow-md z-20">
                            #{{ $loop->iteration }}
                        </div>
                        <a href="/project/{{ $p->slug }}"
                            class="block w-full h-40 border-2 border-black bg-gray-200 mb-4 overflow-hidden relative">
                            <img src="{{ $p->thumbUrl() }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute bottom-2 left-2 bg-red-500 text-white font-black px-2 py-1 border-2 border-black flex items-center gap-1 shadow-[2px_2px_0px_0px_#000]">
                                <i class="fa-solid fa-heart"></i> {{ $p->likes_count }}
                            </div>
                        </a>
                        <div class="flex-1 flex flex-col">
                            <a href="/project/{{ $p->slug }}"
                                class="font-black text-xl hover:text-blue-600 line-clamp-2 leading-tight mb-2 uppercase">{{ $p->title }}</a>
                            <div class="mt-auto flex items-center gap-2 border-t-2 border-black border-dashed pt-3">
                                <div class="w-8 h-8 rounded-full border border-black overflow-hidden bg-gray-200 shrink-0">
                                    <img src="{{ $p->user->avatarUrl() }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold truncate">{{ $p->user->name }}</p>
                                    <p class="text-xs text-gray-700 truncate">{{ $p->category }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
@endsection
