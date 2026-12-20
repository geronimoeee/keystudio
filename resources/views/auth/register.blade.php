<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Key Studio - Daftar</title>
    @verbatim




        <link rel="icon" type="image/svg+xml" href="/images/keystudio.svg">
        <link href="https://api.fontshare.com/v2/css?f[]=clash-display@600,700&f[]=outfit@500,700,900&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Outfit"', 'sans-serif'],
                            display: ['"Clash Display"', 'sans-serif']
                        },
                        colors: {
                            'gen-yellow': '#FFD600',
                            'gen-pink': '#FF90E8',
                            'gen-blue': '#2E9AFF',
                            'gen-lime': '#ADFF02'
                        },
                        boxShadow: {
                            'hard': '6px 6px 0px 0px #000000',
                            'hard-sm': '3px 3px 0px 0px #000000'
                        }
                    }
                }
            }
        </script>

    @endverbatim
</head>

<body
    class="bg-gen-blue min-h-screen flex flex-col justify-center items-center py-10 px-4 relative font-sans overflow-y-auto overflow-x-hidden">

    <div class="absolute inset-0 opacity-20 pointer-events-none"
        style="background-image: repeating-linear-gradient(45deg, #000 0, #000 1px, transparent 0, transparent 50%); background-size: 20px 20px;">
    </div>
    <div
        class="absolute top-5 left-5 w-20 h-20 bg-gen-lime border-4 border-black rounded-none shadow-hard hidden md:block rotate-6">
    </div>
    <div
        class="absolute bottom-5 right-5 w-24 h-24 bg-gen-yellow border-4 border-black rounded-full shadow-hard hidden md:block -rotate-6">
    </div>
    <div class="w-full max-w-lg bg-white border-4 border-black shadow-[10px_10px_0px_0px_#000] relative z-10 my-10">
        <div class="bg-black p-6 border-b-4 border-black flex justify-between items-center">
            <div>
                <h1 class="font-display font-black text-3xl text-white italic uppercase tracking-tighter">
                    JOIN <span class="text-gen-pink">SINI!</span>
                </h1>
                <p class="text-gray-400 text-xs font-bold uppercase">Mulai Karyamu Sekarang</p>
            </div>
            <div
                class="w-12 h-12 bg-white flex items-center justify-center border-4 border-transparent hover:border-gen-pink hover:bg-black hover:text-white transition rounded-full text-black">
                <i class="fa-solid fa-rocket text-xl"></i>
            </div>
        </div>
        <div class="p-8 bg-white">
            <form action="/kreator/register" method="POST" class="space-y-5">
                @csrf
                @if (session('status'))
                    <div class="bg-lime-300 border-4 border-black p-3 font-bold text-sm">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-500 text-white border-4 border-black p-3 font-bold text-sm">
                        {{ $errors->first() }}</div>
                @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="font-black uppercase text-xs mb-1 block">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Siapa nama kerenmu?" required
                            class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white focus:shadow-hard-sm transition placeholder-gray-400">
                    </div>
                    <div>
                        <label class="font-black uppercase text-xs mb-1 block">Jenis Kelamin</label>
                        <select name="gender" required
                            class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white focus:shadow-hard-sm transition placeholder-gray-400 appearance-none">
                            <option value="">Pilih Gender</option>
                            <option value="Laki-laki" @selected(old('gender') === 'Laki-laki')>Laki-laki</option>
                            <option value="Perempuan" @selected(old('gender') === 'Perempuan')>Perempuan</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="font-black uppercase text-xs mb-1 block">Email Gmail</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="namamu@gmail.com"
                        required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white focus:shadow-hard-sm transition placeholder-gray-400">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="font-black uppercase text-xs mb-1 block">Password</label>
                        <input type="password" name="password" placeholder="Min. 8 Karakter" required
                            class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white focus:shadow-hard-sm transition placeholder-gray-400">
                    </div>
                    <div>
                        <label class="font-black uppercase text-xs mb-1 block">Ulangi Password</label>
                        <input type="password" name="password_confirmation" placeholder="Harus sama ya!" required
                            class="w-full bg-gray-50 border-4 border-black p-3 font-bold focus:outline-none focus:bg-white focus:shadow-hard-sm transition placeholder-gray-400">
                    </div>
                </div>
                <div class="bg-yellow-300 border-4 border-black p-4 mt-6">
                    <label class="font-black uppercase text-xs mb-2 block flex items-center gap-2">
                        <i class="fa-solid fa-robot"></i> Verifikasi Anti-Bot
                    </label>
                    <div class="flex items-center gap-4">
                        <div
                            class="bg-black text-white font-black text-xl px-4 py-3 border-4 border-black w-32 text-center">
                            {{ $a }} + {{ $b }} =
                        </div>
                        <input type="number" name="captcha" placeholder="?" required
                            class="w-full bg-white border-4 border-black p-3 text-xl font-black text-center focus:outline-none focus:bg-gray-100 focus:shadow-hard-sm transition">
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-4 mt-6">
                    <button type="submit"
                        class="w-full sm:w-1/2 bg-gen-lime text-black font-black text-xl py-4 border-4 border-black shadow-hard hover:bg-black hover:text-white hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px] transition-all uppercase tracking-widest text-center">
                        DAFTAR
                    </button>
                    <a href="/kreator/login"
                        class="w-full sm:w-1/2 bg-white text-black font-black text-xl py-4 border-4 border-black shadow-hard hover:bg-black hover:text-white hover:shadow-none hover:translate-x-[2px] hover:translate-y-[2px] transition-all uppercase tracking-widest flex items-center justify-center gap-2 text-center">
                        <i class="fa-solid fa-right-to-bracket"></i> LOGIN
                    </a>
                </div>
            </form>
            <div class="mt-8 text-center space-y-2">
                <a href="/"
                    class="block text-xs font-bold text-gray-400 hover:text-black mt-4 underline decoration-2 decoration-gray-300 hover:decoration-black">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    @include('partials.kontur')
</body>

</html>
