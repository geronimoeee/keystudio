<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const SOCIALS = [
        'github' => ['GitHub', 'fa-brands fa-github'],
        'whatsapp' => ['WhatsApp', 'fa-brands fa-whatsapp'],
        'linkedin' => ['LinkedIn', 'fa-brands fa-linkedin'],
        'instagram' => ['Instagram', 'fa-brands fa-instagram'],
        'tiktok' => ['TikTok', 'fa-brands fa-tiktok'],
        'facebook' => ['Facebook', 'fa-brands fa-facebook-f'],
        'twitter' => ['Twitter / X', 'fa-brands fa-x-twitter'],
        'youtube' => ['YouTube', 'fa-brands fa-youtube'],
        'website' => ['Website', 'fa-solid fa-globe'],
    ];

    protected $fillable = ['name', 'email', 'password', 'gender', 'bio', 'avatar', 'cover', 'username', 'headline', 'socials', 'skills', 'open_to_collab', 'domicile', 'languages', 'experience', 'resume'];

    protected $hidden = ['password', 'remember_token', 'email', 'recovery_email'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'socials' => 'array', 'open_to_collab' => 'boolean'];
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'user_id', 'follower_id');
    }

    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'user_id');
    }

    public function devlogs()
    {
        return $this->hasMany(Devlog::class);
    }

    public function invitedProjects()
    {
        return $this->belongsToMany(Project::class, 'project_invites')->withPivot('accepted_at')->withTimestamps();
    }

    /** Check-in days in a row, ending today or yesterday. */
    public function streak(): int
    {
        $days = DB::table('checkins')->where('user_id', $this->id)->orderByDesc('day')->limit(400)->pluck('day')
            ->map(fn ($day) => substr((string) $day, 0, 10));
        $expect = today();
        if ($days->first() !== $expect->toDateString()) {
            $expect->subDay();
        }
        $streak = 0;
        foreach ($days as $day) {
            if ($day !== $expect->toDateString()) {
                break;
            }
            $streak++;
            $expect->subDay();
        }

        return $streak;
    }

    /** XP from journal posts; only the first few each day count. */
    public function devlogXp(): int
    {
        return (int) DB::table('devlogs')->where('user_id', $this->id)->pluck('created_at')
            ->countBy(fn ($at) => substr((string) $at, 0, 10))
            ->sum(fn ($count) => min($count, Devlog::DAILY_CAP) * Devlog::XP);
    }

    public function levelIcon(): string
    {
        return ['Novice' => '🔰', 'Apprentice' => '🛡️', 'Adept' => '⚔️', 'Master' => '👑'][$this->levelTitle()];
    }

    public function avatarUrl(): string
    {
        return $this->avatar ? '/uploads/'.$this->avatar : 'https://ui-avatars.com/api/?name='.urlencode($this->name);
    }

    protected static function booted(): void
    {
        static::creating(fn (User $u) => $u->username ??= self::freeUsername($u->name));
    }

    public static function freeUsername(string $name): string
    {
        $base = Str::limit(Str::slug($name, ''), 24, '') ?: 'kreator';
        $try = $base;
        for ($i = 2; self::where('username', $try)->exists(); $i++) {
            $try = $base.$i;
        }

        return $try;
    }

    /** Names only the hub owner may carry. */
    public static function reserved(?string $value): bool
    {
        return in_array(preg_replace('/[^a-z0-9]/', '', Str::lower((string) $value)), ['key', 'keystudio', 'keyhub', 'owner', 'admin'], true);
    }

    public function roleLabel(): string
    {
        return $this->role === 'owner' ? 'Owner' : 'Kreator';
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function photos()
    {
        return $this->hasMany(Photo::class)->latest();
    }

    public function vacancies()
    {
        return $this->hasMany(Vacancy::class);
    }

    public function rewards()
    {
        return $this->belongsToMany(Reward::class, 'redemptions')->withPivot('cost', 'active')->withTimestamps();
    }

    /** The redeemed item of this kind that is being worn. */
    public function equipped(string $kind): ?Reward
    {
        return $this->rewards()->where('kind', $kind)->wherePivot('active', true)->orderByPivot('updated_at', 'desc')->first();
    }

    /** One inbox, one account: "a.b+x@gmail.com" is the same mailbox as "ab@gmail.com". */
    public static function mailboxTaken(string $email, ?int $exceptId = null): bool
    {
        $wanted = self::mailbox($email);

        return self::where('email', 'like', '%@'.addcslashes(Str::after($wanted, '@'), '%_\\'))
            ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))
            ->pluck('email')->contains(fn ($other) => self::mailbox($other) === $wanted);
    }

    /** The inbox behind an address, whatever dots or +tags it was written with. */
    public static function mailbox(string $address): string
    {
        [$local, $domain] = explode('@', Str::lower($address), 2) + [1 => ''];
        $local = Str::before($local, '+');

        return ($domain === 'gmail.com' ? str_replace('.', '', $local) : $local).'@'.$domain;
    }

    public static function mailboxBanned(string $email): bool
    {
        return DB::table('banned_emails')->where('email', self::mailbox($email))->exists();
    }

    /** Deletes the account and every file it uploaded. The rows follow by cascade. */
    public function purge(): void
    {
        $files = [$this->avatar, $this->cover, $this->resume, ...$this->photos()->pluck('path')];
        $pages = ['/u/'.$this->id, ...$this->vacancies()->get()->map->url()];
        foreach ([...$this->projects()->get(), ...$this->services()->get()] as $item) {
            $files = [...$files, ...$item->files()];
            $pages[] = $item->url();
        }
        $pages = [...$pages, ...$this->devlogs()->get()->map->url()];
        Report::whereIn('url', $pages)->delete();
        DB::table('notifications')->where('data->url', '/u/'.$this->id)->delete();
        foreach ([...$this->projects()->get(), ...$this->services()->get()] as $item) {
            DB::table('notifications')->where('data->url', 'like', $item->url().'%')->delete();
        }
        $this->notifications()->delete();
        Storage::disk('public')->delete(array_values(array_filter($files)));
        $this->delete();
    }

    /** People shown as creators: members, and anyone else with published work. */
    public function scopeCreators($query)
    {
        return $query->where(fn ($q) => $q->where('role', 'kreator')
            ->orWhereHas('projects', fn ($p) => $p->published())->orWhereHas('services', fn ($s) => $s->published()));
    }

    /** Likes, reviews or contacts other people left on this account's published items. */
    private function received(string $table, string $items = 'projects', string $key = 'project_id')
    {
        return DB::table($table)->join($items, "$items.id", '=', "$table.$key")
            ->where("$items.user_id", $this->id)->where("$items.verified", true)->where("$table.user_id", '!=', $this->id);
    }

    /**
     * The table in the community guidelines: register 50, work 100, service 50, like 10, good review 25,
     * finished order 15, devlog 5 (three a day), plus the daily check-ins.
     */
    public function xp(): int
    {
        $base = $this->base_xp ?: 50 + $this->projects()->published()->count() * 100 + $this->services()->published()->count() * 50;

        return $base + $this->received('likes')->count() * 10
            + $this->received('reviews')->where('rating', '>=', 4)->count() * 25
            + $this->received('service_reviews', 'services', 'service_id')->where('rating', '>=', 4)
                ->whereExists(fn ($q) => $q->from('service_contacts as done')->whereColumn('done.service_id', 'service_reviews.service_id')
                    ->whereColumn('done.user_id', 'service_reviews.user_id')->whereNotNull('done.completed_at'))->count() * 25
            + $this->received('service_contacts', 'services', 'service_id')->whereNotNull('service_contacts.completed_at')->count() * 15
            + $this->devlogXp() + (int) $this->bonus_xp;
    }

    /** KeyCoins: work 25, service 15, like 5, check-ins and achievements, minus what was redeemed. */
    public function coins(): int
    {
        $earned = (int) $this->base_coins + $this->projects()->published()->count() * 25
            + $this->services()->published()->count() * 15 + $this->received('likes')->count() * 5
            + (int) DB::table('checkins')->where('user_id', $this->id)->sum('coins')
            + (int) DB::table('achievements')->where('user_id', $this->id)->sum('coins');

        return max(0, $earned - (int) DB::table('redemptions')->where('user_id', $this->id)->sum('cost'));
    }

    public function level(): int
    {
        return 1 + intdiv($this->xp(), 200);
    }

    public function levelTitle(): string
    {
        $xp = $this->xp();

        return match (true) {
            $xp >= 1000 => 'Master',
            $xp >= 500 => 'Adept',
            $xp >= 200 => 'Apprentice',
            default => 'Novice',
        };
    }
}
