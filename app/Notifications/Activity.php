<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Notification;

/** One line under the bell in the dashboard header. */
class Activity extends Notification
{
    public function __construct(public string $text, public string $url) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['text' => $this->text, 'url' => $this->url];
    }

    /** Replaces an unread copy, so like/unlike/like does not pile up. */
    public static function send(User $to, string $text, string $url): void
    {
        $to->unreadNotifications()->get()
            ->filter(fn ($n) => $n->data['text'] === $text && $n->data['url'] === $url)
            ->each->delete();
        $to->notify(new self($text, $url));
    }
}
