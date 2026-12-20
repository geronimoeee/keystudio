<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Support\RichText;
use App\Notifications\Activity;
use App\Support\Wa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProjectController extends Controller
{
    public function editProfile(Request $request)
    {
        $projects = $request->user()->projects()->forCard()->get();

        return view('kreator-profile', ['user' => $request->user(), 'karya' => $projects->count(), 'likes' => $projects->sum('likes_count')]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', $this->notReserved($request)],
            'bio' => 'nullable|string|max:500',
            'username' => ['nullable', 'alpha_dash', 'max:30', 'unique:users,username,' . $request->user()->id, $this->notReserved($request)],
            'skills' => 'nullable|string|max:300',
            'open_to_collab' => 'boolean',
            'domicile' => 'nullable|string|max:100',
            'headline' => 'nullable|string|max:60',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
            'languages' => 'nullable|string|max:200',
            'experience' => 'nullable|string|max:2000',
            'resume' => 'nullable|file|mimes:pdf|max:5120',
            'whatsapp' => ['nullable', ...array_slice(Wa::RULE, 1)],
            'socials' => 'array',
            'socials.*' => 'nullable|url:http,https|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        $user = $request->user();
        $data = $this->storeImages($request) + $data;
        $links = $data['socials'] ?? [];
        $links['whatsapp'] = empty($data['whatsapp']) ? null : Wa::url($data['whatsapp']);
        unset($data['whatsapp'], $data['resume']);
        if ($request->hasFile('resume') || $request->boolean('remove_resume')) {
            if ($user->resume) {
                Storage::disk('public')->delete($user->resume);
            }
            $data['resume'] = $request->file('resume')?->store('resumes', 'public');
        }
        $data['socials'] = [];
        foreach (User::SOCIALS as $key => [$title, $icon]) {
            if (! empty($links[$key])) {
                $data['socials'][] = ['url' => $links[$key], 'title' => $title, 'icon' => $icon];
            }
        }
        if (empty($data['username'])) {
            unset($data['username']);
        }
        $user->update($data);

        return back()->with('ok', 'Profil disimpan.');
    }

    /** One picture at a time, from the buttons on the profile itself. */
    public function updateImage(Request $request)
    {
        $request->validate([
            'avatar' => 'required_without:cover|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cover' => 'required_without:avatar|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        $request->user()->update($this->storeImages($request));

        return back()->with('ok', 'Foto diperbarui.');
    }

    /** Saves a new avatar or cover, drops the old file, and returns the new paths. */
    private function storeImages(Request $request): array
    {
        $paths = [];
        foreach (['avatar' => 'avatars', 'cover' => 'covers'] as $field => $folder) {
            if ($request->hasFile($field)) {
                if ($request->user()->$field) {
                    Storage::disk('public')->delete($request->user()->$field);
                }
                $paths[$field] = $request->file($field)->store($folder, 'public');
            }
        }

        return $paths;
    }

    public function mine(Request $request)
    {
        $user = $request->user();
        $input = fn(string $key) => is_string($request->query($key)) ? trim($request->query($key)) : '';
        [$role, $status, $search] = [$input('peran'), $input('status'), $input('q')];
        $joined = $user->invitedProjects()->wherePivotNotNull('accepted_at')->where('projects.verified', true)->pluck('projects.id');
        $all = fn() => Project::forCard()->where(fn($q) => match ($role) {
            'owner' => $q->where('projects.user_id', $user->id),
            'member' => $q->whereIn('projects.id', $joined),
            default => $q->where('projects.user_id', $user->id)->orWhereIn('projects.id', $joined),
        });
        $projects = $all()
            ->when($search !== '', fn($q) => $q->where('title', 'like', '%' . addcslashes($search, '%_\\') . '%'))
            ->when($status === 'live', fn($q) => $q->published())
            ->when($status === 'menunggu', fn($q) => $q->pending())
            ->when($status === 'ditolak', fn($q) => $q->where('verified', false)->whereNotNull('review_note'))
            ->when($status === 'draft', fn($q) => $q->where('draft', true))
            ->latest()->paginate(9)->withQueryString();

        return view('my-projects', [
            'projects' => $projects,
            'role' => $role,
            'status' => $status,
            'search' => $search,
            'total' => $user->projects()->count() + $joined->count(),
        ]);
    }

    /** Name and username only, for the team picker. */
    public function creators(Request $request)
    {
        $q = ltrim(trim((string) $request->query('q')), '@');
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }
        $like = '%' . addcslashes($q, '%_\\') . '%';

        return response()->json(User::creators()->whereNotNull('username')->whereKeyNot($request->user()->id)
            ->where(fn($w) => $w->where('name', 'like', $like)->orWhere('username', 'like', $like))
            ->take(6)->get()->map(fn(User $u) => ['name' => $u->name, 'username' => $u->username, 'avatar' => $u->avatarUrl()]));
    }

    public function create()
    {
        return view('project-form', ['project' => new Project]);
    }

    public function store(Request $request)
    {
        $draft = $request->input('action') === 'draft';
        $team = $this->team($request);
        $data = $this->validated($request, new Project, $draft);
        $project = $request->user()->projects()->make($data + ['members' => [], 'slug' => Project::slugFor($data['title'])]);
        $this->place($project, $request->user(), $draft);
        $project->save();
        $this->invite($project, $team);

        return $this->saved($project);
    }

    public function edit(Request $request, Project $project)
    {
        $this->own($request, $project);

        return view('project-form', ['project' => $project]);
    }

    public function update(Request $request, Project $project)
    {
        $this->own($request, $project);
        $old = [$project->thumbnail, $project->logo, $project->screenshots ?? []];
        $wasDraft = $project->draft;
        // Something already published cannot go back to being a draft.
        $draft = $request->input('action') === 'draft' && ! $project->verified;
        $team = $this->team($request);
        $data = $this->validated($request, $project, $draft);
        $project->fill($data);
        $this->place($project, $request->user(), $draft);
        $project->save();

        foreach (['thumbnail' => 0, 'logo' => 1, 'screenshots' => 2] as $field => $i) {
            if (isset($data[$field]) && $old[$i]) {
                Storage::disk('public')->delete($old[$i]);
            }
        }
        $this->invite($project, $team, $wasDraft);

        return $this->saved($project);
    }

    public function destroy(Request $request, Project $project)
    {
        // A verified work is locked against edits, but its creator may always take it down.
        abort_unless($project->user_id === $request->user()->id, 403);
        Storage::disk('public')->delete($project->files());
        $project->delete();

        return redirect('/kreator/my-projects')->with('ok', 'Karya dihapus.');
    }

    private function place(Project $project, User $by, bool $draft): void
    {
        $project->draft = $draft;
        if ($draft) {
            $project->verified = false;
            $project->review_note = null;
        } else {
            $project->submit($by);
        }
    }

    private function saved(Project $project)
    {
        if ($project->draft) {
            return redirect('/kreator/my-projects')->with('ok', 'Draft disimpan.');
        }

        return redirect('/project/' . $project->slug)->with('ok', $project->verified ? 'Karya terbit.' : 'Karya tersimpan, menunggu verifikasi Key.');
    }

    /** Ids behind the invited usernames; null when the form did not send the field. */
    private function team(Request $request): ?array
    {
        if (! $request->has('invites')) {
            return null;
        }
        $request->validate(['invites' => 'nullable|string|max:500']);
        $names = collect(explode(',', (string) $request->input('invites')))
            ->map(fn($name) => ltrim(Str::lower(trim($name)), '@'))->filter()->unique();
        $found = User::whereIn('username', $names)->get();
        $missing = $names->diff($found->map(fn(User $u) => Str::lower($u->username)));
        if ($missing->isNotEmpty()) {
            throw ValidationException::withMessages(['invites' => 'Username tidak ditemukan: ' . $missing->implode(', ')]);
        }

        return $found->where('id', '!=', $request->user()->id)->pluck('id')->all();
    }

    /** Members already on the team keep their answer. Nobody hears about a draft. */
    private function invite(Project $project, ?array $ids, bool $wasDraft = false): void
    {
        $added = $ids === null ? [] : $project->invitees()->sync($ids)['attached'];
        if ($project->draft) {
            return;
        }
        $people = $wasDraft ? $project->invitees()->wherePivotNull('accepted_at')->get() : User::findMany($added);
        foreach ($people as $user) {
            Activity::send($user, $project->user->name . ' mengundangmu ke tim ' . $project->title . '.', '/kreator/dashboard#undangan');
        }
    }

    private function notReserved(Request $request): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) use ($request) {
            if (! $request->user()->can('admin') && User::reserved($value)) {
                $fail('Nama itu khusus untuk pemilik hub.');
            }
        };
    }

    private function own(Request $request, Project $project): void
    {
        abort_unless($project->user_id === $request->user()->id, 403);
        abort_if($project->lockedFor($request->user()), 403, 'Karya yang sudah diverifikasi dikunci.');
    }

    /** Sending needs every starred field; a draft only needs its title. */
    private function validated(Request $request, Project $project, bool $draft): array
    {
        $need = fn($has = false) => $draft || $has ? 'nullable' : 'required';
        $image = ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'category' => $need() . '|in:' . implode(',', Project::CATEGORIES),
            'type' => $need() . '|in:' . implode(',', Project::TYPES),
            'summary' => [$need(), 'string', 'max:300'],
            'description' => [$need(), 'string', 'max:30000', function (string $attribute, mixed $value, \Closure $fail) {
                if (trim(str_replace("\u{a0}", ' ', html_entity_decode(strip_tags((string) $value)))) === '') {
                    $fail('Deskripsi masih kosong.');
                }
            }],
            'platforms' => 'nullable|string|max:200',
            'youtube_url' => [$need(), 'string', 'max:255', function (string $attribute, mixed $value, \Closure $fail) {
                if (! Project::youtubeLink((string) $value)) {
                    $fail('Isi 11 karakter ID video YouTube.');
                }
            }],
            'demo_url' => [$need(), 'url:http,https', 'max:255'],
            'repo_url' => 'nullable|url:http,https|max:255',
            'thumbnail' => [$need($project->thumbnail), ...$image],
            'logo' => [$need($project->logo), ...$image],
            'screenshots' => [$need($project->screenshots), 'array', 'max:6'],
            'screenshots.*' => $image,
        ], [], [
            'title' => 'judul',
            'category' => 'bidang',
            'type' => 'tipe',
            'summary' => 'ringkasan',
            'description' => 'deskripsi',
            'youtube_url' => 'link YouTube',
            'demo_url' => 'tautan pendukung',
            'repo_url' => 'repository',
            'logo' => 'logo',
        ]);
        foreach (['category', 'type', 'summary', 'description'] as $text) {
            $data[$text] ??= '';
        }
        if (RichText::isHtml($data['description'])) {
            $data['description'] = RichText::clean($data['description']);
        }
        if (array_key_exists('youtube_url', $data)) {
            $data['youtube_url'] = Project::youtubeLink($data['youtube_url']);
        }
        $data['platforms'] = array_values(array_filter(array_map('trim', explode(',', $data['platforms'] ?? ''))));
        unset($data['thumbnail'], $data['logo'], $data['screenshots']);
        foreach (['thumbnail' => 'thumbnails', 'logo' => 'logos'] as $field => $folder) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store($folder, 'public');
            }
        }
        if ($request->hasFile('screenshots')) {
            $data['screenshots'] = array_map(fn($f) => $f->store('screenshots', 'public'), $request->file('screenshots'));
        }

        return $data;
    }
}
