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
            ->latest('id')->get();

        if ($this->filter === 'has_services') {
            $people = $people->filter(fn (User $u) => $u->services()->published()->exists())->values();
        } elseif ($this->filter === 'top_xp') {
            $people = $people->sortByDesc(fn (User $u) => $u->xp())->values();
        }
        $page = $this->getPage();

        return view('livewire.creators', [
            'users' => new LengthAwarePaginator($people->forPage($page, 12)->values(), $people->count(), 12, $page),
        ]);
    }
}
