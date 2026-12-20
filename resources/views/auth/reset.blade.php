<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Key Studio - Password Baru</title>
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
    class="bg-gen-pink min-h-screen flex flex-col justify-center items-center py-10 px-4 relative font-sans overflow-y-auto overflow-x-hidden">

    <div class="absolute inset-0 opacity-10 pointer-events-none"
        style="background-image: radial-gradient(#000 2px, transparent 2px); background-size: 30px 30px;">
    </div>
    <div class="w-full max-w-md bg-white border-4 border-black shadow-hard relative z-10">
        <div class="bg-black p-6 text-center border-b-4 border-black relative overflow-hidden group">
            <div
                class="absolute top-0 left-0 w-full h-1 bg-gen-blue group-hover:h-full transition-all duration-500 opacity-20">
            </div>
            <a href="/" class="inline-block relative z-10">
                <h1 class="font-display font-black text-4xl text-white italic tracking-tighter uppercase">
                    LUPA <span class="text-gen-blue">PASSWORD?</span>
                </h1>
                <p class="text-gray-400 text-xs font-bold tracking-widest mt-1">SANTUY, BISA DI-RESET</p>
            </a>
        </div>
        <div class="p-8">
            <p class="font-bold text-sm text-gray-600 mb-6 text-center">Masukkan kode OTP dari email, lalu buat password
                baru (minimal 8 karakter). Kalau email tidak ada di kotak masuk, cek folder <strong>Spam</strong>.</p>
            <form action="/kreator/reset-password" method="POST" class="space-y-6">
                @csrf
                @if (session('status'))
                    <div class="bg-lime-300 border-4 border-black p-3 font-bold text-sm">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-500 text-white border-4 border-black p-3 font-bold text-sm">
                        {{ $errors->first() }}</div>
                @endif
                <div><label class="block font-black text-sm uppercase mb-2">Email</label><input type="email"
                        name="email" value="{{ old('email', session('otp_email')) }}" required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold text-lg"></div>
                <div><label class="block font-black text-sm uppercase mb-2">Kode OTP 6 Angka</label><input
                        type="text" name="otp" value="{{ old('otp') }}" required inputmode="numeric"
                        autocomplete="one-time-code"
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold text-lg"></div>
                <div><label class="block font-black text-sm uppercase mb-2">Password Baru</label><input type="password"
                        name="password" value="" required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold text-lg"></div>
                <div><label class="block font-black text-sm uppercase mb-2">Ulangi Password</label><input
                        type="password" name="password_confirmation" value="" required
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold text-lg"></div>
                <button type="submit"
                    class="w-full bg-black text-white font-black text-xl py-4 border-4 border-transparent hover:bg-gen-blue hover:text-black hover:border-black hover:shadow-hard transition-all uppercase tracking-widest flex items-center justify-center gap-2 group">
                    <i
                        class="fa-solid fa-paper-plane group-hover:-translate-y-1 group-hover:translate-x-1 transition-transform"></i>
                    SIMPAN PASSWORD
                </button>
            </form>
            <div class="mt-8 text-center space-y-2">
                <a href="/kreator/forgot-password" class="block text-xs font-bold underline">Kode tidak sampai atau
                    hangus? Kirim ulang</a>
                <a href="/kreator/login"
                    class="block text-xs font-bold text-gray-500 hover:text-black underline decoration-2 decoration-gray-300 hover:decoration-black">
                    &larr; Ingat password-nya? Login lagi
                </a>
            </div>
        </div>
    </div>

    @include('partials.kontur')
</body>

</html>
