<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    use Moderated;

    /** The original's dropdown; the last ones belong to the non-IT categories. */
    public const TYPES = ['Desktop App (Windows)', 'Desktop App (Linux)', 'Desktop App (MacOS)', 'Mobile App (Android)', 'Mobile App (iOS)', 'Web Application',
        'Game (Mobile)', 'Game (PC/Console)', 'IoT System', 'AI Model', 'Cyber Security Tool', 'AR/VR Application', ...self::OTHER_TYPES];

    public const OTHER_TYPES = ['3D Modeling / Animation', 'Maket Arsitektur', 'Pertanian & Agrikultur'];

    public const CATEGORIES = ['Teknologi & Informatika', 'Desain & Seni Kreatif', 'Teknik & Arsitektur', 'Bisnis & Manajemen', 'Sains & Pertanian', 'Lainnya'];

    protected $fillable = ['slug', 'title', 'category', 'type', 'summary', 'description', 'thumbnail', 'screenshots', 'platforms', 'members', 'youtube_url', 'demo_url', 'repo_url', 'logo'];

    protected function casts(): array
    {
        return ['verified' => 'boolean', 'needs_recheck' => 'boolean', 'screenshots' => 'array', 'platforms' => 'array', 'members' => 'array', 'draft' => 'boolean', 'review_log' => 'array'];
    }

    /** A draft is not in the owner's queue yet. */
    public function scopePending($query)
    {
        return $query->where('projects.verified', false)->whereNull('projects.review_note')->where('projects.draft', false);
    }

    public function files(): array
    {
        return array_values(array_filter([$this->thumbnail, $this->logo, ...($this->screenshots ?? [])]));
    }

    /** A verified work is frozen for its creator; the hub owner can still change it. */
    public function lockedFor(User $user): bool
    {
        return $this->verified && ! $user->can('admin');
    }

    /** [label, badge colour] */
    public function status(): array
    {
        return match (true) {
            $this->verified => ['Live', 'bg-lime-400'],
            $this->draft => ['Draft', 'bg-gray-200'],
            $this->review_note !== null => ['Ditolak', 'bg-red-500 text-white'],
            default => ['Menunggu', 'bg-white'],
        };
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likers()
    {
        return $this->belongsToMany(User::class, 'likes')->withTimestamps();
    }

    public function invitees()
    {
        return $this->belongsToMany(User::class, 'project_invites')->withPivot('accepted_at')->withTimestamps();
    }

    /** Invitees who accepted. */
    public function teammates()
    {
        return $this->invitees()->wherePivotNotNull('accepted_at');
    }

    /** Everyone beside the creator, as name => avatar: accepted invitees, plus the typed names older works carry. */
    public function team(): array
    {
        $typed = collect($this->members ?? [])->map(fn ($name) => ['name' => $name, 'avatar' => 'https://ui-avatars.com/api/?name='.urlencode($name)]);

        return $this->teammates->map(fn (User $u) => ['name' => $u->name, 'avatar' => $u->avatarUrl()])->concat($typed)->all();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    /** Relations and counters every card needs. */
    public function scopeForCard($query)
    {
        // likes_count = likes carried over from the import plus likes given here.
        return $query->with(['user', 'teammates'])->select('projects.*')
            ->selectRaw('base_likes + (select count(*) from likes where likes.project_id = projects.id) as likes_count')
            ->withCount('reviews');
    }

    public static function slugFor(string $title): string
    {
        return Str::limit(Str::slug($title), 180, '').'-'.Str::random(5);
    }

    public function url(): string
    {
        return '/project/'.$this->slug;
    }

    public function thumbUrl(): string
    {
        return $this->thumbnail ? '/uploads/'.$this->thumbnail : '/images/placeholder.svg';
    }
}
