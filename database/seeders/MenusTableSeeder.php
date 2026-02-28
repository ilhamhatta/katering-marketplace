<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenusTableSeeder extends Seeder
{

    public function run(): void
    {
        // Path folder dataset gambar
        $basePath = 'C:\Users\milha\Downloads\img-seeder'; // Sesuaikan path dataset Anda

        // User IDs yang ditentukan
        $userIds = [2, 3, 4];

        // Ambil semua tag yang ada
        $tags = Tag::all();

        // Iterasi setiap subfolder (1 sampai 7)
        foreach (range(1, 7) as $categoryId) {
            $categoryFolderPath = $basePath . '/' . $categoryId;

            // Ambil semua file gambar di dalam subfolder
            $files = File::allFiles($categoryFolderPath);

            foreach ($files as $file) {
                $fileName = pathinfo($file->getFilename(), PATHINFO_FILENAME);
                $menuName = ucwords(str_replace('-', ' ', $fileName));
                $description = "Nikmati $menuName yang lezat dengan berbagai bahan pilihan.";
                $price = mt_rand(10000, 50000);
                $formattedPrice = number_format($price, 2, '.', '');
                $slug = $this->generateUniqueSlug($menuName);

                // Simpan file gambar ke storage/menus dengan nama unik
                $newFileName = Str::random(40) . '.' . $file->getExtension();
                $storedFilePath = Storage::disk('public')->putFileAs('menus', $file, $newFileName);

                $isAvailable = (bool)random_int(0, 1);

                // Simpan menu
                $menu = Menu::create([
                    'user_id' => $userIds[array_rand($userIds)],
                    'name' => $menuName,
                    'description' => $description,
                    'price' => $formattedPrice,
                    'category_id' => $categoryId,
                    'image_url' => $storedFilePath,
                    'slug' => $slug,
                    'is_available' => $isAvailable,
                ]);

                // Relasikan menu dengan tag secara acak (pilih 2 tag sebagai contoh)
                $menu->tags()->attach($tags->random(4)->pluck('id')->toArray());
            }
        }
    }
    /**
     * Run the database seeds.
     */
    // public function run(): void
    // {
    //     // Path folder dataset gambar
    //     $basePath = 'C:\Users\milha\Downloads\img-seeder'; // Sesuaikan path dataset Anda

    //     // User IDs yang ditentukan
    //     $userIds = [2, 3, 4];

    //     // Iterasi setiap subfolder (1 sampai 7)
    //     foreach (range(1, 7) as $categoryId) {
    //         $categoryFolderPath = $basePath . '/' . $categoryId;

    //         // Ambil semua file gambar di dalam subfolder
    //         $files = File::allFiles($categoryFolderPath);

    //         foreach ($files as $file) {
    //             // Ambil nama file (tanpa ekstensi)
    //             $fileName = pathinfo($file->getFilename(), PATHINFO_FILENAME);

    //             // Buat nama menu dari nama file
    //             $menuName = ucwords(str_replace('-', ' ', $fileName));

    //             // Buat deskripsi acak sesuai nama makanan
    //             $description = "Nikmati $menuName yang lezat dengan berbagai bahan pilihan.";

    //             // Tentukan harga acak bulat dalam format Rupiah
    //             $price = mt_rand(10000, 50000); // Harga dalam kelipatan 1000
    //             $formattedPrice = number_format($price, 2, '.', ''); // Format menjadi 12000.00

    //             // Generate slug menggunakan fungsi generateUniqueSlug
    //             $slug = $this->generateUniqueSlug($menuName);

    //             // Simpan file gambar ke storage/menus dengan nama unik
    //             $newFileName = Str::random(40) . '.' . $file->getExtension(); // Generate nama file unik
    //             $storedFilePath = Storage::disk('public')->putFileAs('menus', $file, $newFileName);

    //             // Menentukan ketersediaan menu secara acak
    //             $isAvailable = (bool)random_int(0, 1);

    //             // Menyimpan data ke tabel menus
    //             Menu::create([
    //                 'user_id' => $userIds[array_rand($userIds)], // Ambil user_id secara acak
    //                 'name' => $menuName,
    //                 'description' => $description,
    //                 'price' => $formattedPrice, // Harga dengan format Rupiah
    //                 'category_id' => $categoryId,
    //                 'image_url' => $storedFilePath, // Path yang disimpan sekarang menjadi hasil putFileAs
    //                 'slug' => $slug,
    //                 'is_available' => $isAvailable,
    //             ]);
    //         }
    //     }
    // }



    /**
     * Generate a unique slug from the menu name
     */
    private function generateUniqueSlug($name)
    {
        // Buat slug dasar dari nama menu
        $slugBase = Str::slug($name, '-');

        // Pisahkan kata-kata dalam slug dasar
        $words = explode('-', $slugBase);

        // Hash tiap kata
        $hashes = collect($words)
            ->map(fn($word) => substr(md5($word), 0, 7)); // Ambil 7 karakter dari hash

        // Gabungkan kata dan hash dalam format "kata1-kata2-hash1-hash2-...-kataN-hashN"
        $slug = collect($words)
            ->merge($hashes) // Gabungkan kata dan hash
            ->join('-'); // Gabungkan semua elemen dengan '-'

        // Pastikan slug ini unik di database
        while (Menu::where('slug', $slug)->exists()) {
            $hashes = $hashes->map(fn($hash) => substr(md5($hash . Str::uuid()), 0, 7));
            $slug = collect($words)
                ->merge($hashes)
                ->join('-');
        }

        return $slug;
    }
}
