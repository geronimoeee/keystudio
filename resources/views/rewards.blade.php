@extends('layouts.kreator', ['title' => 'Rewards Hub - Key Studio'])
@section('wrap', 'pb-16')
@section('page')
    <div class="max-w-6xl mx-auto px-4 py-10 space-y-8">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b-8 border-black pb-4">
            <h1 class="text-4xl md:text-6xl font-black font-display uppercase">Rewards Hub</h1>
            <span class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-yellow-400 text-base"><i
                    class="fa-solid fa-coins"></i> {{ number_format($coins) }} KeyCoins</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($rewards as $reward)
                <div class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000] flex flex-col gap-3">
                    <span
                        class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-yellow-400 self-start">{{ $reward->kindLabel() }}</span>
                    <h2 class="text-xl font-black uppercase">{{ $reward->name }}</h2>
                    <p class="font-medium text-sm flex-1">{{ $reward->description }}</p>
                    @if (in_array($reward->id, $owned) && $reward->kind === 'download')
                        <a href="{{ $reward->value }}" target="_blank" rel="noopener"
                            class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-emerald-400 text-center">UNDUH</a>
                    @else
                        <form method="POST" action="/kreator/rewards/{{ $reward->id }}">@csrf @if (in_array($reward->id, $worn))
                                <input type="hidden" name="off" value="1">
                            @endif
                            <button
                                class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all w-full {{ in_array($reward->id, $owned) ? 'bg-white' : 'bg-lime-400' }}">{{ in_array($reward->id, $worn) ? 'LEPAS' : (in_array($reward->id, $owned) ? 'PAKAI' : 'TUKAR ' . $reward->cost . ' COINS') }}</button>
                        </form>
                    @endif
                </div>
            @empty
                <p
                    class="col-span-full border-4 border-dashed border-gray-300 p-10 text-center font-black uppercase text-gray-500">
                    Belum ada hadiah.</p>
            @endforelse
        </div>
    </div>
@endsection
