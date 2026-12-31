<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Fictional demo data only. */
    public function run(): void
    {
        // The demo accounts have a public password: never create them on a live server.
        if (User::exists() || ! app()->environment('local', 'testing')) {
            return;
        }
        $people = [['Demo Kreator', 'demo@example.com'], ['Rani Contoh', 'rani@example.com'], ['Bimo Contoh', 'bimo@example.com']];
        $users = array_map(fn ($p) => User::create(['name' => $p[0], 'email' => $p[1], 'password' => 'password123']), $people);

        $works = [
            ['Kasir Warung', 'Desktop App (Windows)', ['Windows']], ['Jejak Kota', 'Game (PC/Console)', ['PC']],
            ['Catat Harian', 'Mobile App (Android)', ['Android']], ['Kebun Pintar', 'Web Application', ['Web']],
            ['Lari Antariksa', 'Game (Mobile)', ['Android']], ['Stok Toko', 'Web Application', ['Web']],
            ['Teman Belajar', 'Mobile App (Android)', ['Android', 'Firebase']], ['Menara Lego', '3D Modeling / Animation', ['Unity']],
        ];
        foreach ($works as $i => [$title, $type, $platforms]) {
            $p = $users[$i % 3]->projects()->create([
                'slug' => Project::slugFor($title), 'title' => $title, 'type' => $type, 'category' => Project::CATEGORIES[0],
                'summary' => "Contoh karya $title untuk mencoba tampilan.",
                'description' => 'Ini data contoh. Ganti atau hapus setelah kamu mengunggah karya sendiri.',
                'platforms' => $platforms, 'members' => $i % 3 === 1 ? ['Anggota Contoh'] : [],
            ]);
            $p->views = 10 + $i * 7;
            $p->save();
            $p->likers()->attach(array_slice(array_map(fn ($u) => $u->id, $users), 0, $i % 3));
        }
    }
}
