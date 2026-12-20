<?php

namespace App\Http\Controllers;

use App\Models\Devlog;
use App\Models\Project;
use App\Models\Report;
use App\Models\Service;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Http\Request;

/** Members flag something for the owner to look at. */
class ReportController extends Controller
{
    public function project(Request $request, Project $project)
    {
        abort_unless($project->verified, 404);

        return $this->store($request, $project->user_id, $project->title, $project->url());
    }

    public function service(Request $request, Service $service)
    {
        abort_unless($service->verified, 404);

        return $this->store($request, $service->user_id, $service->title, $service->url());
    }

    public function profile(Request $request, User $user)
    {
        return $this->store($request, $user->id, 'Profil ' . $user->name, '/u/' . $user->id);
    }

    public function vacancy(Request $request, Vacancy $vacancy)
    {
        return $this->store($request, $vacancy->user_id, $vacancy->title, $vacancy->url());
    }

    public function devlog(Request $request, Devlog $devlog)
    {
        return $this->store($request, $devlog->user_id, 'Devlog ' . $devlog->user->name, $devlog->url());
    }

    private function store(Request $request, int $ownerId, string $title, string $url)
    {
        abort_if($ownerId === $request->user()->id, 403);
        $reason = $request->validate(['reason' => 'required|string|max:500'])['reason'];
        Report::updateOrCreate(['user_id' => $request->user()->id, 'url' => $url], ['title' => $title, 'reason' => $reason]);

        return redirect($url)->with('ok', 'Laporan terkirim ke Key.');
    }
}
