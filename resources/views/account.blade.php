@extends('layouts.kreator', ['title' => 'Akun - Key Studio'])
@section('wrap', 'pb-16')
@section('page')
    <div class="max-w-xl mx-auto px-4 py-10 space-y-8">
        <h1 class="text-4xl font-black font-display uppercase border-b-8 border-black pb-4">Akun</h1>
        @if ($errors->any())
            <div class="bg-red-500 text-white border-4 border-black p-3 font-bold text-sm">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="/kreator/account/collab"
            class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000]">
            @csrf
            <input type="hidden" name="open_to_collab" value="0">
            <label class="flex items-center gap-3 font-black uppercase text-sm cursor-pointer"><input type="checkbox"
                    name="open_to_collab" value="1" @checked(auth()->user()->open_to_collab) onchange="this.form.submit()"
                    class="w-5 h-5 accent-black"> Siap menerima kolaborasi / proyek</label>
        </form>
        <div class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000] space-y-4">
            <h2 class="font-black uppercase text-xl">Ganti Password</h2>
            <form method="POST" action="/kreator/account/password" class="space-y-3">
                @csrf
                <div><label class="font-black uppercase text-xs block mb-1">Password sekarang</label><input type="password"
                        name="current_password" required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                </div>
                <div><label class="font-black uppercase text-xs block mb-1">Password baru (minimal 8)</label><input
                        type="password" name="password" required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                </div>
                <div><label class="font-black uppercase text-xs block mb-1">Ulangi password baru</label><input
                        type="password" name="password_confirmation" required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                </div>
                <button
                    class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-black text-white">GANTI
                    PASSWORD</button>
            </form>
        </div>
        <div class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000] space-y-4">
            <h2 class="font-black uppercase text-xl">Ganti Email</h2>
            <p class="text-sm font-bold text-gray-600">Sekarang: {{ auth()->user()->email }}</p>
            <form method="POST" action="/kreator/account/email" class="space-y-3">
                @csrf
                <div><label class="font-black uppercase text-xs block mb-1">Email baru</label><input type="email"
                        name="email" required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                </div>
                <div><label class="font-black uppercase text-xs block mb-1">Password sekarang</label><input type="password"
                        name="current_password" required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                </div>
                <button
                    class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-yellow-400">KIRIM
                    KODE OTP</button>
            </form>
            @if (session('new_email'))
                <form method="POST" action="/kreator/account/email/confirm" class="space-y-3">
                    @csrf
                    <div><label class="font-black uppercase text-xs block mb-1">Kode OTP dari
                            {{ session('new_email') }}</label><input type="text" name="otp" required
                            inputmode="numeric" maxlength="6"
                            class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                    </div>
                    <button
                        class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all bg-lime-400">SIMPAN
                        EMAIL BARU</button>
                </form>
            @endif
        </div>
        @can('admin')
            <div class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000] space-y-4">
                <h2 class="font-black uppercase text-xl">Email Pemulihan</h2>
                <p class="text-sm font-bold text-gray-600">Kode reset password dikirim ke sini. Sekarang:
                    {{ auth()->user()->recovery_email ?: 'belum diisi' }}</p>
                <form method="POST" action="/kreator/account/recovery" class="space-y-3">
                    @csrf
                    <div><label class="font-black uppercase text-xs block mb-1">Email asli</label><input type="email"
                            name="recovery_email" required
                            class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                    </div>
                    <div><label class="font-black uppercase text-xs block mb-1">Password sekarang</label><input type="password"
                            name="current_password" required
                            class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                    </div>
                    <button
                        class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] bg-yellow-400">KIRIM
                        KODE OTP</button>
                </form>
                @if (session('new_recovery'))
                    <form method="POST" action="/kreator/account/recovery/confirm" class="space-y-3">
                        @csrf
                        <div><label class="font-black uppercase text-xs block mb-1">Kode OTP dari
                                {{ session('new_recovery') }}</label><input type="text" name="otp" required
                                inputmode="numeric" maxlength="6"
                                class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white">
                        </div>
                        <button
                            class="px-5 py-3 font-black text-sm uppercase border-4 border-black shadow-[4px_4px_0px_0px_#000] bg-yellow-400">SIMPAN
                            EMAIL PEMULIHAN</button>
                    </form>
                @endif
            </div>
        @endcan
        @cannot('admin')
            <div class="bg-white border-4 border-black p-5 sm:p-6 shadow-[8px_8px_0px_0px_#000] space-y-3">
                <h2 class="font-black uppercase text-xl text-red-600">Hapus Akun</h2>
                <p class="text-sm font-bold text-gray-600">Profil, karya, jasa, foto, ulasan, XP, dan KeyCoins ikut terhapus.
                    Tidak bisa dibatalkan.</p>
                <form method="POST" action="/kreator/account" class="space-y-3"
                    onsubmit="return confirm('Hapus akun dan semua datanya? Tidak bisa dibatalkan.')">
                    @csrf @method('DELETE')
                    <div><label class="font-black uppercase text-xs block mb-1">Password sekarang</label><input type="password"
                            name="current_password" required class="w-full bg-gray-50 border-4 border-black p-3 font-bold">
                    </div>
                    <button class="px-5 py-3 font-black text-sm uppercase border-4 border-black bg-red-500 text-white">Hapus
                        akun saya</button>
                </form>
            </div>
        @endcannot
    </div>
@endsection
