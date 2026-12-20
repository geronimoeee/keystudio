<?php

namespace App\Support;

use App\Models\Devlog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/** XP earned and profile views per day, worked out from when things happened. */
class Analytics
{
    /** ['2026-01-01' => ['xp' => 0, 'views' => 0], ...], oldest first. */
    public static function week(User $user): array
    {
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $days[today()->subDays($i)->toDateString()] = ['xp' => 0, 'views' => 0];
        }
        $from = today()->subDays(6);
        $add = function ($when, int $xp) use (&$days) {
            $day = substr((string) $when, 0, 10);
            if (isset($days[$day])) {
                $days[$day]['xp'] += $xp;
            }
        };

        if (! $user->base_xp) {
            $add($user->created_at, 50);
        }
        foreach ([['projects', 100], ['services', 50]] as [$table, $xp]) {
            DB::table($table)->where('user_id', $user->id)->where('verified', true)->where('created_at', '>=', $from)
                ->pluck('created_at')->each(fn ($at) => $add($at, $xp));
        }
        $received = fn (string $table, string $items, string $key, string $column) => DB::table($table)
            ->join($items, "$items.id", '=', "$table.$key")->where("$items.user_id", $user->id)->where("$items.verified", true)
            ->where("$table.user_id", '!=', $user->id)->where("$table.$column", '>=', $from);
        $received('likes', 'projects', 'project_id', 'created_at')->pluck('likes.created_at')->each(fn ($at) => $add($at, 10));
        foreach ([['reviews', 'projects', 'project_id'], ['service_reviews', 'services', 'service_id']] as [$table, $items, $key]) {
            $received($table, $items, $key, 'created_at')->where("$table.rating", '>=', 4)->pluck("$table.created_at")->each(fn ($at) => $add($at, 25));
        }
        $received('service_contacts', 'services', 'service_id', 'completed_at')->pluck('service_contacts.completed_at')->each(fn ($at) => $add($at, 15));
        DB::table('checkins')->where('user_id', $user->id)->where('day', '>=', $from->toDateString())->get()
            ->each(fn ($c) => $add($c->day, $c->xp));
        DB::table('devlogs')->where('user_id', $user->id)->where('created_at', '>=', $from)->pluck('created_at')
            ->countBy(fn ($at) => substr((string) $at, 0, 10))
            ->each(fn ($count, $day) => $add($day, min($count, Devlog::DAILY_CAP) * Devlog::XP));
        DB::table('profile_views')->where('user_id', $user->id)->where('day', '>=', $from->toDateString())->get()
            ->each(function ($row) use (&$days) {
                $day = substr((string) $row->day, 0, 10);
                if (isset($days[$day])) {
                    $days[$day]['views'] = (int) $row->views;
                }
            });

        return $days;
    }
}
