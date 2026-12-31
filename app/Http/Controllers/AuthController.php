<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\Welcome;
use App\Support\Otp;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class AuthController extends Controller
{
    private function captcha(string $view)
    {
        [$a, $b] = [random_int(1, 9), random_int(1, 9)];
        session(['captcha' => $a + $b]);

        return view($view, compact('a', 'b'));
    }

    private function checkCaptcha(Request $request): void
    {
        if ((int) $request->input('captcha') !== session()->pull('captcha')) {
            throw ValidationException::withMessages(['captcha' => 'Jawaban anti-bot salah.']);
        }
    }

    public function showLogin()
    {
        return $this->captcha('auth.login');
    }

    public function showRegister()
    {
        return $this->captcha('auth.register');
    }

    public function login(Request $request)
    {
        $this->checkCaptcha($request);
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }
        $request->session()->regenerate();

        return redirect()->intended($request->user()->role === 'owner' ? '/admin' : '/kreator/dashboard');
    }

    /** Nothing is saved until the person proves the email is theirs. */
    public function register(Request $request)
    {
        $this->checkCaptcha($request);
        $request->merge(['email' => Str::lower((string) $request->input('email'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', fn ($a, $value, $fail) => User::reserved($value) && $fail('Nama itu tidak bisa dipakai.')],
            'gender' => 'required|in:Laki-laki,Perempuan',
            'email' => ['required', 'email', 'max:190', fn ($a, $value, $fail) => ! str_ends_with(Str::lower((string) $value), '@gmail.com') && $fail('Pakai alamat Gmail (@gmail.com).'), fn ($a, $value, $fail) => User::mailboxTaken((string) $value) && $fail('Email itu sudah terdaftar.'), fn ($a, $value, $fail) => User::mailboxBanned((string) $value) && $fail('Email itu diblokir.')],
            'password' => 'required|string|min:8|confirmed',
        ]);
        $data['password'] = Hash::make($data['password']);

        if ($error = Otp::throttle('register', $data['email']) ?? Otp::send('register', $data['email'], 'pendaftaran', name: $data['name'])) {
            throw ValidationException::withMessages(['email' => $error]);
        }
        $request->session()->put('pending', $data);
        $request->session()->put('otp_sent_at', now()->getTimestamp());

        return redirect('/kreator/verify')->with('status', 'Kode OTP dikirim ke '.$data['email'].'.');
    }

    public function showVerify(Request $request)
    {
        if (! $request->session()->has('pending')) {
            return redirect('/kreator/register');
        }
        $age = now()->getTimestamp() - $request->session()->get('otp_sent_at', 0);

        return view('auth.verify', ['expiresIn' => max(0, 600 - $age), 'resendIn' => max(0, 60 - $age)]);
    }

    public function resendVerify(Request $request)
    {
        $pending = $request->session()->get('pending');
        if (! $pending) {
            return redirect('/kreator/register');
        }
        $wait = 60 - (now()->getTimestamp() - $request->session()->get('otp_sent_at', 0));
        if ($wait > 0) {
            return back()->with('status', 'Tunggu '.$wait.' detik sebelum minta kode baru.');
        }
        $error = Otp::throttle('register', $pending['email']) ?? Otp::send('register', $pending['email'], 'pendaftaran', name: $pending['name']);
        if (! $error) {
            $request->session()->put('otp_sent_at', now()->getTimestamp());
        }

        return back()->with('status', $error ?? 'Kode baru sudah dikirim.');
    }

    public function verify(Request $request)
    {
        $pending = $request->session()->get('pending');
        if (! $pending) {
            return redirect('/kreator/register');
        }
        $data = $request->validate(['otp' => 'required|digits:6']);
        if (! Otp::check('register', $pending['email'], $data['otp'])) {
            throw ValidationException::withMessages(['otp' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }
        if (User::mailboxBanned($pending['email'])) {
            throw ValidationException::withMessages(['otp' => 'Email itu diblokir.']);
        }
        if (User::mailboxTaken($pending['email'])) {
            throw ValidationException::withMessages(['otp' => 'Email itu sudah terdaftar. Silakan login.']);
        }
        // Two people with the same name can sign up in the same moment; the next try picks another username.
        $user = retry(3, fn () => User::create($pending), 0, fn (\Throwable $e) => $e instanceof UniqueConstraintViolationException);
        $user->forceFill(['email_verified_at' => now()])->save();
        $request->session()->forget(['pending', 'otp_sent_at']);
        // The account already exists: a mail problem must not turn a successful sign-up into an error.
        try {
            Notification::route('mail', $user->email)->notify(new Welcome($user->name));
        } catch (TransportExceptionInterface $e) {
            report($e);
        }
        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/kreator/dashboard')->with('ok', 'Akun berhasil dibuat.');
    }

    public function sendOtp(Request $request)
    {
        $email = Str::lower($request->validate(['email' => 'required|email'])['email']);

        // Limited before looking the address up, so the message is the same for any email.
        if ($error = Otp::throttle('reset', $email)) {
            return back()->with('status', $error);
        }
        $user = User::where('email', $email)->first();
        if ($user && ($error = Otp::send('reset', $email, 'reset password', $user->recovery_email, $user->name))) {
            return back()->with('status', $error);
        }

        return redirect('/kreator/reset-password')->with('otp_email', $email)->with('status', 'Kalau email itu terdaftar, kode OTP sudah dikirim.');
    }

    public function reset(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'otp' => 'required|digits:6', 'password' => 'required|string|min:8|confirmed']);
        $email = Str::lower($data['email']);
        $user = User::where('email', $email)->first();

        if (! $user || ! Otp::check('reset', $email, $data['otp'])) {
            throw ValidationException::withMessages(['otp' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }
        $user->forceFill(['password' => $data['password'], 'remember_token' => Str::random(60)])->save();

        return redirect('/kreator/login')->with('status', 'Password sudah diganti, silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
