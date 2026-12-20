<button wire:click="toggleFollow"
    class="flex items-center justify-center gap-2 w-full py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all cursor-pointer {{ $following ? 'bg-white text-black' : 'bg-blue-600 text-white hover:bg-blue-700' }}">
    <i class="fa-solid {{ $following ? 'fa-user-check' : 'fa-user-plus' }}"></i>
    {{ $following ? 'MENGIKUTI' : 'IKUTI KREATOR / FOLLOW' }}
</button>
