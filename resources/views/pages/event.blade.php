@extends('layouts.app', ['title' => 'Event – Key Studio'])
@section('content')
    <div class="bg-black text-white py-3 border-b-4 border-black overflow-hidden relative z-20 whitespace-nowrap">
        <div class="inline-flex animate-marquee font-black uppercase tracking-widest text-sm">
            @for ($i = 0; $i < 10; $i++)
                <span class="mx-8 flex items-center gap-4">👾 PRESS START <span class="text-yellow-400">///</span> EVENT &amp;
                    PAMERAN <span class="text-blue-500">///</span> KEY STUDIO <span class="text-red-500">///</span></span>
            @endfor
        </div>
    </div>
    <section
        class="relative min-h-[90vh] flex flex-col items-center justify-center bg-yellow-400 border-b-8 border-black pt-16 pb-24">
        <div
            class="absolute inset-0 pointer-events-none opacity-20 bg-[radial-gradient(#000_1px,transparent_1px)] [background-size:8px_8px]">
        </div>
        <div class="max-w-6xl mx-auto px-6 w-full relative z-10 flex flex-col items-center gap-16">
            <h1 class="sr-only">Event &amp; Pameran</h1>
            @forelse ($upcoming as $e)
                <article
                    class="relative bg-white border-8 border-black shadow-[16px_16px_0px_0px_#000] flex flex-col md:flex-row w-full max-w-5xl group transform hover:-translate-y-2 transition-transform duration-500">
                    <div
                        class="md:w-5/12 min-h-[320px] bg-black p-8 flex flex-col items-center justify-center relative overflow-hidden border-b-8 md:border-b-0 md:border-r-8 border-black">
                        @if ($e->image)
                            <img src="/uploads/{{ $e->image }}" alt="{{ $e->title }}"
                                class="w-full h-full object-cover absolute inset-0 opacity-60 group-hover:scale-110 group-hover:opacity-90 transition duration-700">
                        @endif
                        <div class="absolute inset-0 bg-black/40 z-10"></div>
                        <div class="relative z-20 text-center">
                            <div
                                class="bg-yellow-400 text-black font-black text-2xl uppercase border-4 border-black px-6 py-2 transform -rotate-6 shadow-[6px_6px_0px_0px_#000] mb-6">
                                VIP PASS</div>
                            <i
                                class="fa-solid fa-gamepad text-6xl text-white drop-shadow-[4px_4px_0px_#000] animate-bounce"></i>
                        </div>
                    </div>
                    <div
                        class="md:w-7/12 p-8 md:p-12 flex flex-col justify-between relative bg-white bg-[radial-gradient(#000_1px,transparent_1px)] [background-size:20px_20px]">
                        <div
                            class="absolute top-0 right-10 w-8 h-8 bg-yellow-400 border-x-4 border-b-4 border-black -translate-y-2">
                        </div>
                        <div>
                            <div class="flex flex-wrap gap-2 mb-6">
                                <div
                                    class="inline-block bg-black text-white border-4 border-black px-4 py-2 font-black text-sm md:text-base uppercase transform rotate-1 shadow-[4px_4px_0px_0px_#000]">
                                    <i class="fa-regular fa-calendar text-gray-500 mr-1"></i>
                                    {{ $e->starts_on->translatedFormat('d M Y') }}</div>
                                <div
                                    class="inline-block bg-yellow-400 text-black border-4 border-black px-4 py-2 font-black text-sm md:text-base uppercase transform -rotate-1 shadow-[4px_4px_0px_0px_#000]">
                                    📍 {{ $e->location }}</div>
                            </div>
                            <h2
                                class="text-4xl sm:text-5xl md:text-6xl font-black uppercase leading-[0.95] tracking-tight mb-6 break-words">
                                {{ $e->title }}</h2>
                            <div
                                class="text-lg md:text-xl font-bold mb-8 leading-snug bg-white border-2 border-black p-4 shadow-[4px_4px_0px_0px_#000]">
                                {{ $e->subtitle }}
                                <span
                                    class="text-sm font-normal mt-2 block font-mono text-gray-700 whitespace-pre-line">{{ $e->description }}</span>
                            </div>
                            @if ($e->tags)
                                <div class="flex flex-wrap gap-3 mb-8">
                                    @foreach (array_filter(array_map('trim', explode(',', $e->tags))) as $tag)
                                        <span
                                            class="px-3 py-1 bg-white border-2 border-black text-black font-black uppercase text-xs shadow-[2px_2px_0px_0px_#000]">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div
                            class="mt-auto pt-6 border-t-8 border-black border-dashed flex flex-col sm:flex-row justify-between items-center gap-6">
                            <div class="font-mono text-lg md:text-xl font-black tracking-[0.2em]">NO.
                                {{ $e->starts_on->format('md') }}-{{ str_pad($e->id, 4, '0', STR_PAD_LEFT) }}</div>
                            @if ($e->link)
                                <a href="{{ $e->link }}" target="_blank" rel="noopener"
                                    class="w-full sm:w-auto px-8 py-4 bg-lime-400 text-black font-black text-xl uppercase border-4 border-black shadow-[6px_6px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all text-center flex items-center justify-center gap-3">Tukar
                                    Tiket <i class="fa-solid fa-ticket"></i></a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <p
                    class="w-full max-w-5xl bg-white border-8 border-black shadow-[16px_16px_0px_0px_#000] p-12 text-center font-black uppercase text-2xl">
                    Belum ada event.</p>
            @endforelse
            @if ($past->isNotEmpty())
                <div class="w-full max-w-5xl">
                    <h2 class="text-2xl font-black uppercase mb-4">Sudah lewat</h2>
                    @foreach ($past as $e)
                        <div class="border-4 border-black p-3 mb-2 font-bold bg-white">
                            {{ $e->starts_on->translatedFormat('d M Y') }} — {{ $e->title }}</div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
    <section id="kabar" class="py-20 bg-black text-white text-center border-t-4 border-black relative overflow-hidden">
        <div class="relative z-10 max-w-4xl mx-auto px-6">
            <h2 class="text-5xl md:text-7xl font-black uppercase mb-8 leading-none">More Exhibitions <br><span
                    class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-500">Loading...</span>
            </h2>
            <form method="post" action="/event/notify" class="inline-block p-2 bg-white transform rotate-1">@csrf
                <button
                    class="px-10 py-4 bg-black text-white font-black text-xl uppercase border-4 border-black hover:bg-yellow-400 hover:text-black transition-all">{{ auth()->user()?->event_alerts ? 'Berhenti dikabari' : 'Get Notified' }}</button>
            </form>
            @if (auth()->user()?->event_alerts)
                <p class="font-bold mt-4 text-lime-400">Kamu akan dapat notifikasi saat ada event baru.</p>
            @endif
        </div>
    </section>
@endsection
