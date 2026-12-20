{{-- Email clients ignore <style> and web fonts, so this is tables with inline styles only. The banner carries the site fonts as a picture. --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Apple Mail loads the site font; Gmail drops this and falls back. --}}
    <link href="https://api.fontshare.com/v2/css?f[]=outfit@500,700,900&display=swap" rel="stylesheet">
    <title>Kode verifikasi {{ $purpose }}</title>
</head>

<body style="margin:0; padding:0; background-color:#FF90E8;">
    <div style="display:none; max-height:0; overflow:hidden;">{{ $code }} adalah kode verifikasi
        {{ $purpose }} kamu. Berlaku 10 menit.</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#FF90E8"
        style="background-color:#FF90E8;">
        <tr>
            <td align="center"
                style="padding:28px 12px; font-family:'Outfit', 'Segoe UI', Helvetica, Arial, sans-serif; color:#000000;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:480px; background-color:#ffffff; border:4px solid #000000; border-right-width:10px; border-bottom-width:10px;">
                    <tr>
                        <td bgcolor="#2E9AFF"
                            style="background-color:#2E9AFF; border-bottom:4px solid #000000; font-size:0; line-height:0;">
                            <img src="{{ $message->embed(public_path($purpose === 'reset password' ? 'images/mail-banner-reset.png' : 'images/mail-banner.png')) }}"
                                width="466" alt="Key Studio - satu langkah lagi"
                                style="display:block; width:100%; height:auto; border:0; font-size:22px; line-height:80px; font-weight:900; text-align:center; color:#ffffff;">
                        </td>
                    </tr>
                    <tr>
                        <td style="border-bottom:4px solid #000000; font-size:0; line-height:0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="table-layout:fixed;">
                                <tr>
                                    @foreach (range(1, 24) as $n)
                                        <td height="12" bgcolor="{{ $n % 2 ? '#FFD600' : '#000000' }}"
                                            style="height:12px; font-size:0; line-height:0;">&nbsp;</td>
                                    @endforeach
                                </tr>
                            </table>
                        </td>
                    </tr>

                    @if ($purpose === 'pendaftaran')
                        <tr>
                            <td style="border-bottom:4px solid #000000;">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                    style="table-layout:fixed; font-size:11px; font-weight:800; letter-spacing:1px; text-align:center;">
                                    <tr>
                                        <td bgcolor="#ADFF02"
                                            style="background-color:#ADFF02; padding:11px 2px; border-right:4px solid #000000;">
                                            &#10003; DAFTAR</td>
                                        <td bgcolor="#000000"
                                            style="background-color:#000000; color:#FFD600; padding:11px 2px; border-right:4px solid #000000;">
                                            2. VERIFIKASI</td>
                                        <td bgcolor="#f3f4f6"
                                            style="background-color:#f3f4f6; color:#6b7280; padding:11px 2px;">3.
                                            BERKARYA</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <td align="center" style="padding:32px 20px 28px;">
                            @if ($name)
                                <div style="margin-bottom:6px; font-size:16px; font-weight:800; color:#4b5563;">Halo,
                                    {{ $name }}!</div>
                            @endif
                            <img src="{{ $message->embed(public_path('images/mail-title-otp.png')) }}" width="440"
                                alt="Ini kode rahasiamu"
                                style="display:block; width:100%; max-width:440px; height:auto; margin:0 auto; border:0; font-size:24px; font-weight:900; text-align:center; color:#000000;">
                            <p style="margin:10px 0 24px; font-size:15px; line-height:1.6; color:#374151;">Masukkan di
                                halaman Key Studio untuk melanjutkan <strong
                                    style="color:#000000;">{{ $purpose }}</strong>.</p>

                            <div><span
                                    style="display:inline-block; padding:5px 18px; background-color:#000000; color:#ffffff; font-size:11px; font-weight:800; letter-spacing:3px;">KODE
                                    KAMU</span></div>
                            <div
                                style="display:inline-block; padding:0 8px 8px 0; background-color:#2E9AFF; border:3px solid #000000;">
                                <div
                                    style="padding:0 8px 8px 0; background-color:#FF90E8; border-right:3px solid #000000; border-bottom:3px solid #000000;">
                                    {{-- One unbroken piece of text, so a long press picks up the whole code. --}}
                                    <div
                                        style="padding:14px 12px 14px 24px; border-right:4px solid #000000; border-bottom:4px solid #000000; background-color:#FFD600; font-family:Consolas, 'Courier New', monospace; font-size:40px; font-weight:700; letter-spacing:10px; -webkit-user-select:all; user-select:all;">
                                        {{ $code }}</div>
                                </div>
                            </div>
                            <div style="margin-top:12px; font-size:12px; color:#6b7280;">Tekan lama angkanya untuk
                                menyalin</div>

                            <div style="margin-top:22px;">
                                <span
                                    style="display:inline-block; padding:7px 16px; border:3px solid #000000; border-radius:40px; background-color:#ffffff; font-size:12px; font-weight:800; letter-spacing:1px;">&#9201;
                                    HANGUS PUKUL {{ $expiresAt }} WIB</span>
                            </div>
                        </td>
                    </tr>

                    @if ($purpose === 'pendaftaran')
                        <tr>
                            <td style="padding:0 20px 24px;">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                    style="table-layout:fixed; text-align:center; font-size:12px; font-weight:800; line-height:1.35;">
                                    <tr>
                                        @foreach ([['#FF90E8', 'Salin kodenya'], ['#2E9AFF', 'Balik ke verifikasi'], ['#ADFF02', 'Tempel, langsung jalan']] as $i => [$color, $step])
                                            @if ($i)
                                                <td width="8" style="width:8px; font-size:0;">&nbsp;</td>
                                            @endif
                                            <td valign="top" bgcolor="{{ $color }}"
                                                style="background-color:{{ $color }}; border:3px solid #000000; border-right-width:6px; border-bottom-width:6px; padding:10px 4px 12px;">
                                                <div style="font-size:30px; font-weight:900; line-height:1.1;">
                                                    {{ $i + 1 }}</div>
                                                <div style="margin-top:4px;">{{ $step }}</div>
                                            </td>
                                        @endforeach
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <td style="padding:0 20px 28px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td bgcolor="#f3f4f6"
                                        style="background-color:#f3f4f6; border:3px solid #000000; border-left-width:12px; padding:14px 16px; font-size:13px; line-height:1.6;">
                                        <strong>Jaga kodemu.</strong> Jangan berikan kepada siapa pun, termasuk yang
                                        mengaku dari Key Studio. Kode ini hanya bisa dipakai satu kali.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" bgcolor="#ADFF02"
                            style="background-color:#ADFF02; border-top:4px solid #000000; border-bottom:4px solid #000000; padding:11px 4px; font-size:10px; font-weight:900; line-height:1.6;">
                            PAMERKAN KARYA &#9733; KUMPULKAN XP &#9733; CARI TIM
                        </td>
                    </tr>
                    <tr>
                        <td align="center" bgcolor="#000000"
                            style="background-color:#000000; padding:24px 24px 26px; color:#9ca3af; font-size:12px; line-height:1.7;">
                            <div style="font-size:18px; font-weight:900; font-style:italic; color:#ffffff;">KEY <span
                                    style="color:#FFD600;">STUDIO</span></div>
                            <div style="margin-top:8px;">Tidak merasa meminta kode ini? Abaikan saja email ini.</div>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>

</html>
