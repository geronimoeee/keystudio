<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    protected $fillable = ['title', 'company', 'description', 'budget', 'whatsapp'];

    protected static function booted(): void
    {
        static::deleted(fn (Vacancy $v) => Report::where('url', $v->url())->delete());
    }

    public function url(): string
    {
        return '/kreator/jobs?lowongan='.$this->id.'#lowongan-'.$this->id;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
