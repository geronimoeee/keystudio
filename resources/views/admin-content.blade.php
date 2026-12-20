@extends('layouts.hub', ['title' => 'Kelola ' . $label . ' - Key Studio', 'active' => $kind])
@section('hub')
    <script src="/js/foto.js">
    </script>
    <div class="flex flex-wrap items-center justify-between gap-4 border-b-8 border-black pb-4">
        <h1 class="text-4xl font-black font-display uppercase">Kelola {{ $label }}</h1>
    </div>
    <div class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000]">
        @forelse ($items as $row)
            <div class="flex flex-wrap items-center gap-3 p-3 border-2 border-black mb-3">
                <span class="flex-1 font-black uppercase text-sm">{{ $row->title ?? $row->name }}</span>
                <a href="/admin/content/{{ $kind }}?edit={{ $row->id }}"
                    class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-yellow-300">Edit</a>
                <form method="POST" action="/admin/content/{{ $kind }}/{{ $row->id }}"
                    onsubmit="return confirm('Hapus permanen?')">@csrf @method('DELETE')<button
                        class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-red-500 text-white">Hapus</button>
                </form>
            </div>
        @empty
            <p class="font-bold text-gray-500">Belum ada data.</p>
        @endforelse
    </div>
    <form method="POST" action="/admin/content/{{ $kind }}{{ $item->exists ? '/' . $item->id : '' }}"
        enctype="multipart/form-data"
        class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000] space-y-4">
        @csrf
        <h2 class="font-black uppercase text-xl">{{ $item->exists ? 'Edit' : 'Tambah' }} {{ $label }}</h2>
        @foreach ($fields as $name => $f)
            @php $value = old($name, $name === 'starts_on' ? $item->starts_on?->format('Y-m-d') : $item->$name); @endphp
            <div><label class="font-black uppercase text-xs block mb-1">{{ $f[0] }}</label>
                @if ($f[1] === 'textarea')
                    <textarea name="{{ $name }}" rows="10"
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">{{ $value }}</textarea>
                @elseif ($f[1] === 'select')
                    <select name="{{ $name }}"
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                        @foreach ($f[3] as $key => $text)
                            <option value="{{ $key }}" @selected($value === $key)>{{ $text }}</option>
                        @endforeach
                    </select>
                @elseif ($f[1] === 'file')
                    <input type="file" name="{{ $name }}" accept="image/*" onchange="kecilkanFoto(this, 1600)"
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                @else
                    <input type="{{ $f[1] }}" name="{{ $name }}" value="{{ $value }}"
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                @endif
            </div>
        @endforeach
        <button
            class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-lime-400">SIMPAN</button>
    </form>
@endsection
