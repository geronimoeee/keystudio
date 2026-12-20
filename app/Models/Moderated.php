<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

/** Things the hub owner checks before the public sees them: works and services. */
trait Moderated
{
    protected static function bootModerated(): void
    {
        static::deleted(function ($item) {
            Report::where('url', $item->url())->delete();
            // Bell entries pointing at the page would now open a 404.
            DB::table('notifications')->where('data->url', 'like', $item->url().'%')->delete();
        });
    }

    public function scopePublished($query)
    {
        return $query->where($this->qualifyColumn('verified'), true);
    }

    public function scopePending($query)
    {
        return $query->where($this->qualifyColumn('verified'), false)->whereNull($this->qualifyColumn('review_note'));
    }

    /** Waiting for the owner: new items, and published ones edited since the last look. */
    public function scopeNeedsOwner($query)
    {
        return $query->where(fn ($q) => $q->where(fn ($w) => $w->pending())->orWhere($this->qualifyColumn('needs_recheck'), true));
    }

    public function files(): array
    {
        return array_values(array_filter([$this->thumbnail, ...($this->screenshots ?? [])]));
    }

    public function gallery(): array
    {
        return array_merge([$this->thumbUrl()], array_map(fn ($s) => '/uploads/'.$s, $this->screenshots ?? []));
    }

    public function youtubeId(): ?string
    {
        return preg_match('~(?:v=|youtu\.be/|embed/|shorts/)([\w-]{11})~', (string) $this->youtube_url, $m) ? $m[1] : null;
    }

    /** The one form a video link is stored and shown in, or null when it is not a YouTube video. */
    public static function youtubeLink(?string $value): ?string
    {
        return preg_match('~^([\w-]{11})$|(?:v=|youtu\.be/|embed/|shorts/)([\w-]{11})~', (string) $value, $m) ? 'https://www.youtube.com/watch?v='.($m[2] ?? $m[1]) : null;
    }

    /** Changes whenever the member-written content does, so an approval cannot land on something the owner never saw. */
    public function fingerprint(): string
    {
        return md5(json_encode($this->only($this->getFillable())));
    }

    public function visibleTo(?User $user): bool
    {
        return $this->verified || ($user && ($user->id === $this->user_id || $user->can('admin')));
    }

    /**
     * Call before saving what a member sends in. A published item stays up after an edit and is
     * flagged for another look; a rejected one goes back into the queue.
     */
    public function submit(User $by): void
    {
        if ($by->can('admin')) {
            $this->verified = true;
        } elseif (! $this->exists) {
            $this->verified = false;
        } elseif ($this->verified) {
            $this->needs_recheck = true;
        } else {
            $this->review_note = null;
        }
    }
}
