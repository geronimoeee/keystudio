<?php

namespace App\Livewire;

use App\Models\Project;
use App\Models\User;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Explore extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $type = '';

    #[Url]
    public string $platform = '';

    #[Url]
    public string $year = '';

    #[Url]
    public string $sort = 'latest';

    public int $perPage = 18;

    public string $viewMode = 'grid';

    public bool $onlyTeam = false;

    public bool $onlyDemo = false;

    public bool $onlyVideo = false;

    public function updated($name): void
    {
        if ($name !== 'viewMode') {
            $this->resetPage();
        }
    }

    public function setPresetSearch(string $term): void
    {
        $this->search = $term;
        $this->resetPage();
    }

    public function filterByType(string $type): void
    {
        $this->type = $type;
        $this->resetPage();
    }

    public function setViewMode(string $mode): void
    {
        $this->viewMode = $mode === 'compact' ? 'compact' : 'grid';
    }

    public function toggleTeam(): void
    {
        $this->onlyTeam = ! $this->onlyTeam;
        $this->resetPage();
    }

    public function toggleDemo(): void
    {
        $this->onlyDemo = ! $this->onlyDemo;
        $this->resetPage();
    }

    public function toggleVideo(): void
    {
        $this->onlyVideo = ! $this->onlyVideo;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset();
        $this->resetPage();
    }

    public function render()
    {
        $like = fn (string $s) => '%'.addcslashes($s, '%_\\').'%';
        $query = Project::published()->forCard()
            ->when($this->search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', $like($this->search))
                ->orWhere('summary', 'like', $like($this->search))
                ->orWhere('type', 'like', $like($this->search))
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $like($this->search))
                    ->orWhere('headline', 'like', $like($this->search)))))
            ->when($this->type !== '', fn ($q) => $q->where('type', $this->type))
            ->when($this->platform !== '', fn ($q) => $q->whereRaw('lower(platforms) like ?', [mb_strtolower($like($this->platform))]))
            ->when((int) $this->year, fn ($q) => $q->whereYear('created_at', (int) $this->year))
            ->when($this->onlyTeam, fn ($q) => $q->where(fn ($q) => $q->whereJsonLength('members', '>', 0)->orWhereHas('teammates')))
            ->when($this->onlyDemo, fn ($q) => $q->whereNotNull('demo_url'))
            ->when($this->onlyVideo, fn ($q) => $q->whereNotNull('youtube_url'));

        match ($this->sort) {
            'popular' => $query->orderByDesc('views'),
            'most_liked' => $query->orderByDesc('likes_count'),
            'most_reviewed' => $query->orderByDesc('reviews_count'),
            'title_asc' => $query->orderBy('title'),
            'oldest' => $query->oldest(),
            default => $query->latest(),
        };

        $projects = $query->paginate(min(max($this->perPage, 12), 48));
        User::loadXp($projects->pluck('user'));

        return view('livewire.explore', [
            'projects' => $projects,
            'typeCounts' => Project::published()->selectRaw('type, count(*) as c')->groupBy('type')->orderByDesc('c')->pluck('c', 'type')->all(),
            'years' => Project::published()->selectRaw('year(created_at) as y')->distinct()->orderByDesc('y')->pluck('y'),
            'stats' => ['projects' => Project::published()->count(), 'users' => User::creators()->count(), 'views' => (int) Project::published()->sum('views')],
        ]);
    }
}
