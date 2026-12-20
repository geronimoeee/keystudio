<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    public const CATEGORIES = ['Tutorial', 'Panduan', 'Desain', 'Teknologi', 'Motivasi', 'Engineering', 'Frontend', 'Karir', 'DevOps', 'Inspirasi',
        'Database', 'Review', 'Produktivitas', 'Opini', 'Kreator', 'Kesehatan', 'Mental Health', 'Software Engineering', 'Networking', 'Tools'];

    protected $fillable = ['title', 'category', 'excerpt', 'body', 'image'];

    protected static function booted(): void
    {
        static::creating(fn (Article $a) => $a->slug = Str::limit(Str::slug($a->title), 180, '').'-'.Str::random(5));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function imageUrl(): string
    {
        return $this->image ? '/uploads/'.$this->image : '/images/placeholder.svg';
    }

    public function minutes(): int
    {
        return max(1, (int) ceil(str_word_count($this->body) / 200));
    }
}
