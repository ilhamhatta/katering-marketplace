<?php
// app/Http/View/Composers/ProfileComposer.php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ProfileComposer
{
    public function compose(View $view)
    {
        $photoUrl = null;

        // Cek dulu apakah pengguna sudah login
        if (Auth::check()) {
            // Ambil URL foto dari user yang login.
            // Sesuaikan baris ini dengan struktur tabel Anda.
            // Pilihan 1: Jika ada relasi ke tabel profile
            $photoUrl = Auth::user()->profile->photo_url ?? null;

            // Pilihan 2: Jika kolom photo_url ada langsung di tabel users
            // $photoUrl = Auth::user()->photo_url;
        }

        // Jika pengguna tidak punya foto, gunakan gambar default
        if (is_null($photoUrl)) {
            // Pastikan Anda memiliki gambar ini di folder public/images/
            $photoUrl = asset('images/default-profile.png');
        }

        // Kirim variabel $photoUrl ke view
        $view->with('photoUrl', $photoUrl);
    }
}
