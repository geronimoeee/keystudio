<?php

namespace App\Livewire;

use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Livewire\Component;

class GlobalSearch extends Component
{
    public string $query = '';

    public function render()
    {
        $term = trim($this->query);
        $like = '%'.addcslashes($term, '%_\\').'%';
        $ready = mb_strlen($term) >= 2;

        return view('livewire.global-search', [
            'ready' => $ready,
            'projects' => $ready ? Project::published()->where('title', 'like', $like)->latest()->take(6)->get() : collect(),
            'services' => $ready ? Service::published()->where('title', 'like', $like)->latest()->take(6)->get() : collect(),
            'users' => $ready ? User::creators()->where('name', 'like', $like)->take(6)->get() : collect(),
        ]);
    }
}
