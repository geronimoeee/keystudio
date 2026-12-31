<?php

namespace App\Http\Controllers;

use App\Models\Devlog;
use App\Models\Project;
use App\Models\Report;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceReview;
use App\Models\User;
use App\Models\Vacancy;
use App\Notifications\Activity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    private const TABS = ['ringkasan', 'karya', 'jasa', 'laporan', 'ulasan', 'lowongan', 'pengguna'];

    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), self::TABS, true) ? $request->query('tab') : 'ringkasan';
        $search = trim((string) $request->query('q'));
        $like = '%'.addcslashes($search, '%_\\').'%';
        $status = in_array($request->query('status'), ['pending', 'edited', 'published', 'rejected'], true) ? $request->query('status') : '';

        $filter = fn ($query) => $query
            ->when($search !== '', fn ($q) => $q->where('title', 'like', $like))
            ->when($status === 'pending', fn ($q) => $q->pending())
            ->when($status === 'edited', fn ($q) => $q->where('needs_recheck', true))
            ->when($status === 'published', fn ($q) => $q->published())
            ->when($status === 'rejected', fn ($q) => $q->where('verified', false)->whereNotNull('review_note'))
            ->latest()->paginate(10)->withQueryString();

        $data = match ($tab) {
            'ringkasan' => [
                'stats' => [
                    ['Menunggu kamu', Project::needsOwner()->count() + Service::needsOwner()->count(), 'fa-hourglass-half', 'bg-yellow-300', '/admin?tab=karya&status=pending'],
                    ['Laporan', Report::count(), 'fa-flag', 'bg-rose-300', '/admin?tab=laporan'],
                    ['Kreator', User::where('role', 'kreator')->count(), 'fa-users', 'bg-sky-300', '/admin?tab=pengguna'],
                    ['Karya tayang', Project::published()->count(), 'fa-layer-group', 'bg-lime-300', '/admin?tab=karya'],
                    ['Jasa tayang', Service::published()->count(), 'fa-briefcase', 'bg-violet-300', '/admin?tab=jasa'],
                    ['Total dilihat', (int) Project::sum('views') + (int) Service::sum('views'), 'fa-eye', 'bg-white', '/'],
                ],
                'queue' => Project::needsOwner()->forCard()->get()->concat(Service::needsOwner()->with('user')->get())->sortBy('created_at')->values(),
                'reports' => Report::with('user')->latest()->paginate(5),
                'activity' => $this->activity(),
            ],
            'karya' => ['items' => $filter(Project::forCard()->where('draft', false))],
            'jasa' => ['items' => $filter(Service::with('user'))],
            'laporan' => ['reports' => Report::with('user')->latest()->paginate(15)->withQueryString()],
            'ulasan' => [
                'reviews' => Review::with(['user', 'project'])->latest()->paginate(10, pageName: 'karya')->withQueryString(),
                'serviceReviews' => ServiceReview::with(['user', 'service'])->latest()->paginate(10, pageName: 'jasa')->withQueryString(),
            ],
            'lowongan' => ['vacancies' => Vacancy::with('user')->latest()->paginate(10)->withQueryString()],
            'pengguna' => ['users' => User::withCount(['projects', 'services'])
                ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)))
                ->latest('id')->paginate(15)->withQueryString()],
        };

        User::loadXp($data['users'] ?? []);

        return view('admin', $data + compact('tab', 'search', 'status'));
    }

    /** The newest things that happened, across the hub: [icon, text, link, time]. */
    private function activity(): Collection
    {
        $take = fn ($query) => $query->latest()->take(8)->get();

        return collect()
            ->concat($take(User::query())->map(fn ($u) => ['fa-user-plus', $u->name.' bergabung', '/u/'.$u->id, $u->created_at]))
            ->concat($take(Project::with('user')->where('draft', false))->map(fn ($p) => ['fa-layer-group', $p->user->name.' mengunggah '.$p->title, $p->url(), $p->created_at]))
            ->concat($take(Service::with('user'))->map(fn ($s) => ['fa-briefcase', $s->user->name.' menawarkan '.$s->title, $s->url(), $s->created_at]))
            ->concat($take(Review::with(['user', 'project']))->map(fn ($r) => ['fa-comment', $r->user->name.' mengulas '.$r->project->title, $r->project->url(), $r->created_at]))
            ->concat($take(ServiceReview::with(['user', 'service']))->map(fn ($r) => ['fa-comment', $r->user->name.' mengulas '.$r->service->title, $r->service->url(), $r->created_at]))
            ->concat($take(Devlog::with('user'))->map(fn ($d) => ['fa-code-branch', $d->user->name.' menulis devlog', $d->url(), $d->created_at]))
            ->concat($take(Vacancy::with('user'))->map(fn ($v) => ['fa-bullhorn', $v->user->name.' memasang lowongan '.$v->title, $v->url(), $v->created_at]))
            ->sortByDesc(fn ($row) => $row[3])->take(8)->values();
    }

    public function verify(Project $project)
    {
        return $this->toggleVerified($project);
    }

    public function reject(Request $request, Project $project)
    {
        return $this->turnDown($request, $project);
    }

    public function checked(Project $project)
    {
        return $this->markChecked($project);
    }

    public function verifyService(Service $service)
    {
        return $this->toggleVerified($service);
    }

    public function rejectService(Request $request, Service $service)
    {
        return $this->turnDown($request, $service);
    }

    public function checkedService(Service $service)
    {
        return $this->markChecked($service);
    }

    public function destroyService(Service $service)
    {
        Storage::disk('public')->delete($service->files());
        $service->delete();
        $this->tellRemoved($service, '/kreator/services');

        return back()->with('ok', 'Jasa dihapus.');
    }

    private function tellRemoved(Model $item, string $url): void
    {
        if (! $item->user->is(request()->user())) {
            Activity::send($item->user, $item->title.' dihapus oleh Key.', $url);
        }
    }

    public function destroyServiceReview(ServiceReview $review)
    {
        $review->delete();

        return back()->with('ok', 'Ulasan dihapus.');
    }

    /** Works keep the history their creator can read. */
    private function log(Model $item, string $action, ?string $note = null): void
    {
        if ($item instanceof Project) {
            $item->forceFill(['review_log' => [...($item->review_log ?? []), ['at' => now()->toDateTimeString(), 'action' => $action, 'note' => $note]]])->save();
        }
    }

    private const STALE = 'Isinya baru diubah pembuatnya. Cek lagi sebelum memutuskan.';

    /** True when the page the owner clicked on showed older content. */
    private function stale(Model $item): bool
    {
        return request()->filled('seen') && request('seen') !== $item->fingerprint();
    }

    private function toggleVerified(Model $item)
    {
        if ($this->stale($item)) {
            return back()->withErrors(['seen' => self::STALE]);
        }
        // The button says which state it wants: a double click or an old tab cannot flip it back.
        $on = request()->has('on') ? request()->boolean('on') : ! $item->verified;
        if ($on === (bool) $item->verified) {
            return back()->with('ok', 'Statusnya memang sudah begitu.');
        }
        $item->forceFill(['verified' => $on, 'review_note' => null, 'needs_recheck' => false])->save();
        $this->log($item, $item->verified ? 'Diverifikasi' : 'Verifikasi dicabut');
        Activity::send($item->user, $item->title.($item->verified ? ' sudah diverifikasi dan tayang.' : ' dicabut verifikasinya.'), $item->url());

        return back()->with('ok', $item->verified ? 'Diverifikasi.' : 'Verifikasi dicabut.');
    }

    private function turnDown(Request $request, Model $item)
    {
        if ($this->stale($item)) {
            return back()->withErrors(['seen' => self::STALE]);
        }
        $note = $request->validate(['note' => 'required|string|max:300'])['note'];
        $item->forceFill(['verified' => false, 'review_note' => $note, 'needs_recheck' => false])->save();
        $this->log($item, 'Ditolak', $note);
        Activity::send($item->user, $item->title.' ditolak: '.$note, $item instanceof Service ? '/kreator/services' : '/kreator/my-projects');

        return back()->with('ok', 'Ditolak, alasannya tampil di dashboard pembuat.');
    }

    private function markChecked(Model $item)
    {
        if ($this->stale($item)) {
            return back()->withErrors(['seen' => self::STALE]);
        }
        $item->forceFill(['needs_recheck' => false])->save();

        return back()->with('ok', 'Ditandai sudah dicek.');
    }

    /** Only one work can be the Editor's Pick. */
    public function feature(Project $project)
    {
        $on = ! $project->featured;
        Project::where('featured', true)->update(['featured' => false]);
        $project->forceFill(['featured' => $on])->save();

        return back()->with('ok', $on ? "Dijadikan Editor's Pick." : "Editor's Pick dilepas.");
    }

    public function destroyProject(Project $project)
    {
        $this->deleteFiles($project);
        $project->delete();
        $this->tellRemoved($project, '/kreator/my-projects');

        return back()->with('ok', 'Karya dihapus.');
    }

    public function destroyUser(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 403, 'Tidak bisa menghapus akun sendiri.');
        $ban = $request->boolean('ban');
        if ($ban) {
            DB::table('banned_emails')->insertOrIgnore(['email' => User::mailbox($user->email)]);
        }
        $user->purge();

        return back()->with('ok', $ban ? 'Pengguna dihapus dan emailnya diblokir.' : 'Pengguna dihapus.');
    }

    public function destroyReport(Report $report)
    {
        $report->delete();

        return back()->with('ok', 'Laporan ditutup.');
    }

    public function destroyReview(Review $review)
    {
        $review->delete();

        return back()->with('ok', 'Ulasan dihapus.');
    }

    private function deleteFiles(Project $project): void
    {
        Storage::disk('public')->delete($project->files());
    }
}
