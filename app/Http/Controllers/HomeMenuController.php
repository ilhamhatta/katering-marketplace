<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeMenuController extends Controller
{
    public function home()
    {
        $menus = Menu::all();
        $categories = Category::all();

        return view('home', compact('menus', 'categories'));
    }


    public function index()
    {
        $menus = Menu::with('category')->get();  // Mengambil data menu beserta kategori

        // Mengelompokkan menu berdasarkan kategori
        $groupedMenus = $menus->groupBy('category_id');

        return view('menu', compact('groupedMenus'));
    }

    public function show($slug)
    {
        $menu = Menu::where('slug', $slug)->firstorFail();

        $relatedMenus = Menu::where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->get();

        return view('detail-menu-home', compact('menu', 'relatedMenus'));
    }

    public function showCategoryAll($categorySlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        $menus = $category->menus()->simplePaginate(16); // 8 item per halaman
        return view('menu-kategori-show', compact('category', 'menus'));
    }


    public function search(Request $request)
    {
        $query = $request->get('q', ''); // Ambil query pencarian jika ada
        $menus = Menu::query();

        if (!empty($query)) {
            $menus = $menus->where('name', 'like', '%' . $query . '%')
                ->orWhere('description', 'like', '%' . $query . '%');
        }

        $menus = $menus->with('category')
            ->paginate(12); // Atur jumlah item per halaman

        // Mapping untuk menambahkan properti tambahan seperti `route`
        $menus->getCollection()->transform(function ($menu) {
            $menu->route = route('menu.show', $menu->slug); // Tambahkan URL detail menu
            return $menu;
        });

        if ($request->ajax()) {
            // Jika ini permintaan AJAX, kembalikan data JSON saja
            return response()->json([
                'data' => $menus->items(), // Data menu
                'current_page' => $menus->currentPage(), // Halaman saat ini
                'next_page_url' => $menus->nextPageUrl(), // URL ke halaman berikutnya
                'has_more_pages' => $menus->hasMorePages() // Apakah ada halaman selanjutnya
            ]);
        }

        // Jika permintaan biasa, tampilkan halaman Blade
        return view('cari-makanan', compact('menus', 'query'));
    }
}
