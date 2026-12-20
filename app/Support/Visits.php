<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class Visits
{
    /**
     * True the first time today that this address opens the item. Keyed on the address, not the
     * session: a private window or a script without cookies is still the same visitor.
     */
    public static function first(string $item): bool
    {
        return Cache::add('seen:'.$item.':'.today()->toDateString().':'.sha1((string) request()->ip()), true, today()->endOfDay());
    }
}
