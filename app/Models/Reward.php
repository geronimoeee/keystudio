<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    public const KINDS = ['frame' => 'Bingkai Avatar', 'name' => 'Warna Nama', 'title' => 'Gelar', 'pet' => 'Pet', 'download' => 'Unduhan'];

    protected $fillable = ['name', 'kind', 'value', 'cost', 'description'];

    public function kindLabel(): string
    {
        return self::KINDS[$this->kind] ?? $this->kind;
    }
}
