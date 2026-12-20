<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\Activity;
use Illuminate\Support\Facades\DB;

/** Once unlocked an achievement stays, and so do its KeyCoins. */
class Achievements
{
    /** key => [name, icon, KeyCoins, metric, goal, how to get it] */
    public const LIST = [
        'first_blood' => ['First Blood', 'fa-droplet', 100, 'works', 1, 'Terbitkan karya pertama'],
        'veteran' => ['Project Veteran', 'fa-gear', 300, 'works', 5, 'Terbitkan 5 karya'],
        'legend' => ['Project Legend', 'fa-star', 1000, 'works', 10, 'Terbitkan 10 karya'],
        'butterfly' => ['Social Butterfly', 'fa-users', 150, 'followers', 10, 'Punya 10 pengikut'],
        'influencer' => ['Influencer', 'fa-bullhorn', 500, 'followers', 50, 'Punya 50 pengikut'],
        'superstar' => ['Super Star', 'fa-star', 1000, 'followers', 100, 'Punya 100 pengikut'],
        'onfire' => ['On Fire!', 'fa-fire', 250, 'streak', 7, 'Check-in 7 hari berturut-turut'],
        'immortal' => ['Immortal Flame', 'fa-fire-flame-curved', 2000, 'streak', 30, 'Check-in 30 hari berturut-turut'],
        'viral' => ['Viral Project', 'fa-rocket', 500, 'views', 100, 'Satu karya dilihat 100 kali'],
    ];

    /** Unlocks whatever has been reached and returns every unlocked key. */
    public static function sync(User $user): array
    {
        $have = DB::table('achievements')->where('user_id', $user->id)->pluck('key')->all();
        $now = [
            'works' => $user->projects()->published()->count(),
            'followers' => $user->followers()->count(),
            'streak' => $user->streak(),
            'views' => (int) $user->projects()->published()->max('views'),
        ];
        foreach (self::LIST as $key => [$name, , $coins, $metric, $goal]) {
            if (in_array($key, $have, true) || $now[$metric] < $goal) {
                continue;
            }
            if (DB::table('achievements')->insertOrIgnore(['user_id' => $user->id, 'key' => $key, 'coins' => $coins, 'created_at' => now(), 'updated_at' => now()])) {
                Activity::send($user, 'Pencapaian '.$name.' terbuka, +'.$coins.' KeyCoins.', '/kreator/dashboard#pencapaian');
            }
            $have[] = $key;
        }

        return $have;
    }
}
