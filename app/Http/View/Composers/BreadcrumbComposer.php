<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;

class BreadcrumbComposer
{
    public function compose(View $view)
    {
        // Ambil nama rute saat ini
        $currentRoute = request()->route()->getName();

        // Definisikan breadcrumb berdasarkan nama rute
        $breadcrumbs = [
            // Admin breadcrumb
            'admin.dashboard' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Dashboard', 'url' => null],
            ],
            'admin.manajemen.merchant' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Manajemen Merchant', 'url' => null],
            ],
            'admin.manajemen.customer' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Manajemen Customer', 'url' => null],
            ],
            'admin.manajemen.menu' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Manajemen Menu', 'url' => null],
            ],
            'admin.manajemen.pesanan' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Manajemen Pesanan', 'url' => null],
            ],
            'admin.kategoriTag.index' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Kategori dan Tag', 'url' => null],
            ],
            'admin.category.create' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Kategori dan Tag', 'url' => route('admin.kategoriTag.index')],
                ['name' => 'Tambah Kategori', 'url' => null],
            ],
            'admin.category.edit' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Kategori dan Tag', 'url' => route('admin.kategoriTag.index')],
                ['name' => 'Edit Kategori', 'url' => null],
            ],
            'admin.tag.create' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Kategori dan Tag', 'url' => route('admin.kategoriTag.index')],
                ['name' => 'Tambah Tag', 'url' => null],
            ],
            'admin.tag.edit' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Kategori dan Tag', 'url' => route('admin.kategoriTag.index')],
                ['name' => 'Edit Tag', 'url' => null],
            ],

            // end Admin breadcrumb

            // Customer breadcrumb
            'customer.dashboard' => [
                ['name' => 'Customer Pages', 'url' => '#'],
                ['name' => 'Dashboard', 'url' => null],
            ],
            // end Customer breadcrumb

            // Merchant breadcrumb
            'merchant.dashboard' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Dashboard', 'url' => null],
            ],
            'merchant.profile.index' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Profil', 'url' => null],
            ],
            'merchant.profile.edit' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Profil', 'url' => route('merchant.profile.index')],
                ['name' => 'Edit Profil', 'url' => null],
            ],
            'merchant.password' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Ubah Password', 'url' => null],
            ],
            'merchant.menu.index' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Manajemen Menu', 'url' => null],
            ],
            'merchant.menu.create' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Manajemen Menu', 'url' => route('merchant.menu.create')],
                ['name' => 'Tambah Menu', 'url' => null],
            ],
            'merchant.menu.show' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Manajemen Menu', 'url' => route('merchant.menu.index')],
                ['name' => 'Detail Menu', 'url' => isset($menu) ? route('merchant.menu.show', ['id' => $menu->id]) : null],
            ],
            'merchant.menu.edit' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Manajemen Menu', 'url' => route('merchant.menu.index')],
                ['name' => 'Edit Menu', 'url' => null],
            ],
            'merchant.pesanan' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Pesanan dan Invoice', 'url' => null],
            ],
            'merchant.laporan' => [
                ['name' => 'Pages', 'url' => '#'],
                ['name' => 'Laporan Transaksi', 'url' => null],
            ],



            // end Merchant breadcrumb
        ];

        // Default breadcrumb
        $breadcrumbData = $breadcrumbs[$currentRoute] ?? [['name' => 'Home', 'url' => route('home')]];

        // Kirim data ke view
        $view->with('breadcrumbs', $breadcrumbData);
    }
}
