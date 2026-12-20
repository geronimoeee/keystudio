<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devlog extends Model
{
    public const CATEGORIES = [
        'koding' => ['#Devlog & Koding', 'fa-code'],
        'wip' => ['#WIP (In Progress)', 'fa-screwdriver-wrench'],
        'riset' => ['#Riset', 'fa-microscope'],
        'usaha' => ['#Wirausaha', 'fa-store'],
    ];

    /** XP per post, and how many posts a day can earn it. */
    public const XP = 5;

    public const DAILY_CAP = 3;

    protected $fillable = ['user_id', 'project_id', 'category', 'body'];

    protected static function booted(): void
    {
        static::deleted(fn (self $d) => Report::where('url', $d->url())->delete());
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function url(): string
    {
        return '/kreator/dashboard?devlog='.$this->id.'#jurnal';
    }
}
