<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar tag berdasarkan kategori yang ada
        $tags = [
            'Makanan Utama' => ['Nasi', 'Ayam', 'Ikan', 'Daging', 'Sayur'],
            'Makanan Berkuah' => ['Soto', 'Sup', 'Rawon', 'Bakso', 'Mie Kuah'],
            'Makanan Ringan' => ['Keripik', 'Roti', 'Gorengan', 'Kacang', 'Biskuit'],
            'Minuman' => ['Kopi', 'Teh', 'Jus', 'Soda', 'Susu'],
            'Cemilan' => ['Cookies', 'Coklat', 'Wafer', 'Permen', 'Popcorn'],
            'Makanan Penutup' => ['Es Krim', 'Pudding', 'Cake', 'Brownies', 'Pie'],
            'Makanan Sehat' => ['Salad', 'Granola', 'Yogurt', 'Smoothie', 'Buah Segar'],
        ];

        // Masukkan semua tag ke dalam tabel `tags`
        foreach ($tags as $category => $tagList) {
            foreach ($tagList as $tagName) {
                Tag::create([
                    'name' => $tagName,
                    'slug' => Str::slug($tagName),
                ]);
            }
        }
    }
}
