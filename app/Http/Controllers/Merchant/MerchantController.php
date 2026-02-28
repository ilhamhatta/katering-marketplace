<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class MerchantController extends Controller
{
    public function indexMerchantDashboard()
    {
        return view('merchant.dashboard');
    }

    public function indexMerchantUpdatePassword()
    {
        return view('merchant.update-password');
    }

    public function merchantUpdatePassword(Request $request)
    {
        // Validasi input
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ], [
            'current_password.required' => 'Password lama harus diisi.',
            'new_password.required' => 'Password baru harus diisi.',
            'new_password.confirmed' => 'Password baru dan Konfirmasi password baru tidak cocok.',
            'new_password.min' => 'Password baru harus terdiri dari minimal 8 karakter.',
            'new_password.letters' => 'Password baru harus mengandung huruf.',
            'new_password.mixedCase' => 'Password baru harus mengandung huruf besar dan kecil.',
            'new_password.numbers' => 'Password baru harus mengandung angka.',
            'new_password.symbols' => 'Password baru harus mengandung simbol.',
        ]);

        $user = Auth::user();

        // Cek apakah password lama yang dimasukkan cocok dengan password yang ada
        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Password lama tidak sesuai.'],
            ]);
        }

        if (Hash::check($request->new_password, $user->password)) {
            throw ValidationException::withMessages([
                'new_password' => ['Password baru tidak boleh sama dengan password lama.'],
            ]);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password), // Hash password baru
        ]);

        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Password berhasil diperbarui! Silahkan login kembali.');
    }
}
