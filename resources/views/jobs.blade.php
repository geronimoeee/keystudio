@extends('layouts.kreator', ['title' => 'Lowongan - Key Studio'])
@section('wrap', 'pb-16')
@section('page')
    <div class="max-w-4xl mx-auto px-4 py-10 space-y-8">
        <h1 class="text-4xl md:text-6xl font-black font-display uppercase border-b-8 border-black pb-4">Lowongan &amp; Proyek
        </h1>
        @forelse ($vacancies as $v)
            <div id="lowongan-{{ $v->id }}"
                class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000]">
                <h2 class="text-xl font-black uppercase">{{ $v->title }}</h2>
                <p class="text-xs font-bold text-gray-500 uppercase mb-2">{{ $v->company ?: $v->user->name }} •
                    {{ $v->created_at->translatedFormat('d M Y') }}@if ($v->budget)
                        • {{ $v->budget }}
                    @endif
                </p>
                <p class="font-medium whitespace-pre-line mb-3">{{ $v->description }}</p>
                <div class="flex gap-3"><a href="{{ \App\Support\Wa::url($v->whatsapp) }}" target="_blank" rel="noopener"
                        class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-emerald-400"><i
                            class="fa-brands fa-whatsapp"></i> Hubungi</a>
                    @if ($v->user_id === auth()->id() || auth()->user()->can('admin'))
                        <form method="POST" action="/kreator/jobs/{{ $v->id }}"
                            onsubmit="return confirm('Hapus lowongan ini?')">@csrf @method('DELETE')<button
                                class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-red-500 text-white">Hapus</button>
                        </form>
                    @endif
                </div>
                @if ($v->user_id !== auth()->id())
                    @include('partials.report', ['action' => '/kreator/jobs/' . $v->id . '/report'])
                @endif
            </div>
            @empty
                <p class=" border-4 border-dashed border-gray-300 p-10 text-center font-black uppercase text-gray-500">Belum ada
                    lowongan.</p>
            @endforelse
            {{ $vacancies->links() }}
            @if (request()->query('lowongan'))
                <a href="/kreator/jobs" class="inline-block font-black uppercase text-xs underline">Lihat semua lowongan</a>
            @endif
            <form method="POST" action="/kreator/jobs"
                class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000] space-y-4">
                @csrf
                <h2 class="font-black uppercase text-xl">Pasang Lowongan</h2>
                @if ($errors->any())
                    <div class="bg-red-500 text-white border-4 border-black p-3 font-bold text-sm">{{ $errors->first() }}</div>
                @endif
                <div><label class="font-black uppercase text-xs block mb-1">Posisi / proyek</label><input type="text"
                        name="title" value="{{ old('title', '') }}" required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white"></div>
                <div><label class="font-black uppercase text-xs block mb-1">Nama usaha (boleh kosong)</label><input
                        type="text" name="company" value="{{ old('company', '') }}"
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white"></div>
                <div><label class="font-black uppercase text-xs block mb-1">Deskripsi</label>
                    <textarea name="description" rows="4" required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">{{ old('description', '') }}</textarea>
                </div>
                <div><label class="font-black uppercase text-xs block mb-1">Bayaran (boleh kosong)</label><input type="text"
                        name="budget" value="{{ old('budget', '') }}"
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white"></div>
                <div><label class="font-black uppercase text-xs block mb-1">Nomor WhatsApp</label><input type="text"
                        name="whatsapp" value="{{ old('whatsapp', '') }}" required placeholder="08xxxxxxxxxx"
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white"></div>
                <button
                    class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-lime-400">PASANG</button>
            </form>
        </div>
    @endsection
