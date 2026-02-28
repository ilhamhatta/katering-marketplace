<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryTagController extends Controller
{
    // Category
    public function indexCategory()
    {
        $categories = Category::all();

        $tags = Tag::all();

        return view('admin.manajemen-kategori-tag', compact('categories', 'tags'));
    }

    public function createCategory()
    {
        return view('admin.manajemen-kategori-tambah');
    }

    public function storeCategory(Request $request)
    {

        // dd($request->all());

        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'image_url' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ], [
            'name.required' => 'Nama kategori tidak boleh kosong',
            'name.string' => 'Nama kategori harus berupa teks',
            'name.max' => 'Nama kategori maksimal 100 karakter',
            'name.unique' => 'Nama kategori sudah ada',
            'image_url.required' => 'Gambar kategori wajib diunggah',
            'image_url.image' => 'File harus berupa gambar',
            'image_url.mimes' => 'Format gambar harus JPG, PNG, atau JPEG',
            'image_url.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        // Format nama kategori
        $name = ucwords(strtolower($request->name));

        // Buat slug unik
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Simpan gambar ke storage
        if ($request->hasFile('image_url')) {
            $imagePath = $request->file('image_url')->store('categories', 'public');
        }

        // Simpan ke database
        Category::create([
            'name' => $name,
            'image_url' => $imagePath,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.kategoriTag.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function editCategory(Category $category)
    {
        return view('admin.manajemen-kategori-edit', compact('category'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'image_url' => 'nullable|image|mimes:jpg,png,jpeg|max:2048', // Gambar wajib diunggah
        ], [
            'name.required' => 'Nama kategori tidak boleh kosong',
            'name.string' => 'Nama kategori harus berupa teks',
            'name.max' => 'Nama kategori maksimal 100 karakter',
            'name.unique' => 'Nama kategori sudah ada',
            'image_url.image' => 'File harus berupa gambar',
            'image_url.mimes' => 'Format gambar harus JPG, PNG, atau JPEG',
            'image_url.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        // Format nama kategori
        $name = ucwords(strtolower($request->name));

        // Buat slug unik jika nama berubah
        if ($category->name !== $name) {
            $slug = Str::slug($name);
            $originalSlug = $slug;
            $counter = 1;
            while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        } else {
            $slug = $category->slug;
        }

        // Jika ada gambar baru, hapus yang lama dan simpan yang baru
        if ($request->hasFile('image_url')) {
            if ($category->image_url && Storage::disk('public')->exists($category->image_url)) {
                Storage::disk('public')->delete($category->image_url);
            }
            $imagePath = $request->file('image_url')->store('categories', 'public');
        } else {
            $imagePath = $category->image_url; // Gunakan gambar lama jika tidak ada perubahan
        }

        // Update data kategori
        $category->update([
            'name' => $name,
            'slug' => $slug,
            'image_url' => $imagePath, // Simpan path gambar baru
        ]);

        return redirect()->route('admin.kategoriTag.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->image_url && Storage::disk('public')->exists($category->image_url)) {
            Storage::disk('public')->delete($category->image_url);
        }

        $category->delete();

        return redirect()->route('admin.kategoriTag.index')->with('success', 'Kategori berhasil dihapus!');
    }

    // Tag
    public function createTag()
    {
        return view('admin.manajemen-tag-tambah');
    }

    public function storeTag(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:tags,name',
        ], [
            'name.required' => 'Nama tag tidak boleh kosong',
            'name.string' => 'Nama tag harus berupa teks',
            'name.max' => 'Nama tag maksimal 100 karakter',
            'name.unique' => 'Nama tag sudah ada',
        ]);

        $name = ucwords(strtolower($request->name));

        $slug = Str::slug($name);

        $count = Tag::where('slug', $slug)->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        Tag::create([
            'name' => $name,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.kategoriTag.index')->with('success', 'Tag berhasil ditambahkan!');
    }

    public function editTag(Tag $tag)
    {
        return view('admin.manajemen-tag-edit', compact('tag'));
    }

    public function updateTag(Request $request, Tag $tag)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:tags,name,' . $tag->id,
        ], [
            'name.required' => 'Nama tag tidak boleh kosong',
            'name.string' => 'Nama tag harus berupa teks',
            'name.max' => 'Nama tag maksimal 100 karakter',
            'name.unique' => 'Nama tag sudah ada',
        ]);

        $name = ucwords(strtolower($request->name));

        $slug = Str::slug($name);

        $count = Tag::where('slug', $slug)->where('id', '!=', $tag->id)->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $tag->update([
            'name' => $name,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.kategoriTag.index')->with('success', 'Tag berhasil diperbarui!');
    }

    public function destroyTag(Tag $tag)
    {
        $tag->delete();

        return redirect()->route('admin.kategoriTag.index')->with('success', 'Tag berhasil dihapus!');
    }
}
