<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class Creators extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filter = 'all';

    public function updated(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $like = '%'.addcslashes(trim($this->search), '%_\\').'%';
        $people = User::creators()->withCount(['projects' => fn ($q) => $q->published(), 'services' => fn ($q) => $q->published()])
            ->when(trim($this->search) !== '', fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('headline', 'like', $like)))
            ->when($this->filter === 'has_services', fn ($q) => $q->whereHas('services', fn ($s) => $s->published()))
            ->latest('id');

        if ($this->filter === 'top_xp') {
            // XP is not a column, so ranking needs everyone.
            $everyone = $people->get();
            User::loadXp($everyone);
            $page = $this->getPage();
            $users = new LengthAwarePaginator($everyone->sortByDesc(fn (User $u) => $u->xp())->forPage($page, 12)->values(), $everyone->count(), 12, $page);
        } else {
            $users = $people->paginate(12);
            User::loadXp($users);
        }

        return view('livewire.creators', ['users' => $users]);
    }
}
