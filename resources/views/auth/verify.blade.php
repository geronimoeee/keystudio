<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Key Studio - Verifikasi Email</title>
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
                    CEK <span class="text-gen-blue">EMAILMU</span>
                </h1>
                <p class="text-gray-400 text-xs font-bold tracking-widest mt-1">SATU LANGKAH LAGI</p>
            </a>
        </div>
        <div class="p-8">
            <p class="font-bold text-sm text-gray-600 mb-6 text-center">Masukkan kode OTP 6 angka yang dikirim ke
                emailmu. Kalau tidak ada di kotak masuk, cek folder <strong>Spam</strong>.</p>
            <form action="/kreator/verify" method="POST" class="space-y-6">
                @csrf
                @if (session('status'))
                    <div class="bg-lime-300 border-4 border-black p-3 font-bold text-sm">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-500 text-white border-4 border-black p-3 font-bold text-sm">
                        {{ $errors->first() }}</div>
                @endif
                <div><label class="block font-black text-sm uppercase mb-2">Kode OTP 6 Angka</label><input
                        type="text" id="otp" name="otp" value="" required inputmode="numeric"
                        autocomplete="one-time-code" autofocus placeholder="000000"
                        class="w-full bg-gray-50 border-4 border-black p-3 font-bold text-2xl text-center tracking-[0.5em]">
                    <p class="text-xs font-bold text-gray-500 mt-2 text-center">Begitu 6 angka terisi, langsung
                        diverifikasi.</p>
                    <p id="expiry" data-left="{{ $expiresIn }}" class="mt-2 text-center text-sm font-black"></p>
                    <div class="grid grid-cols-2 gap-3 mt-3">
                        <button type="button" id="paste"
                            class="hidden border-4 border-black bg-gen-yellow font-black text-sm uppercase py-2 shadow-hard-sm"><i
                                class="fa-solid fa-paste"></i> Tempel kode</button>
                        <a href="https://mail.google.com" target="_blank" rel="noopener"
                            class="border-4 border-black bg-white font-black text-sm uppercase py-2 text-center shadow-hard-sm"><i
                                class="fa-solid fa-envelope"></i> Buka Gmail</a>
                    </div>
                </div>
                <button type="submit"
                    class="w-full bg-black text-white font-black text-xl py-4 border-4 border-transparent hover:bg-gen-blue hover:text-black hover:border-black hover:shadow-hard transition-all uppercase tracking-widest flex items-center justify-center gap-2 group">
                    <i
                        class="fa-solid fa-paper-plane group-hover:-translate-y-1 group-hover:translate-x-1 transition-transform"></i>
                    VERIFIKASI & BUAT AKUN
                </button>
            </form>
            <form method="POST" action="/kreator/verify/resend" class="mt-4 text-center">@csrf<button id="resend"
                    data-wait="{{ $resendIn }}"
                    class="text-xs font-bold underline disabled:no-underline disabled:text-gray-400">Kirim ulang
                    kode</button></form>
            <div class="mt-8 text-center space-y-2">
                <a href="/kreator/register"
                    class="block text-xs font-bold text-gray-500 hover:text-black underline decoration-2 decoration-gray-300 hover:decoration-black">
                    &larr; Salah email? Daftar ulang
                </a>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const input = document.getElementById('otp');
            const paste = document.getElementById('paste');
            let sent = false;
            // Keeps digits only, so a code pasted with spaces still works.
            const fill = (text) => {
                input.value = text.replace(/\D/g, '').slice(0, 6);
                if (input.value.length === 6 && !sent) {
                    sent = true;
                    input.form.requestSubmit();
                }
            };
            input.addEventListener('input', () => fill(input.value));

            const expiry = document.getElementById('expiry');
            const resend = document.getElementById('resend');
            const clock = (s) => Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0');
            const start = Date.now();
            // Counted from the clock, not from ticks, so a phone that slept in the background stays right.
            const tick = () => {
                const passed = Math.floor((Date.now() - start) / 1000);
                const left = Math.max(0, expiry.dataset.left - passed);
                const wait = Math.max(0, resend.dataset.wait - passed);
                expiry.textContent = left ? 'Kode hangus dalam ' + clock(left) :
                    'Kode sudah hangus, kirim ulang kode.';
                resend.disabled = wait > 0;
                resend.textContent = wait ? 'Kirim ulang kode (' + clock(wait) + ')' : 'Kirim ulang kode';
            };
            tick();
            setInterval(tick, 1000);
            if (navigator.clipboard && navigator.clipboard.readText) {
                paste.classList.remove('hidden');
                paste.addEventListener('click', () => navigator.clipboard.readText().then(fill).catch(() => input
                .focus()));
            }
        })();
    </script>

    @include('partials.kontur')
</body>

</html>
