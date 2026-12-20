<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Key Studio - Login</title>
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
    class="bg-gen-yellow min-h-screen flex flex-col justify-center items-center py-10 px-4 relative font-sans overflow-y-auto overflow-x-hidden">

    <div class="absolute inset-0 opacity-10 pointer-events-none"
        style="background-image: radial-gradient(#000 2px, transparent 2px); background-size: 30px 30px;">
    </div>
    <div
        class="absolute top-10 left-10 w-24 h-24 bg-gen-pink border-4 border-black rounded-full animate-bounce hidden md:block">
    </div>
    <div class="absolute bottom-10 right-10 w-32 h-32 bg-gen-blue border-4 border-black rotate-12 hidden md:block">
    </div>
    <div class="w-full max-w-md bg-white border-4 border-black shadow-hard relative z-10">
        <div class="bg-black p-6 text-center border-b-4 border-black relative overflow-hidden group">
            <div
                class="absolute top-0 left-0 w-full h-1 bg-gen-lime group-hover:h-full transition-all duration-500 opacity-20">
            </div>
            <a href="/" class="inline-block relative z-10">
                <h1 class="font-display font-black text-4xl text-white italic tracking-tighter uppercase">
                    LOGIN <span class="text-gen-lime">DULU</span>
                </h1>
                <p class="text-gray-400 text-xs font-bold tracking-widest mt-1">KEY STUDIO CREATOR AREA</p>
            </a>
        </div>
        <div class="p-8">
            <form action="/kreator/login" method="POST" class="space-y-6">
                @csrf
                @if (session('status'))
                    <div class="bg-lime-300 border-4 border-black p-3 font-bold text-sm">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-500 text-white border-4 border-black p-3 font-bold text-sm">
                        {{ $errors->first() }}</div>
                @endif
                <div class="group">
                    <label class="block font-black text-sm uppercase mb-2 group-hover:text-gen-blue transition-colors">
                        <i class="fa-solid fa-envelope mr-1"></i> Email Akun / Kreator
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                        required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold text-lg focus:outline-none focus:bg-white focus:shadow-hard-sm focus:-translate-y-1 transition-all placeholder-gray-400">
                </div>
                <div class="group">
                    <div class="flex justify-between items-end mb-2">
                        <label class="block font-black text-sm uppercase group-hover:text-gen-blue transition-colors">
                            <i class="fa-solid fa-key mr-1"></i> Password
                        </label>
                        <a href="/kreator/forgot-password"
                            class="text-xs font-bold text-gray-500 hover:text-black underline decoration-gray-300 hover:decoration-black transition">
                            Lupa Password?
                        </a>
                    </div>
                    <input type="password" name="password" placeholder="••••••••" required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold text-lg focus:outline-none focus:bg-white focus:shadow-hard-sm focus:-translate-y-1 transition-all placeholder-gray-400">
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" value="1" checked
                            class="w-5 h-5 accent-black rounded border-2 border-black cursor-pointer">
                        <span class="font-bold text-xs uppercase tracking-wide text-gray-800">Ingat Saya (Tetap
                            Login)</span>
                    </label>
                </div>
                <div class="bg-yellow-300 border-4 border-black p-4">
                    <label class="font-black uppercase text-xs mb-2 block flex items-center gap-2">
                        <i class="fa-solid fa-robot"></i> Verifikasi Anti-Bot
                    </label>
                    <div class="flex items-center gap-4">
                        <div
                            class="bg-black text-white font-black text-xl px-4 py-3 border-4 border-black w-32 text-center">
                            {{ $a }} + {{ $b }} =
                        </div>
                        <input type="number" name="captcha" placeholder="?" required
                            class="w-full bg-white border-4 border-black p-3 text-xl font-black text-center focus:outline-none focus:bg-gray-100 focus:shadow-hard-sm focus:-translate-y-1 transition-all">
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="submit"
                        class="w-full sm:w-1/2 bg-black text-white font-black text-xl py-4 border-4 border-black hover:bg-gen-lime hover:text-black hover:shadow-hard transition-all uppercase tracking-widest flex items-center justify-center gap-2 group">
                        GAS MASUK <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </button>
                    <a href="/kreator/register"
                        class="w-full sm:w-1/2 bg-gen-yellow text-black font-black text-xl py-4 border-4 border-black hover:bg-black hover:text-white hover:shadow-hard transition-all uppercase tracking-widest flex items-center justify-center gap-2 text-center">
                        <i class="fa-solid fa-user-plus"></i> DAFTAR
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
