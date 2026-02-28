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
            // Menyusun nama file gambar yang sesuai dengan kategori
            $imageName = Str::slug($category) . '.png'; // Asumsi gambar dengan ekstensi .png
            $sourcePath = $basePath . '\\' . $imageName; // Lokasi gambar di folder Downloads

            // Mengecek apakah gambar ada di folder eksternal
            if (File::exists($sourcePath)) {
                // Membaca konten file untuk menghasilkan hash
                $fileContents = File::get($sourcePath);

                // Membuat nama file baru dengan hash dari konten gambar
                $hashedName = hash('sha256', $fileContents) . '.png'; // Menggunakan hash sha256 untuk nama unik

                // Menyalin gambar dengan nama baru ke folder storage/app/public/categories
                $destinationPath = $publicPath . '\\' . $hashedName;
                File::copy($sourcePath, $destinationPath);

                // Menyisipkan kategori ke dalam database
                Category::create([
                    'name' => $category,
                    'slug' => Str::slug($category),
                    'image_url' => 'categories/' . $hashedName, // Path relatif untuk URL gambar
                ]);

                Log::info('Kategori Berhasil Ditambahkan: ', ['name' => $category, 'image_url' => '/storage/categories/' . $hashedName]);
            } else {
                Log::warning('Gambar Tidak Ditemukan: ', ['category' => $category, 'image' => $sourcePath]);
            }
        }
    }
}
