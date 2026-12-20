{{-- Same frame as the OTP email. --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Apple Mail loads the site font; Gmail drops this and falls back. --}}
    <link href="https://api.fontshare.com/v2/css?f[]=outfit@500,700,900&display=swap" rel="stylesheet">
    <title>Selamat datang di Key Studio</title>
</head>

<body style="margin:0; padding:0; background-color:#FF90E8;">
    <div style="display:none; max-height:0; overflow:hidden;">Akunmu sudah aktif. Saatnya unggah karya pertamamu.</div>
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
                            <img src="{{ $message->embed(public_path('images/mail-banner-welcome.png')) }}"
                                width="466" alt="Selamat datang di Key Studio"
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

                    <tr>
                        <td style="border-bottom:4px solid #000000;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="table-layout:fixed; font-size:11px; font-weight:800; letter-spacing:1px; text-align:center;">
                                <tr>
                                    <td bgcolor="#ADFF02"
                                        style="background-color:#ADFF02; padding:11px 2px; border-right:4px solid #000000;">
                                        &#10003; DAFTAR</td>
                                    <td bgcolor="#ADFF02"
                                        style="background-color:#ADFF02; padding:11px 2px; border-right:4px solid #000000;">
                                        &#10003; VERIFIKASI</td>
                                    <td bgcolor="#000000"
                                        style="background-color:#000000; color:#FFD600; padding:11px 2px;">3. BERKARYA
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:32px 20px 24px;">
                            @if ($name)
                                <div style="margin-bottom:6px; font-size:16px; font-weight:800; color:#4b5563;">Halo,
                                    {{ $name }}!</div>
                            @endif
                            <img src="{{ $message->embed(public_path('images/mail-title-welcome.png')) }}"
                                width="440" alt="Akunmu sudah aktif!"
                                style="display:block; width:100%; max-width:440px; height:auto; margin:0 auto; border:0; font-size:24px; font-weight:900; text-align:center; color:#000000;">
                            <p style="margin:10px 0 24px; font-size:15px; line-height:1.6; color:#374151;">Sekarang
                                giliran karyamu yang tampil.</p>
                            <a href="{{ $url }}"
                                style="display:inline-block; padding:15px 30px; border:4px solid #000000; border-right-width:10px; border-bottom-width:10px; background-color:#FFD600; color:#000000; font-size:15px; font-weight:900; letter-spacing:1px; text-decoration:none;">BUKA
                                DASHBOARD &rarr;</a>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 20px 28px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="font-size:14px; font-weight:800;">
                                @foreach ([['#FF90E8', 'Lengkapi profilmu'], ['#2E9AFF', 'Unggah karya pertamamu'], ['#ADFF02', 'Jelajahi karya kreator lain']] as $i => [$color, $step])
                                    <tr>
                                        <td width="48" align="center" bgcolor="{{ $color }}"
                                            style="width:48px; background-color:{{ $color }}; border:3px solid #000000; padding:12px 0; font-size:20px; font-weight:900;">
                                            {{ $i + 1 }}</td>
                                        <td
                                            style="border:3px solid #000000; border-left:0; border-right-width:6px; padding:12px 14px;">
                                            {{ $step }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" style="height:10px; font-size:0; line-height:0;">&nbsp;</td>
                                    </tr>
                                @endforeach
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
                            <div style="margin-top:8px;">Sampai ketemu di Key Studio.</div>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>

</html>
