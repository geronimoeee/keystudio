<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('hub:owner {email}', function (string $email) {
    $password = (string) $this->secret('Password akun pemilik (minimal 8 karakter)');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $this->error('Email tidak valid atau password terlalu pendek.');

        return 1;
    }
    $user = User::firstOrNew(['email' => strtolower($email)]);
    $user->name ??= 'Key';
    $user->forceFill(['password' => $password, 'role' => 'owner', 'email_verified_at' => now()])->save();
    $this->info('Akun pemilik siap: '.$user->email);
})->purpose('Create the hub owner, or reset the owner password');

Artisan::command('hub:unblock {email}', function (string $email) {
    $gone = DB::table('banned_emails')->where('email', User::mailbox($email))->delete();
    $this->info($gone ? 'Blokir dibuka.' : 'Email itu tidak diblokir.');
})->purpose('Let a banned email sign up again');
