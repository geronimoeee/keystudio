<footer class="bg-black text-white border-t-8 border-blue-500 {{ $gap ?? 'mt-20' }}">
<div class="max-w-7xl mx-auto px-4 sm:px-6 {{ isset($gap) ? '' : 'sm:pl-20' }} py-5 flex flex-col sm:flex-row items-center justify-between gap-4">
<div class="text-center sm:text-left">
<p class="font-display font-black italic text-xl leading-none">KEY STUDIO<span class="text-yellow-400">.</span></p>
<p class="mt-1.5 text-[10px] font-mono font-bold uppercase tracking-widest text-gray-500">&copy; {{ date('Y') }} Key Studio &middot; Made with <i class="fa-solid fa-bolt text-yellow-400"></i> by Kaka</p>
</div>
<div class="flex gap-3">
@foreach ([['fa-brands fa-instagram', 'Instagram', 'hover:bg-pink-500'], ['fa-brands fa-x-twitter', 'Twitter/X', 'hover:bg-sky-500'], ['fa-brands fa-linkedin', 'LinkedIn', 'hover:bg-blue-600'], ['fa-brands fa-youtube', 'YouTube', 'hover:bg-red-600'], ['fa-brands fa-github', 'GitHub', 'hover:bg-gray-700']] as [$icon, $name, $hover])
<a @if ($link = $hubLinks[$icon] ?? null) href="{{ $link }}" target="_blank" rel="noopener" @else style="opacity:.4" @endif title="{{ $name }}" aria-label="{{ $name }}"
    class="w-10 h-10 bg-white text-black flex items-center justify-center shadow-[2px_2px_0px_0px_#333] transition-all hover:-translate-y-1 hover:text-white {{ $hover }}"><i class="{{ $icon }}"></i></a>
@endforeach
</div>
</div>
</footer>
