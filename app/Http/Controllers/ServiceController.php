<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use App\Notifications\Activity;
use App\Support\Visits;
use App\Support\Wa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));
        $like = '%'.addcslashes($search, '%_\\').'%';
        $category = (string) $request->query('category');
        $priceType = (string) $request->query('priceType');

        $services = Service::published()->with('user')->withCount(['reviews', 'contacts'])->withAvg('reviews', 'rating')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('description', 'like', $like)))
            ->when(isset(Service::CATEGORIES[$category]), fn ($q) => $q->where('category', $category))
            ->when(isset(Service::PRICE_TYPES[$priceType]), fn ($q) => $q->where('price_type', $priceType))
            // Verified partners: the current content has been checked by the owner (not edited since).
            ->when($request->boolean('verified'), fn ($q) => $q->where('needs_recheck', false));
        match ($request->query('sortBy')) {
            'latest' => $services->latest(),
            'price_low' => $services->orderByRaw('price = 0')->orderBy('price'),
            'price_high' => $services->orderByDesc('price'),
            default => $services->orderByDesc('views')->latest(),
        };

        return view('pages.services', [
            'services' => $services->paginate(12)->withQueryString(),
            'counts' => Service::published()->selectRaw('category, count(*) as c')->groupBy('category')->pluck('c', 'category'),
            'total' => Service::published()->count(),
        ]);
    }

    public function show(Service $service)
    {
        abort_unless($service->visibleTo(auth()->user()), 404);
        if ($service->verified && auth()->id() !== $service->user_id && Visits::first('service:'.$service->id)) {
            $service->increment('views');
        }

        User::loadXp([$service->user]);

        return view('pages.service', [
            'service' => $service->loadCount(['reviews', 'contacts'])->load(['user', 'reviews.user']),
            'similar' => Service::published()->with('user')->where('id', '!=', $service->id)->where('category', $service->category)->latest()->take(4)->get(),
        ]);
    }

    public function mine(Request $request)
    {
        return view('my-services', ['services' => $request->user()->services()->with('contacts')->latest()->get()]);
    }

    public function create()
    {
        return view('service-form', ['service' => new Service]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $service = $request->user()->services()->make($data + ['slug' => Project::slugFor($data['title'])]);
        $service->submit($request->user());
        $service->save();

        return redirect('/services/'.$service->slug)->with('ok', $service->verified ? 'Jasa terbit.' : 'Jasa tersimpan, menunggu verifikasi Key.');
    }

    public function edit(Request $request, Service $service)
    {
        $this->own($request, $service);

        return view('service-form', ['service' => $service]);
    }

    public function update(Request $request, Service $service)
    {
        $this->own($request, $service);
        $old = [$service->thumbnail, $service->screenshots ?? []];
        $data = $this->validated($request);
        $service->fill($data);
        // Only the price may change while live: anything else could turn an approved service into a different one.
        if (! $request->user()->can('admin') && $service->verified && $service->isDirty(['title', 'category', 'description', 'whatsapp', 'youtube_url', 'thumbnail', 'screenshots'])) {
            $service->verified = false;
            $service->needs_recheck = false;
        }
        $service->submit($request->user());
        $service->save();
        if (isset($data['thumbnail']) && $old[0]) {
            Storage::disk('public')->delete($old[0]);
        }
        if (isset($data['screenshots'])) {
            Storage::disk('public')->delete($old[1]);
        }

        return redirect('/services/'.$service->slug)->with('ok', $service->verified ? 'Jasa diperbarui.' : 'Jasa diperbarui, disembunyikan sampai diverifikasi ulang oleh Key.');
    }

    public function destroy(Request $request, Service $service)
    {
        $this->own($request, $service);
        Storage::disk('public')->delete($service->files());
        $service->delete();

        return redirect('/kreator/services')->with('ok', 'Jasa dihapus.');
    }

    /** Counts one contact per signed-in person, then opens WhatsApp. A link on another site opens it without counting. */
    public function contact(Request $request, Service $service)
    {
        abort_unless($service->verified, 404);
        if ($request->user() && $request->user()->id !== $service->user_id && $request->header('Sec-Fetch-Site') !== 'cross-site') {
            if ($service->contacts()->syncWithoutDetaching([$request->user()->id])['attached']) {
                Activity::send($service->user, $request->user()->name.' menghubungi lewat WA soal '.$service->title.'.', '/kreator/services');
            }
        }

        return redirect()->away(Wa::url($service->whatsapp));
    }

    /** The creator says this contact became a finished order. Locked once that client has reviewed. */
    public function order(Request $request, Service $service, User $client)
    {
        $this->own($request, $service);
        $contact = $service->contacts()->whereKey($client->id)->firstOrFail();
        $done = (bool) $contact->pivot->completed_at;
        if ($done && $service->reviews()->where('user_id', $client->id)->exists()) {
            return back()->with('ok', 'Klien ini sudah memberi ulasan, ordernya tidak bisa dibatalkan.');
        }
        $service->contacts()->updateExistingPivot($client->id, ['completed_at' => $done ? null : now()]);
        if (! $done) {
            Activity::send($client, 'Order '.$service->title.' selesai. Kamu bisa memberi ulasan.', $service->url().'#reviews');
        }

        return back()->with('ok', $done ? 'Tanda selesai dibatalkan.' : 'Order ditandai selesai. '.$client->name.' sekarang bisa memberi ulasan.');
    }

    public function review(Request $request, Service $service)
    {
        abort_unless($service->verified, 404);
        abort_if($service->user_id === $request->user()->id || ! $service->reviewableBy($request->user()), 403);
        $data = $request->validate(['rating' => 'required|integer|between:1,5', 'body' => 'required|string|max:1000']);
        $service->reviews()->updateOrCreate(['user_id' => $request->user()->id], $data);
        Activity::send($service->user, $request->user()->name.' mengulas '.$service->title.'.', $service->url().'#reviews');

        return redirect('/services/'.$service->slug.'#reviews')->with('ok', 'Ulasan tersimpan.');
    }

    private function own(Request $request, Service $service): void
    {
        abort_unless($service->user_id === $request->user()->id, 403);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|in:'.implode(',', array_keys(Service::CATEGORIES)),
            'price_type' => 'required|in:'.implode(',', array_keys(Service::PRICE_TYPES)),
            'price' => 'exclude_if:price_type,negotiable|required|integer|min:1|max:1000000000',
            'description' => 'required|string|max:5000',
            'whatsapp' => Wa::RULE,
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'youtube_url' => ['nullable', 'string', 'max:255', function (string $attribute, mixed $value, \Closure $fail) {
                if (! Service::youtubeLink((string) $value)) {
                    $fail('Isi link video YouTube.');
                }
            }],
            'screenshots' => 'nullable|array|max:5',
            // 2 MB + 5 x 1.4 MB stays under PHP's 10 MB request limit.
            'screenshots.*' => 'image|mimes:jpg,jpeg,png,webp|max:1400',
        ]);
        $data['price'] ??= 0;
        if (array_key_exists('youtube_url', $data)) {
            $data['youtube_url'] = Service::youtubeLink($data['youtube_url']);
        }
        unset($data['thumbnail'], $data['screenshots']);
        if ($request->hasFile('screenshots')) {
            $data['screenshots'] = array_map(fn ($f) => $f->store('screenshots', 'public'), $request->file('screenshots'));
        }
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('services', 'public');
        }

        return $data;
    }
}
