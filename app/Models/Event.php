<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'starts_on', 'location', 'link', 'description', 'image', 'subtitle', 'tags'];

    protected function casts(): array
    {
        return ['starts_on' => 'date'];
    }
}
