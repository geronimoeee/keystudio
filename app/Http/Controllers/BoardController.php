<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\Reward;
use App\Models\User;
use App\Models\Vacancy;
use App\Support\Wa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Member boards: vacancies, activity photos and the KeyCoins shop. */
class BoardController extends Controller
{
    public function jobs(Request $request)
    {
        return view('jobs', ['vacancies' => Vacancy::with('user')->when((int) $request->query('lowongan'), fn($q, $id) => $q->whereKey($id))->latest()->paginate(10)]);
    }

    public function storeJob(Request $request)
    {
        $request->user()->vacancies()->create($request->validate([
            'title' => 'required|string|max:150',
            'company' => 'nullable|string|max:150',
            'description' => 'required|string|max:2000',
            'budget' => 'nullable|string|max:100',
            'whatsapp' => Wa::RULE,
        ]));

        return back()->with('ok', 'Lowongan dipasang.');
    }

    public function destroyJob(Request $request, Vacancy $vacancy)
    {
        abort_unless($vacancy->user_id === $request->user()->id || $request->user()->can('admin'), 403);
        $vacancy->delete();

        return back()->with('ok', 'Lowongan dihapus.');
    }

    public const MAX_PHOTOS = 12;

    public function gallery(Request $request)
    {
        return view('my-gallery', ['photos' => $request->user()->photos()->latest()->get(), 'max' => self::MAX_PHOTOS]);
    }

    public function storePhoto(Request $request)
    {
        if ($request->user()->photos()->count() >= self::MAX_PHOTOS) {
            return back()->withErrors(['photo' => 'Galeri sudah penuh, maksimal ' . self::MAX_PHOTOS . ' foto.']);
        }
        $data = $request->validate(['photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120', 'caption' => 'nullable|string|max:150']);
        $request->user()->photos()->create(['path' => $request->file('photo')->store('photos', 'public'), 'caption' => $data['caption'] ?? null]);

        return back()->with('ok', 'Foto ditambahkan.');
    }

    public function destroyPhoto(Request $request, Photo $photo)
    {
        abort_unless($photo->user_id === $request->user()->id || $request->user()->can('admin'), 403);
        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return back()->with('ok', 'Foto dihapus.');
    }

    public function rewards(Request $request)
    {
        return view('rewards', [
            'rewards' => Reward::orderBy('cost')->get(),
            'owned' => $request->user()->rewards()->pluck('rewards.id')->all(),
            'worn' => $request->user()->rewards()->wherePivot('active', true)->pluck('rewards.id')->all(),
            'coins' => $request->user()->coins(),
        ]);
    }

    /** Buys an item, or puts an owned one back on. */
    public function redeem(Request $request, Reward $reward)
    {
        $message = DB::transaction(function () use ($request, $reward) {
            // Locked so two quick clicks cannot spend the same coins twice.
            $user = User::whereKey($request->user()->id)->lockForUpdate()->first();
            $owned = $user->rewards()->whereKey($reward->id)->exists();
            if ($owned && $request->boolean('off')) {
                $user->rewards()->updateExistingPivot($reward->id, ['active' => false]);

                return $reward->name . ' dilepas.';
            }
            if (! $owned && $user->coins() < $reward->cost) {
                return 'KeyCoins belum cukup.';
            }
            // One worn item per kind.
            foreach ($user->rewards()->where('kind', $reward->kind)->pluck('rewards.id') as $id) {
                $user->rewards()->updateExistingPivot($id, ['active' => false]);
            }
            if ($owned) {
                $user->rewards()->updateExistingPivot($reward->id, ['active' => true, 'updated_at' => now()]);

                return $reward->name . ' dipakai.';
            }
            $user->rewards()->attach($reward->id, ['cost' => $reward->cost]);

            return $reward->name . ' berhasil ditukar.';
        });

        return back()->with('ok', $message);
    }
}
