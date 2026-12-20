<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Event;
use App\Models\User;
use App\Notifications\Activity;
use App\Models\Reward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Owner-written content: articles, events and the reward catalogue. */
class ContentController extends Controller
{
    private const IMAGE = 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';

    /** Field name => [label, input type, rules, select options]. */
    private function kind(string $kind): array
    {
        return match ($kind) {
            'articles' => ['label' => 'Artikel', 'model' => Article::class, 'fields' => [
                'title' => ['Judul', 'text', 'required|string|max:200'],
                'category' => ['Kategori', 'select', 'required|in:' . implode(',', Article::CATEGORIES), array_combine(Article::CATEGORIES, Article::CATEGORIES)],
                'excerpt' => ['Ringkasan', 'text', 'required|string|max:300'],
                'body' => ['Isi artikel', 'textarea', 'required|string|max:20000'],
                'image' => ['Gambar (maks 2 MB)', 'file', self::IMAGE],
            ]],
            'events' => ['label' => 'Event', 'model' => Event::class, 'fields' => [
                'title' => ['Nama event', 'text', 'required|string|max:200'],
                'starts_on' => ['Tanggal', 'date', 'required|date'],
                'location' => ['Lokasi', 'text', 'required|string|max:150'],
                'subtitle' => ['Subjudul (opsional)', 'text', 'nullable|string|max:200'],
                'tags' => ['Tag, pisahkan dengan koma (opsional)', 'text', 'nullable|string|max:200'],
                'link' => ['Link pendaftaran', 'url', 'nullable|url:http,https|max:255'],
                'description' => ['Deskripsi', 'textarea', 'required|string|max:5000'],
                'image' => ['Gambar (maks 2 MB)', 'file', self::IMAGE],
            ]],
            'rewards' => ['label' => 'Hadiah', 'model' => Reward::class, 'fields' => [
                'name' => ['Nama hadiah', 'text', 'required|string|max:100'],
                'kind' => ['Jenis', 'select', 'required|in:' . implode(',', array_keys(Reward::KINDS)), Reward::KINDS],
                'value' => ['Isi: warna (#ff00aa) untuk bingkai/nama, teks gelar, emoji pet, atau link unduhan', 'text', 'required|string|max:255'],
                'cost' => ['Harga (KeyCoins)', 'number', 'required|integer|min:1|max:1000000'],
                'description' => ['Deskripsi', 'text', 'required|string|max:300'],
            ]],
            default => abort(404),
        };
    }

    public function index(Request $request, string $kind)
    {
        $config = $this->kind($kind);

        return view('admin-content', [
            'kind' => $kind,
            'label' => $config['label'],
            'fields' => $config['fields'],
            'items' => $config['model']::latest()->get(),
            'item' => $config['model']::find((int) $request->query('edit')) ?? new $config['model'],
        ]);
    }

    public function save(Request $request, string $kind, ?int $id = null)
    {
        $config = $this->kind($kind);
        $rules = array_map(fn($f) => explode('|', $f[2]), $config['fields']);
        if ($kind === 'rewards') {
            $rules['value'] = match ($request->input('kind')) {
                'frame', 'name' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
                'download' => ['required', 'url:http,https', 'max:255'],
                default => ['required', 'string', 'max:60'],
            };
        }
        $data = $request->validate($rules);
        $item = $id ? $config['model']::findOrFail($id) : new $config['model'];
        unset($data['image']);
        if ($request->hasFile('image')) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store($kind, 'public');
        }
        $item->fill($data)->save();
        if ($kind === 'events' && ! $id) {
            User::where('event_alerts', true)->get()->each(fn(User $u) => Activity::send($u, 'Event baru: ' . $item->title, '/event'));
        }

        return redirect('/admin/content/' . $kind)->with('ok', $config['label'] . ' disimpan.');
    }

    public function destroy(string $kind, int $id)
    {
        $config = $this->kind($kind);
        $item = $config['model']::findOrFail($id);
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();

        return redirect('/admin/content/' . $kind)->with('ok', $config['label'] . ' dihapus.');
    }
}
