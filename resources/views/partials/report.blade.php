@auth
<details class="text-left">
<summary class="cursor-pointer text-xs font-black uppercase underline text-rose-600"><i class="fa-solid fa-flag mr-1"></i>Laporkan</summary>
<form method="POST" action="{{ $action }}" class="mt-2 space-y-2">
@csrf
<label class="block text-xs font-black uppercase">Apa yang dilanggar?
<textarea name="reason" rows="3" maxlength="500" required class="w-full bg-gray-50 border-2 border-black p-2 text-sm font-bold"></textarea></label>
<button class="px-3 py-1.5 border-2 border-black font-black text-xs uppercase bg-rose-500 text-white">Kirim laporan</button>
</form>
</details>
@endauth
