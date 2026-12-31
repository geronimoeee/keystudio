<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Achievements;
use App\Support\Otp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public const DAILY_XP = 10;

    public const DAILY_COINS = 5;

    /** Extra on every seventh day in a row. */
    public const WEEK_XP = 30;

    public const WEEK_COINS = 25;

    public function collab(Request $request)
    {
        $request->user()->update($request->validate(['open_to_collab' => 'required|boolean']));

        return back()->with('ok', 'Status kolaborasi disimpan.');
    }

    public function show()
    {
        return view('account');
    }

    public function password(Request $request)
    {
        $data = $request->validate(['current_password' => 'required|current_password', 'password' => 'required|string|min:8|confirmed']);
        $request->user()->forceFill(['password' => $data['password'], 'remember_token' => Str::random(60)])->save();

        return back()->with('ok', 'Password diganti. Perangkat lain otomatis keluar.');
    }

    public function email(Request $request)
    {
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);
        $data = $request->validate([
            'email' => ['required', 'email', 'max:190', 'unique:users', fn ($a, $value, $fail) => ! $request->user()->can('admin') && ! str_ends_with((string) $value, '@gmail.com') && $fail('Pakai alamat Gmail (@gmail.com).'), fn ($a, $value, $fail) => User::mailboxTaken((string) $value, $request->user()->id) && $fail('Email itu sudah dipakai akun lain.'), fn ($a, $value, $fail) => User::mailboxBanned((string) $value) && $fail('Email itu diblokir.')],
            'current_password' => 'required|current_password',
        ]);

        // A .test address has no inbox: with real sending and no recovery address the code would vanish.
        if (config('mail.default') === 'smtp' && str_ends_with($data['email'], '@studio.test') && ! $request->user()->recovery_email) {
            throw ValidationException::withMessages(['email' => 'Isi Email Pemulihan dulu, kode untuk alamat .test dikirim ke sana.']);
        }

        if ($error = Otp::throttle('email', $data['email']) ?? Otp::send(
            'email',
            $data['email'],
            'ganti email',
            str_ends_with($data['email'], '@studio.test') ? $request->user()->recovery_email : null,
            $request->user()->name
        )) {
            throw ValidationException::withMessages(['email' => $error]);
        }
        $request->session()->put('new_email', $data['email']);

        return back()->with('ok', 'Kode OTP dikirim ke email baru. Kalau tidak ada di kotak masuk, cek folder Spam.');
    }

    public function confirmEmail(Request $request)
    {
        $data = $request->validate(['otp' => 'required|digits:6']);
        $email = $request->session()->get('new_email');

        if (! $email || ! Otp::check('email', $email, $data['otp']) || User::mailboxTaken($email, $request->user()->id)) {
            throw ValidationException::withMessages(['otp' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }
        $request->user()->forceFill(['email' => $email, 'email_verified_at' => now()])->save();
        $request->session()->forget('new_email');

        return back()->with('ok', 'Email diganti.');
    }

    /** Where the owner's codes go, since key@studio.test has no inbox. */
    public function recovery(Request $request)
    {
        abort_unless($request->user()->can('admin'), 403);
        $request->merge(['recovery_email' => Str::lower((string) $request->input('recovery_email'))]);
        $email = $request->validate([
            'recovery_email' => ['required', 'email', 'max:190', fn ($a, $value, $fail) => str_ends_with((string) $value, '.test') && $fail('Pakai alamat yang punya kotak surat asli.')],
            'current_password' => 'required|current_password',
        ])['recovery_email'];
        if ($error = Otp::throttle('recovery', $email) ?? Otp::send('recovery', $email, 'email pemulihan', name: $request->user()->name)) {
            throw ValidationException::withMessages(['recovery_email' => $error]);
        }
        $request->session()->put('new_recovery', $email);

        return back()->with('ok', 'Kode OTP dikirim ke email pemulihan. Kalau tidak ada di kotak masuk, cek folder Spam.');
    }

    public function confirmRecovery(Request $request)
    {
        abort_unless($request->user()->can('admin'), 403);
        $data = $request->validate(['otp' => 'required|digits:6']);
        $email = $request->session()->get('new_recovery');
        if (! $email || ! Otp::check('recovery', $email, $data['otp'])) {
            throw ValidationException::withMessages(['otp' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }
        $request->user()->forceFill(['recovery_email' => $email])->save();
        $request->session()->forget('new_recovery');

        return back()->with('ok', 'Email pemulihan disimpan.');
    }

    public function destroy(Request $request)
    {
        // The hub cannot be left without its owner.
        abort_if($request->user()->can('admin'), 403);
        $request->validate(['current_password' => 'required|current_password']);
        $user = $request->user();
        Auth::logout();
        $user->purge();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('ok', 'Akun dan semua datanya sudah dihapus.');
    }

    public function daily(Request $request)
    {
        $message = DB::transaction(function () use ($request) {
            $id = $request->user()->id;
            // One update with the date check inside, so two quick clicks cannot both count.
            $claimed = User::whereKey($id)
                ->where(fn ($q) => $q->whereNull('daily_claimed_on')->orWhere('daily_claimed_on', '<', today()->toDateString()))
                ->update(['daily_claimed_on' => today()->toDateString()]);
            if (! $claimed) {
                return 'XP hari ini sudah diklaim.';
            }
            $streak = $request->user()->streak() + 1;
            $week = $streak % 7 === 0;
            $xp = self::DAILY_XP + ($week ? self::WEEK_XP : 0);
            $coins = self::DAILY_COINS + ($week ? self::WEEK_COINS : 0);
            DB::table('checkins')->insert(['user_id' => $id, 'day' => today()->toDateString(), 'xp' => $xp, 'coins' => $coins]);
            User::whereKey($id)->increment('bonus_xp', $xp);

            return "+$xp XP dan +$coins KeyCoins masuk. Streak $streak hari.";
        });
        Achievements::sync($request->user()->fresh());

        return back()->with('ok', $message);
    }
}
