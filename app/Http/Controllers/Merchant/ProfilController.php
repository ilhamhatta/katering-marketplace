<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        // Ambil 5 menu terbaru milik pengguna yang sedang login
        $latestMenus = Menu::where('user_id', Auth::user()->id)  // Mengambil menu milik pengguna
            ->latest()  // Mengurutkan berdasarkan tanggal terbaru
            ->take(4)   // Mengambil 5 menu terbaru
            ->get();

        return view('merchant.profile-overview', compact('latestMenus'));
    }



    public function edit()
    {
        $userProfile = Auth::user()->profile;

        return view('merchant.profile-edit', compact('userProfile'));
    }

    public function update(Request $request)
    {
        // Ambil profil pengguna
        $userProfile = Auth::user()->profile;

        // Validasi input
        $request->validate([
            'nama_katering' => 'required|string|max:255',
            'deskripsi_katering' => 'required|string|max:1000',
            'alamat_katering' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:15',
            'profile' => 'nullable|image|mimes:jpg,png,jpeg|max:2048', // Max 2MB
        ], [
            'nama_katering.required' => 'Nama katering harus diisi',
            'deskripsi_katering.required' => 'Deskripsi katering harus diisi',
            'alamat_katering.required' => 'Alamat katering harus diisi',
            'nomor_telepon.required' => 'Nomor telepon harus diisi',
            'profile.image' => 'Foto harus berupa gambar',
            'profile.mimes' => 'Foto harus berformat jpg, jpeg, atau png',
            'profile.max' => 'Ukuran foto maksimal 2MB',
        ]);

        // Update data profil
        $userProfile->catering_name = $request->nama_katering;
        $userProfile->catering_description = $request->deskripsi_katering;
        $userProfile->catering_address = $request->alamat_katering;
        $userProfile->phone_number = $request->nomor_telepon;

        // Proses upload foto jika ada
        if ($request->hasFile('profile')) {
            // Hapus foto lama jika ada dan bukan gambar default
            if ($userProfile->photo_url && $userProfile->photo_url !== 'default/default-profile-image.jpg' && Storage::disk('public')->exists($userProfile->photo_url)) {
                Storage::disk('public')->delete($userProfile->photo_url);
            }

            // Simpan foto baru
            $fotoPath = $request->file('profile')->store('profile_pictures', 'public');
            $userProfile->photo_url = $fotoPath;
        }

        // Simpan perubahan
        $userProfile->save();

        // Redirect kembali dengan pesan sukses
        return redirect()->route('merchant.profile.index')->with('success', 'Profil berhasil diperbarui!');
    }
}
