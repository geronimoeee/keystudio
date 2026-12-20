@extends('layouts.kreator', ['title' => ($service->exists ? 'Edit' : 'Tawarkan') . ' Jasa - Key Studio'])
@section('wrap', 'pb-16')
@section('page')
    <script src="/js/foto.js">
    </script>
    <div class="max-w-3xl mx-auto px-4 py-10">
        <form method="POST" action="/kreator/services{{ $service->exists ? '/' . $service->slug : '' }}"
            enctype="multipart/form-data"
            class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000] space-y-4">
            @csrf
            @if ($service->exists)
                @method('PUT')
            @endif
            <h1 class="text-3xl font-black font-display uppercase border-b-4 border-black pb-3">
                {{ $service->exists ? 'Edit Jasa' : 'Tawarkan Jasa / Produk' }}</h1>
            @if ($service->verified && !auth()->user()->can('admin'))
                <p class="border-4 border-black bg-yellow-200 p-3 font-bold text-sm">Jasa ini sudah tayang. Mengubah apa pun
                    selain harga akan menyembunyikannya sampai diverifikasi ulang.</p>
            @endif
            @if ($errors->any())
                <div class="bg-red-500 text-white border-4 border-black p-3 font-bold text-sm">{{ $errors->first() }}</div>
            @endif
            <div><label class="font-black uppercase text-xs block mb-1">Nama jasa / produk</label><input type="text"
                    name="title" value="{{ old('title', $service->title) }}" required
                    class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white"></div>
            <div class="grid md:grid-cols-2 gap-4">
                @foreach (['category' => ['Kategori', \App\Models\Service::CATEGORIES], 'price_type' => ['Jenis harga', \App\Models\Service::PRICE_TYPES]] as $f => [$label, $options])
                    <div><label class="font-black uppercase text-xs block mb-1">{{ $label }}</label><select
                            name="{{ $f }}"
                            class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                            @foreach ($options as $value => $text)
                                <option value="{{ $value }}" @selected(old($f, $service->$f) === $value)>{{ $text }}
                                </option>
                            @endforeach
                        </select></div>
                @endforeach
            </div>
            <div><label class="font-black uppercase text-xs block mb-1">Harga (angka saja, kosongkan kalau
                    nego)</label><input type="number" name="price" value="{{ old('price', $service->price ?: null) }}"
                    min="1"
                    class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white"></div>
            <div><label class="font-black uppercase text-xs block mb-1">Deskripsi</label>
                <textarea name="description" rows="6" required
                    class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">{{ old('description', $service->description) }}</textarea>
            </div>
            <div><label class="font-black uppercase text-xs block mb-1">Nomor WhatsApp (tampil ke pengunjung)</label><input
                    type="text" name="whatsapp" value="{{ old('whatsapp', $service->whatsapp) }}" required
                    placeholder="08xxxxxxxxxx"
                    class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white"></div>
            <div><label class="font-black uppercase text-xs block mb-1">Foto (maks 2 MB)</label><input type="file"
                    name="thumbnail" accept="image/*" onchange="kecilkanFoto(this, 1600, 1048576)"
                    class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white"></div>
            <div><label class="font-black uppercase text-xs block mb-1">Foto galeri (maks 5, masing-masing 1,4
                    MB)</label><input type="file" name="screenshots[]" multiple accept="image/*"
                    onchange="kecilkanFoto(this, 1600, 1048576)"
                    class="w-full bg-gray-50 border-4 border-black p-3 font-bold"></div>
            <div><label class="font-black uppercase text-xs block mb-1">Link video YouTube (opsional)</label><input
                    type="url" name="youtube_url" value="{{ old('youtube_url', $service->youtube_url) }}"
                    placeholder="https://youtu.be/..." class="w-full bg-gray-50 border-4 border-black p-3 font-bold"></div>
            <button
                class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-lime-400">SIMPAN</button>
        </form>
    </div>
@endsection
