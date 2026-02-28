<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lokasi folder eksternal yang berisi gambar kategori
        $basePath = 'C:\\Users\\milha\\Downloads\\img-kategori'; // Path ke folder Downloads Anda
        $publicPath = storage_path('app/public/categories'); // Folder tujuan di dalam storage

        // Pastikan folder storage/app/public/categories ada
        if (!File::exists($publicPath)) {
            File::makeDirectory($publicPath, 0775, true);
        }

        // Daftar kategori yang akan disisipkan
        $categories = [
            'Makanan Utama',
            'Makanan Berkuah',
            'Makanan Ringan',
            'Minuman',
            'Cemilan',
            'Makanan Penutup',
            'Makanan Sehat'
        ];

        // Menyisipkan kategori ke dalam tabel categories
        foreach ($categories as $category) {

            $imageName = Str::slug($category) . '.png';
            $sourcePath = $basePath . '\\' . $imageName;

            $imageUrl = null;

            if (File::exists($sourcePath)) {
                $fileContents = File::get($sourcePath);
                $hashedName = hash('sha256', $fileContents) . '.png';
                $destinationPath = $publicPath . '\\' . $hashedName;
                File::copy($sourcePath, $destinationPath);
                $imageUrl = 'categories/' . $hashedName;
            }

            // 🔥 CATEGORY SELALU DIBUAT
            Category::create([
                'name' => $category,
                'slug' => Str::slug($category),
                'image_url' => $imageUrl,
            ]);
        }
    }
}
