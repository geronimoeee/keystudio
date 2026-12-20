@extends('layouts.kreator', ['title' => 'Jasa & Wirausaha - Key Studio'])
@section('page')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <p class="flex gap-2 mb-2 text-[10px] font-black uppercase"><span
                    class="bg-amber-400 border-2 border-black px-2 py-0.5"><i
                        class="fa-solid fa-store mr-1"></i>Kreatorpreneur Hub</span><span
                    class="bg-lime-400 border-2 border-black px-2 py-0.5">100% Karya Asli</span></p>
            <h1
                class="inline-block bg-white border-4 border-black px-3 py-1 text-2xl sm:text-4xl font-black italic uppercase shadow-[4px_4px_0px_0px_#000]">
                Jasa &amp; Wirausaha Kreator</h1>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="/u/{{ auth()->id() }}"
                class="px-4 py-1.5 bg-white border-4 border-black font-black text-sm uppercase shadow-[3px_3px_0px_0px_#000]"><i
                    class="fa-solid fa-arrow-up-right-from-square mr-1"></i> Lihat di profil</a>
            <a href="/kreator/services/create"
                class="px-6 py-2.5 bg-yellow-400 border-4 border-black font-black text-sm uppercase shadow-[3px_3px_0px_0px_#000]"><i
                    class="fa-solid fa-plus mr-1"></i> Tambah Jasa / Produk</a>
        </div>
    </div>
    <div class="flex gap-4 bg-blue-50 border-4 border-black p-5 mb-8 shadow-[6px_6px_0px_0px_#000]">
        <span class="w-12 h-12 shrink-0 bg-blue-600 text-white border-2 border-black flex items-center justify-center"><i
                class="fa-solid fa-scale-balanced"></i></span>
        <div>
            <h2 class="font-black uppercase text-lg">Pedoman etika &amp; monetisasi kreator</h2>
            <p class="text-sm leading-5 font-medium text-gray-700 mt-1">Etalase ini untuk menerima proyek freelance
                profesional, menjual produk UMKM mandiri, atau menyediakan jasa bimbingan resmi. <strong
                    class="bg-red-100 text-red-600 border border-red-300 px-1 uppercase">Dilarang keras</strong>
                memperjualbelikan karya jiplakan, jasa joki tugas, penipuan, atau jasa ilegal.</p>
        </div>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @foreach ([['Total listing', $services->count(), 'fa-boxes-stacked', 'text-yellow-400', 'text-black', '#facc15'], ['Aktif & disetujui', $services->where('verified', true)->count(), 'fa-circle-check', 'text-lime-400', 'text-emerald-600', '#a3e635'], ['Total dilihat', $services->sum('views'), 'fa-eye', 'text-blue-400', 'text-blue-600', '#60a5fa'], ['WhatsApp leads', $services->sum(fn($s) => $s->contacts->count()), 'fa-brands fa-whatsapp', 'text-emerald-400', 'text-emerald-500', '#34d399']] as [$text, $value, $icon, $tint, $colour, $shadow])
            <div class="relative bg-white border-4 border-black p-5" style="box-shadow: 4px 4px 0 0 {{ $shadow }}">
                <p class="text-[10px] font-black uppercase text-gray-500">{{ $text }}</p>
                <p class="mt-3 text-3xl font-black {{ $colour }}">{{ $value }}</p>
                <i
                    class="{{ str_contains($icon, 'fa-brands') ? $icon : 'fa-solid ' . $icon }} absolute right-4 bottom-4 text-lg {{ $tint }}"></i>
            </div>
        @endforeach
    </div>
    <div class="bg-white border-4 border-black p-6 shadow-[8px_8px_0px_0px_#000]">
        <div class="flex items-center justify-between gap-3 pb-4 mb-5 border-b-4 border-black">
            <h2 class="text-xl font-black uppercase">Daftar penawaran jasa &amp; produk Anda</h2><span
                class="text-[10px] font-mono font-bold text-gray-500 uppercase">Total: {{ $services->count() }} item</span>
        </div>
        @include('partials.my-service-rows')
    </div>
@endsection
