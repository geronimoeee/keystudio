<?php

namespace App\Support;

class Wa
{
    /** Indonesian mobile numbers: 08..., 628... or +628... */
    public const RULE = ['required', 'string', 'max:20', 'regex:/^(\+?62|0)[ \-]?8[0-9 \-]{7,14}$/'];

    public static function url(string $number): string
    {
        $digits = preg_replace('/\D/', '', $number);

        return 'https://wa.me/'.(str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits);
    }
}
