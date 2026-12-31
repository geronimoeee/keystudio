<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Event;
use App\Models\Project;
use App\Models\Reward;
use App\Models\Service;
use App\Models\User;
use App\Support\Visits;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function home()
    {
        // Same section order as the original home page.
        $byType = collect(['Web Application', 'Mobile App (Android)', 'Desktop App (Windows)', 'Desktop App (MacOS)', 'Game (Mobile)', 'Game (PC/Console)'])
            ->mapWithKeys(fn ($type) => [$type => Project::published()->forCard()->where('type', $type)->latest()->take(8)->get()])
            ->filter->isNotEmpty();

        return view('home', [
            'stats' => ['projects' => Project::published()->count(), 'views' => (int) Project::published()->sum('views'), 'users' => User::creators()->count()],
            'pick' => Project::published()->forCard()->orderByDesc('featured')->orderByDesc('views')->first(),
            'latest' => Project::published()->forCard()->latest()->take(8)->get(),
            'best' => Project::published()->forCard()->orderByDesc('likes_count')->orderByDesc('views')->take(4)->get(),
            'byType' => $byType,
            'services' => Service::published()->with('user')->latest()->take(3)->get(),
            'rewards' => Reward::orderBy('cost')->take(4)->get(),
        ]);
    }

    public function leaderboard()
    {
        $people = User::creators()->get(['id', 'name', 'headline', 'avatar', 'base_xp', 'bonus_xp']);
        User::loadXp($people);

        return view('leaderboard', [
            'people' => $people->sortByDesc(fn (User $u) => $u->xp())->take(100)->values(),
            'works' => Project::published()->forCard()->orderByDesc('likes_count')->orderByDesc('views')->take(12)->get(),
        ]);
    }

    public function project(Project $project)
    {
        abort_unless($project->visibleTo(auth()->user()), 404);

        // Count one view per visitor per day.
        if ($project->verified && auth()->id() !== $project->user_id && Visits::first('project:'.$project->id)) {
            $project->increment('views');
        }

        return view('project', ['project' => $project]);
    }

    public function profile(User $user)
    {
        $followers = $user->followers()->get();
        $following = $user->following()->get();
        User::loadXp([$user, ...$followers, ...$following]);
        $people = fn (Collection $users) => $users->map(fn (User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'headline' => $u->headline,
            'level' => $u->level(),
            'avatar_url' => $u->avatarUrl(),
        ]);
        // Email is for the account itself. Unverified works also show to the hub owner.
        $private = auth()->id() === $user->id;
        // One view per visitor per day, for the owner's chart.
        if (! $private && Visits::first('profile:'.$user->id)) {
            $row = ['user_id' => $user->id, 'day' => today()->toDateString()];
            DB::table('profile_views')->insertOrIgnore($row + ['views' => 0]);
            DB::table('profile_views')->where($row)->increment('views');
        }
        $allWorks = $private || (bool) auth()->user()?->can('admin');
        $projects = $user->projects()->when(! $allWorks, fn ($q) => $q->published())->forCard()->latest()->get();

        return view('profile', [
            'user' => $user,
            'private' => $private,
            'services' => $user->services()->when(! $allWorks, fn ($q) => $q->published())->latest()->get(),
            'photos' => $user->photos,
            'projects' => $projects,
            'followers' => $people($followers),
            'following' => $people($following),
            'followerCount' => $followers->count(),
            'followingCount' => $following->count(),
            'likes' => $projects->sum('likes_count'),
            'views' => $projects->sum('views'),
        ]);
    }

    public function articles(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $like = '%'.addcslashes($search, '%_\\').'%';
        $category = (string) $request->query('category');

        return view('pages.articles', [
            'category' => $category,
            'articles' => Article::when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('excerpt', 'like', $like)))
                ->when($category !== '', fn ($q) => $q->where('category', $category))
                ->latest()->paginate(9)->withQueryString(),
        ]);
    }

    public function article(Article $article)
    {
        if (Visits::first('article:'.$article->id)) {
            $article->increment('views');
        }

        return view('pages.article', ['article' => $article, 'related' => Article::where('id', '!=', $article->id)->latest()->take(3)->get()]);
    }

    public function notifyEvents(Request $request)
    {
        $user = $request->user();
        $user->forceFill(['event_alerts' => ! $user->event_alerts])->save();

        return redirect('/event#kabar');
    }

    public function events()
    {
        return view('pages.event', [
            'upcoming' => Event::whereDate('starts_on', '>=', today())->orderBy('starts_on')->get(),
            'past' => Event::whereDate('starts_on', '<', today())->orderByDesc('starts_on')->take(12)->get(),
        ]);
    }
}
