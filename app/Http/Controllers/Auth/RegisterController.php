<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman register
     */
    public function showRegisterPage()
    {
        return view('auth.signup');
    }

    /**
     * Menangani proses registrasi pengguna baru
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => [
                'required',
                'min:8',
                'max:50',
            ],
            'email' => 'required|email|max:255|unique:users',
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
            'role' => 'required|in:merchant,customer',
            'terms' => 'accepted',
        ], [
            'name.required' => 'Nama harus diisi.',
            'name.min' => 'Nama minimal teridiri dari 8 karakter.',
            'name.max' => 'Nama maximal teridiri dari 50 karakter.',
            'email.required' => 'Email harus diisi.',
            'email.unique' => 'Email sudah terdaftar. Gunakan email lain.',
            'password.required' => 'Password harus diisi.',
            'password.confirmed' => 'Password dan Konfirmasi password tidak cocok.',
            'password.min' => 'Password harus terdiri dari minimal 8 karakter.',
            'password.letters' => 'Password harus mengandung huruf.',
            'password.mixedCase' => 'Password harus mengandung huruf besar dan kecil.',
            'password.numbers' => 'Password harus mengandung angka.',
            'password.symbols' => 'Password harus mengandung karakter simbol.',
            'role.required' => 'Pilih opsi ini untuk pendaftaran anda.',
            'terms' => 'Anda harus menyetujui syarat dan ketentuan.',
        ]);

        // Membuat pengguna baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        Profile::create([
            'user_id' => $user->id,
            'catering_name' => '',
            'catering_description' => '',
            'catering_address' => '',
            'phone_number' => '',
            'photo_url' => ''
        ]);

        // Memicu event registered (email verifikasi otomatis)
        event(new Registered($user));

        // Login otomatis setelah registrasi
        Auth::login($user);

        // Redirect ke halaman notifikasi verifikasi
        return redirect()->route('verification.notice')->with('status', 'Pendaftaran berhasil! Silahkan cek email Anda untuk melakukan verifikasi.');
    }
}
