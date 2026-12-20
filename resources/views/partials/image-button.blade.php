<form method="POST" action="/kreator/profile/image" enctype="multipart/form-data" class="{{ $place }}">
@csrf
@if (($style ?? '') === 'cover')
<label class="cursor-pointer flex flex-col items-center gap-3 text-white">
<i class="fa-solid fa-camera text-4xl drop-shadow-[2px_2px_0px_#000]" aria-hidden="true"></i>
<span class="bg-white text-black font-black text-sm uppercase px-4 py-2 border-2 border-black hover:bg-lime-300">{{ $label }}</span>
<input type="file" name="{{ $field }}" accept="image/jpeg,image/png,image/webp" class="sr-only" onchange="kecilkanFoto(this, {{ $side }}).then(() => this.form.submit())">
</label>
@elseif (($style ?? '') === 'pencil')
<label class="cursor-pointer flex items-center justify-center w-12 h-12 rounded-full bg-yellow-400 text-black text-lg border-2 border-black hover:bg-lime-300 focus-within:ring-4 focus-within:ring-blue-500" title="{{ $label }}">
<i class="fa-solid fa-pencil" aria-hidden="true"></i><span class="sr-only">{{ $label }}</span>
<input type="file" name="{{ $field }}" accept="image/jpeg,image/png,image/webp" class="sr-only" onchange="kecilkanFoto(this, {{ $side }}).then(() => this.form.submit())">
</label>
@else
<label class="cursor-pointer flex items-center gap-2 bg-yellow-300 text-black font-black text-xs uppercase px-3 py-2 border-2 border-black shadow-[3px_3px_0px_0px_#000] hover:bg-lime-300 focus-within:ring-4 focus-within:ring-blue-500">
<i class="fa-solid fa-camera"></i> {{ $label }}
<input type="file" name="{{ $field }}" accept="image/jpeg,image/png,image/webp" class="sr-only" onchange="kecilkanFoto(this, {{ $side }}).then(() => this.form.submit())">
</label>
@endif
</form>
