<?php

namespace App\Livewire;

use App\Models\Project;
use App\Notifications\Activity;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ProjectShow extends Component
{
    #[Locked]
    public int $projectId;

    public string $tab = 'description';

    public bool $showLikes = false;

    public int $rating = 5;

    public string $body = '';

    public function setTab(string $tab): void
    {
        $this->tab = in_array($tab, ['description', 'specs', 'team', 'reviews'], true) ? $tab : 'description';
    }

    public function openLikesList(): void
    {
        $this->showLikes = true;
    }

    public function toggleLike()
    {
        if (! auth()->check()) {
            return redirect('/kreator/login');
        }
        $project = $this->project();
        // No liking your own work.
        if ($project->user_id !== auth()->id()) {
            if ($project->likers()->toggle(auth()->id())['attached']) {
                Activity::send($project->user, auth()->user()->name.' menyukai '.$project->title.'.', $project->url());
            }
        }
    }

    public function addReview()
    {
        if (! auth()->check()) {
            return redirect('/kreator/login');
        }
        $data = $this->validate(['rating' => 'required|integer|between:1,5', 'body' => 'required|string|max:1000']);
        $project = $this->project();
        if ($project->user_id === auth()->id()) {
            return;
        }
        $project->reviews()->updateOrCreate(['user_id' => auth()->id()], $data);
        Activity::send($project->user, auth()->user()->name.' mengulas '.$project->title.'.', $project->url());
        $this->reset('body');
    }

    private function project(): Project
    {
        $project = Project::findOrFail($this->projectId);
        abort_unless($project->visibleTo(auth()->user()), 404);

        return $project;
    }

    public function render()
    {
        $project = Project::forCard()->with(['likers', 'reviews.user'])->findOrFail($this->projectId);
        abort_unless($project->visibleTo(auth()->user()), 404);

        return view('livewire.project-show', [
            'p' => $project,
            'liked' => auth()->check() && $project->likers->contains(auth()->id()),
            'similar' => Project::published()->where('id', '!=', $project->id)->where('category', $project->category)->latest()->take(4)->get(),
        ]);
    }
}
