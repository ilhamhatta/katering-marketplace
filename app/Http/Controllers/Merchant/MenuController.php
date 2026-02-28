<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class MenuController extends Controller
{
    public function index()
    {
        // Mengambil data menu yang dimiliki oleh merchant yang sedang login
        $menus = Menu::where('user_id', Auth::id())->get();

        return view('merchant.manajemen-menu', compact('menus'));
    }

    // function menampilkan view tambah-menu
    public function create()
    {
        $categories = Category::all();

        return view('merchant.tambah-menu', compact('categories'));  // Tampilkan formulir tambah menu
    }

    // function tambah menu
    public function store(Request $request)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string|max:1000',
            'image_url' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'name.required' => 'Nama menu harus diisi',
            'category_id.required' => 'Kategori menu harus dipilih',
            'price.required' => 'Harga menu harus di isi',
            'description.required' => 'Deskripsi menu harus diisi',
            'image_url.required' => 'Menu harus memiliki foto',
        ]);

        // Generate slug yang unik
        $slug = $this->generateUniqueSlug($validated['name']);

        // Menyimpan gambar dengan optimasi
        if ($request->hasFile('image_url')) {
            $imagePath = $request->file('image_url')->store('menus', 'public');
        } else {
            $imagePath = 'menus/default-image.jpg';
        }

        // Sanitasi deskripsi untuk mencegah XSS
        $description = e(strip_tags($request->description)); // Menyaring HTML tags yang tidak diinginkan

        // Menyimpan menu ke database
        Menu::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image_url' => $imagePath,
            'slug' => $slug,
        ]);

        return redirect()->route('merchant.menu.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    // function menampilkan nelihat single menu
    public function show($slug)
    {
        $latestMenus = Menu::where('user_id', Auth::id())
            ->inRandomOrder()
            ->take(4)
            ->get();

        // Mengambil data menu berdasarkan id
        $menu = Menu::where('user_id', Auth::id())
            ->where('slug', $slug)
            ->firstOrFail();

        return view('merchant.detail-menu', compact('menu', 'latestMenus'));
    }

    // function menampilkan view edit menu
    public function edit($slug)
    {
        // Mengambil data menu berdasarkan id
        $menu = Menu::where('user_id', Auth::id())
            ->where('slug', $slug)
            ->firstOrFail();

        $categories = Category::all();

        return view('merchant.edit-menu', compact('menu', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::where('user_id', Auth::id())->findOrFail($id);

        // Validasi input dari form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string|max:1000',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'name.required' => 'Nama menu harus diisi',
            'category_id.required' => 'Kategori menu harus dipilih',
            'price.required' => 'Harga menu harus diisi',
            'description.required' => 'Deskripsi menu harus diisi',
            'image_url.image' => 'Gambar harus berformat JPEG, PNG, atau JPG',
        ]);

        // Generate slug jika nama berubah
        if ($menu->name !== $validated['name']) {
            $slug = $this->generateUniqueSlug($validated['name']);
        } else {
            $slug = $menu->slug; // Tetap gunakan slug lama jika nama tidak berubah
        }

        // Update gambar jika ada file baru diunggah
        if ($request->hasFile('image_url')) {
            // Hapus gambar lama jika bukan default
            if ($menu->image_url && $menu->image_url !== 'default/default-image.jpg' && Storage::disk('public')->exists($menu->image_url)) {
                Storage::disk('public')->delete($menu->image_url);
            }

            // Simpan gambar baru
            $imagePath = $request->file('image_url')->store('menus', 'public');
        } else {
            $imagePath = $menu->image_url; // Tetap gunakan gambar lama jika tidak ada file baru
        }

        // Sanitasi deskripsi untuk mencegah XSS
        $description = e(strip_tags($request->description)); // Membersihkan HTML tags yang tidak diinginkan

        // Update data menu
        $menu->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'description' => $description,
            'image_url' => $imagePath,
            'slug' => $slug,
        ]);

        return redirect()->route('merchant.menu.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $menu = Menu::where('user_id', Auth::id())->findOrFail($id);

        // Hapus gambar jika ada
        if ($menu->image_url && Storage::disk('public')->exists($menu->image_url)) {
            Storage::disk('public')->delete($menu->image_url);
        }

        // Hapus menu
        $menu->delete();

        return redirect()->route('merchant.menu.index')->with('success', 'Menu berhasil dihapus!');
    }

    private function generateUniqueSlug($name)
    {
        // Buat slug dasar dari nama menu
        $slugBase = Str::slug($name, '-');

        // Pisahkan kata-kata dalam slug dasar
        $words = explode('-', $slugBase);

        // Hash masing-masing kata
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
