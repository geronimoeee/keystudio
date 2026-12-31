<?php

namespace App\Livewire;

use App\Models\User;
use App\Notifications\Activity;
use Livewire\Attributes\Locked;
use Livewire\Component;

class FollowButton extends Component
{
    #[Locked]
    public int $userId;

    public function toggleFollow()
    {
        if (! auth()->check()) {
            return redirect('/kreator/login');
        }
        if (auth()->id() !== $this->userId) {
            $user = User::findOrFail($this->userId);
            if ($user->followers()->toggle(auth()->id())['attached']) {
                Activity::send($user, auth()->user()->name.' mulai mengikutimu.', '/u/'.auth()->id());
            }
        }
    }

    public function render()
    {
        return view('livewire.follow-button', [
            'following' => auth()->check() && auth()->user()->following()->whereKey($this->userId)->exists(),
        ]);
    }
}
