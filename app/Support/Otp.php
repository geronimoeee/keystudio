<?php

namespace App\Support;

use App\Notifications\OtpCode;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class Otp
{
    /** At most 5 requests an hour per address. Returns the message to show when over the limit. */
    public static function throttle(string $purpose, string $email): ?string
    {
        $key = "otp-send:$purpose:$email";
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return 'Terlalu sering minta kode. Coba lagi '.ceil(RateLimiter::availableIn($key) / 60).' menit lagi.';
        }
        RateLimiter::hit($key, 3600);

        return null;
    }

    /** Sends a new code. Returns an error message when the email could not be sent. */
    public static function send(string $purpose, string $email, string $subject, ?string $to = null, ?string $name = null): ?string
    {
        $code = (string) random_int(100000, 999999);
        $expires = now()->addMinutes(10);
        Cache::put("otp:$purpose:$email", ['hash' => Hash::make($code), 'tries' => 0, 'expires' => $expires->getTimestamp()], $expires);
        try {
            Notification::route('mail', $to ?: $email)->notify(new OtpCode($code, $subject, $name));
        } catch (TransportExceptionInterface $e) {
            report($e);

            return 'Email gagal dikirim. Cek pengaturan Gmail di file .env.';
        }

        return null;
    }

    /** A code works once, and dies after 5 wrong guesses. */
    public static function check(string $purpose, string $email, string $code): bool
    {
        $key = "otp:$purpose:$email";
        $otp = Cache::get($key);
        if (! $otp) {
            return false;
        }
        if (! Hash::check($code, $otp['hash'])) {
            ++$otp['tries'] >= 5 ? Cache::forget($key) : Cache::put($key, $otp, $otp['expires'] - now()->getTimestamp());

            return false;
        }
        Cache::forget($key);

        return true;
    }
}
