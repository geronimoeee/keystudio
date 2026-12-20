<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class OtpCode extends Notification
{
    public function __construct(public string $code, public string $purpose, public ?string $name = null) {}

    /**
     * Only the first word, letters only: anyone can type any address into the sign-up form,
     * so a name must not be able to carry a link or a message to a stranger's inbox.
     */
    public static function firstName(?string $name): ?string
    {
        $first = preg_replace("/[^\p{L}'-]/u", '', Str::before(trim((string) $name), ' '));

        return $first === '' ? null : Str::limit($first, 20, '');
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->code.' adalah kode '.$this->purpose.' Key Studio')
            ->view(['mail.otp', 'mail.otp-text'], ['code' => $this->code, 'purpose' => $this->purpose, 'name' => self::firstName($this->name), 'expiresAt' => now('Asia/Jakarta')->addMinutes(10)->format('H.i')]);
    }
}
