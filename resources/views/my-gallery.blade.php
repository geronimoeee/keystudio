@extends('layouts.kreator', ['title' => 'Galeri Foto - Key Studio'])
@section('wrap', 'max-w-[1344px] px-4 sm:px-8 pt-8 pb-16')
@section('page')
    <script src="/js/foto.js"></script>
    <div class="space-y-6">
        <div
            class="flex flex-wrap items-center justify-between gap-3 bg-white border-4 border-black p-6 shadow-[6px_6px_0px_0px_#000]">
            <div>
                <h1 class="text-3xl font-black uppercase"><i class="fa-solid fa-images text-teal-500 mr-2"></i>Galeri Foto
                </h1>
                <p class="mt-1 text-sm font-bold text-gray-500">Unggah foto kegiatan, setup meja kerja, atau dokumentasi
                    karyamu. Maksimal {{ $max }} foto.</p>
            </div>
            <span
                class="bg-yellow-300 border-2 border-black px-4 py-2.5 text-xs font-black shadow-[2px_2px_0px_0px_#000]">{{ $photos->count() }}
                / {{ $max }} FOTO</span>
        </div>
        <form method="POST" action="/kreator/photos" enctype="multipart/form-data"
            class="bg-white border-4 border-black p-6 shadow-[6px_6px_0px_0px_#000]">@csrf
            <h2 class="text-xl font-black uppercase mb-5">Unggah foto baru</h2>
            @error('photo')
                <p role="alert" class="mb-3 text-red-600 font-bold text-sm">{{ $message }}</p>
            @enderror
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div><label for="photo" class="font-black uppercase text-xs block mb-2">Pilih foto (max
                        5MB)</label><input id="photo" type="file" name="photo"
                        accept="image/png,image/jpeg,image/webp" onchange="kecilkanFoto(this, 1600)" required
                        class="w-full border-2 border-black bg-gray-50 p-2.5 text-sm font-mono"></div>
                <div><label for="caption" class="font-black uppercase text-xs block mb-2">Keterangan / caption
                        (opsional)</label><input id="caption" name="caption" maxlength="150"
                        placeholder="Contoh: Juara 1 Hackathon 2026"
                        class="w-full border-2 border-black p-2.5 text-sm font-mono"></div>
            </div>
            <button @disabled($photos->count() >= $max)
                class="px-8 py-2.5 bg-teal-300 border-2 border-black font-black text-sm uppercase shadow-[3px_3px_0px_0px_#000] disabled:opacity-50"><i
                    class="fa-solid fa-upload mr-1"></i> Unggah Foto</button>
        </form>
        @if ($photos->isEmpty())
            <div class="border-4 border-dashed border-gray-300 bg-gray-100 px-6 py-[54px] text-center">
                <i class="fa-solid fa-images text-5xl text-gray-400"></i>
                <p class="mt-3 text-xl font-black uppercase text-gray-500">Belum ada foto</p>
                <p class="text-sm font-bold text-gray-400">Unggah foto pertamamu agar profilmu lebih menarik!</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($photos as $photo)
                    <figure class="bg-white border-4 border-black">
                        <a href="/uploads/{{ $photo->path }}" target="_blank"><img src="/uploads/{{ $photo->path }}"
                                alt="{{ $photo->caption }}" class="w-full aspect-square object-cover"></a>
                        <figcaption class="p-2 text-xs font-bold flex justify-between gap-2">
                            <span>{{ $photo->caption }}</span>
                            <form method="POST" action="/kreator/photos/{{ $photo->id }}"
                                onsubmit="return confirm('Hapus foto ini?')">@csrf @method('DELETE')<button
                                    class="text-red-600 font-black">Hapus</button></form>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @endif
    </div>
@endsection
