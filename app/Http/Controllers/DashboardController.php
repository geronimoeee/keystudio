<?php

namespace App\Http\Controllers;

use App\Models\Devlog;
use App\Notifications\Activity;
use App\Support\Achievements;
use App\Support\Analytics;
use Illuminate\Http\Request;

/** The member's own room: stats, team invitations, the devlog journal and the bell. */
class DashboardController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $unlocked = Achievements::sync($user);
        $input = fn(string $key) => is_string($request->query($key)) ? trim($request->query($key)) : '';
        $category = isset(Devlog::CATEGORIES[$input('kategori')]) ? $input('kategori') : '';
        $search = $input('q');
        $like = '%' . addcslashes($search, '%_\\') . '%';

        return view('dashboard', [
            'user' => $user,
            'projects' => $user->projects()->forCard()->latest()->get(),
            'services' => $user->services()->with('contacts')->latest()->get(),
            'invites' => $user->invitedProjects()->where('draft', false)->with('user')->orderByPivot('accepted_at')->get(),
            'unlocked' => $unlocked,
            'week' => Analytics::week($user),
            'streak' => $user->streak(),
            'category' => $category,
            'search' => $search,
            'devlogs' => Devlog::with(['user', 'project'])
                ->when((int) $input('devlog'), fn($q, $id) => $q->whereKey($id))
                ->when($category !== '', fn($q) => $q->where('category', $category))
                ->when($search !== '', fn($q) => $q->where(fn($w) => $w->where('body', 'like', $like)
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', $like))))
                ->latest()->latest('id')->paginate(10)->withQueryString()->fragment('jurnal'),
            'stories' => Devlog::with('user')->where('created_at', '>=', now()->subDays(7))->latest()->latest('id')->get()
                ->unique('user_id')->take(8),
        ]);
    }

    public function storeDevlog(Request $request)
    {
        $data = $request->validateWithBag('devlog', [
            'category' => 'required|in:' . implode(',', array_keys(Devlog::CATEGORIES)),
            'body' => 'required|string|max:2000',
            // Only your own published work can be attached, so nothing hidden leaks into the feed.
            'project_id' => ['nullable', 'integer', function ($attribute, $value, $fail) use ($request) {
                if (! $request->user()->projects()->published()->whereKey($value)->exists()) {
                    $fail('Pilih karyamu sendiri yang sudah tayang.');
                }
            }],
        ]);
        $request->user()->devlogs()->create($data);

        return redirect('/kreator/dashboard#jurnal')->with('ok', 'Devlog terbit.');
    }

    public function destroyDevlog(Request $request, Devlog $devlog)
    {
        abort_unless($devlog->user_id === $request->user()->id || $request->user()->can('admin'), 403);
        $devlog->delete();

        return redirect('/kreator/dashboard#jurnal')->with('ok', 'Devlog dihapus.');
    }

    /** Accept or decline a team invitation, or leave a team joined earlier. */
    public function invite(Request $request, int $project)
    {
        $user = $request->user();
        $work = $user->invitedProjects()->whereKey($project)->firstOrFail();
        if ($request->input('action') === 'accept') {
            if (! $work->pivot->accepted_at) {
                $user->invitedProjects()->updateExistingPivot($work->id, ['accepted_at' => now()]);
                Activity::send($work->user, $user->name . ' bergabung ke tim ' . $work->title . '.', $work->url());
            }

            return back()->with('ok', 'Kamu masuk tim ' . $work->title . '.');
        }
        $user->invitedProjects()->detach($work->id);

        return back()->with('ok', 'Kamu tidak ada di tim ' . $work->title . '.');
    }

    public function openNotification(Request $request, string $notification)
    {
        $row = $request->user()->notifications()->findOrFail($notification);
        $row->markAsRead();

        return redirect($row->data['url']);
    }

    public function readNotifications(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back();
    }
}
