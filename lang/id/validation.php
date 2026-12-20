<?php

// Only the rules this site uses; anything else falls back to Laravel's English text.
$size = fn (string $word) => [
    'string' => ':Attribute '.$word.' :PH karakter.',
    'numeric' => ':Attribute '.$word.' :PH.',
    'file' => ':Attribute '.$word.' :PH KB.',
    'array' => ':Attribute '.$word.' :PH item.',
];
$limit = fn (string $word, string $placeholder) => array_map(fn ($text) => str_replace(':PH', $placeholder, $text), $size($word));

return [
    'required' => ':Attribute wajib diisi.',
    'required_without' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'email' => ':Attribute harus berupa alamat email yang benar.',
    'confirmed' => 'Konfirmasi :attribute tidak sama.',
    'current_password' => 'Password sekarang salah.',
    'unique' => ':Attribute itu sudah dipakai.',
    'regex' => 'Format :attribute salah.',
    'image' => ':Attribute harus berupa gambar.',
    'mimes' => ':Attribute harus berformat :values.',
    'url' => ':Attribute harus berupa link yang diawali http:// atau https://.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'date' => ':Attribute harus berupa tanggal.',
    'in' => 'Pilihan :attribute tidak tersedia.',
    'digits' => ':Attribute harus :digits angka.',
    'between' => ['numeric' => ':Attribute harus antara :min dan :max.'],
    'array' => ':Attribute tidak valid.',
    'boolean' => ':Attribute tidak valid.',
    'alpha_dash' => ':Attribute hanya boleh huruf, angka, strip, dan garis bawah.',
    'uploaded' => ':Attribute gagal diunggah. Coba file yang lebih kecil.',
    'max' => $limit('maksimal', ':max'),
    'min' => $limit('minimal', ':min'),

    'attributes' => [
        'name' => 'nama', 'gender' => 'jenis kelamin', 'password' => 'password', 'current_password' => 'password sekarang',
        'recovery_email' => 'email pemulihan', 'otp' => 'kode OTP', 'title' => 'judul', 'category' => 'kategori', 'type' => 'tipe',
        'summary' => 'ringkasan', 'description' => 'deskripsi', 'thumbnail' => 'thumbnail', 'screenshots' => 'screenshot',
        'screenshots.*' => 'screenshot', 'youtube_url' => 'link YouTube', 'demo_url' => 'link demo', 'repo_url' => 'link source code',
        'price' => 'harga', 'price_type' => 'jenis harga', 'whatsapp' => 'nomor WhatsApp', 'body' => 'isi', 'rating' => 'rating',
        'reason' => 'alasan', 'note' => 'alasan', 'photo' => 'foto', 'caption' => 'keterangan', 'avatar' => 'foto profil', 'cover' => 'sampul',
        'socials.*' => 'link sosial', 'company' => 'perusahaan', 'budget' => 'bayaran', 'excerpt' => 'ringkasan', 'image' => 'gambar',
        'starts_on' => 'tanggal', 'location' => 'lokasi', 'link' => 'link', 'value' => 'isi hadiah', 'cost' => 'harga', 'kind' => 'jenis',
    ],
];
