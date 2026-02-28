<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class LoginController extends Controller
{

    public function showLoginPage()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi.',
            'password.required' => 'Password harus diisi.',
        ]);

        // Data login
        $credentials = $request->only('email', 'password');

        // Attempt login
        $remember = $request->has('rememberMe');

        if (Auth::attempt($credentials, $remember)) {

            $user = Auth::user();

            // Cek apakah email sudah terverifikasi
            if (!$user->hasVerifiedEmail()) {

                // Auth::logout();

                $user->sendEmailVerificationNotification();

                return redirect()->route('verification.notice')->with('message', 'Email anda belum terverifikasi, silahkan verifikasi terlebih dahulu dengan membuka tautan verifikasi yang telah kami kirim ke alamat email anda.');
            }

            $request->session()->regenerate();

            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'merchant':
                    return redirect()->route('merchant.dashboard');
                case 'customer':
                    return redirect()->route('customer.dashboard');
                default:
                    Auth::logout();
                    return redirect()->route('login')->withErrors([
                        'message' => 'Role pengguna tidak ditemukan.',
                    ]);
            }
        }
        // Login gagal
        return back()->withErrors([
            'message' => 'Email atau Password salah.',
        ])->withInput($request->only('email'));
    }

    /**
     * Logout pengguna
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
