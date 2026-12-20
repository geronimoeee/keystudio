<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use Moderated;

    public const CATEGORIES = ['jasa_web' => 'Website & Web App', 'jasa_mobile' => 'Aplikasi Mobile', 'jasa_desain' => 'Desain UI/UX & Grafis',
        'asset_digital' => 'Aset Digital & Kreatif', 'merchandise' => 'Produk Fisik / Merchandise', 'kuliner' => 'Kuliner & F&B'];

    public const PRICE_TYPES = ['fixed' => 'Harga Tetap', 'starting_from' => 'Mulai Dari', 'negotiable' => 'Bisa Nego'];

    protected $fillable = ['slug', 'title', 'category', 'price_type', 'price', 'description', 'thumbnail', 'whatsapp', 'screenshots', 'youtube_url'];

    protected function casts(): array
    {
        return ['verified' => 'boolean', 'needs_recheck' => 'boolean', 'screenshots' => 'array'];
    }

    /** Days after a contact when the client may review even though the order was never marked done. */
    public const REVIEW_AFTER_DAYS = 7;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviews()
    {
        return $this->hasMany(ServiceReview::class)->latest();
    }

    public function contacts()
    {
        return $this->belongsToMany(User::class, 'service_contacts')->withPivot('completed_at');
    }

    /** The creator marked this client's order as done. */
    public function orderedBy(User $user): bool
    {
        return $this->contacts()->whereKey($user->id)->wherePivotNotNull('completed_at')->exists();
    }

    /** A finished order, or a contact old enough: a creator cannot silence an unhappy client by never marking it done. */
    public function reviewableBy(User $user): bool
    {
        return $this->contacts()->whereKey($user->id)->where(fn ($q) => $q->whereNotNull('service_contacts.completed_at')
            ->orWhere('service_contacts.created_at', '<=', now()->subDays(self::REVIEW_AFTER_DAYS)))->exists();
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function priceTypeLabel(): string
    {
        return self::PRICE_TYPES[$this->price_type] ?? $this->price_type;
    }

    public function priceLabel(): string
    {
        return $this->price ? ($this->price_type === 'starting_from' ? 'Mulai ' : '').'Rp '.number_format($this->price, 0, ',', '.') : 'Nego / Konsultasi';
    }

    public function url(): string
    {
        return '/services/'.$this->slug;
    }

    public function thumbUrl(): string
    {
        return $this->thumbnail ? '/uploads/'.$this->thumbnail : '/images/placeholder.svg';
    }
}
