<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class VerificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user->hasVerifiedEmail()) {
            return view('auth.verify-email', ['status' => 'Email anda belum terverifikasi']);
            // return view('auth.verify-email', ['status' => ''])->with('status', 'email anda belum terverifikasi');
        }
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'merchant':
                return redirect()->route('merchant.dashboard');
            case 'customer':
                return redirect()->route('customer.dashboard');
            default:
        }
    }

    public function resend(Request $request)
    {
        $user = User::find($request->user()->id);

        if ($user && !$user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();
            return back()->with('message', 'Link verifikasi baru telah dikirim ke email anda');
        }
        return back()->with('message', 'Email anda sudah terverifikasi');
    }

    public function handleVerification(EmailVerificationRequest $request)
    {
        $request->fulfill();

        $user = Auth::user();

        if ($user->role === 'merchant') {
            return redirect()->route('merchant.profile.edit')->with('status', 'Silahkan lengkapi profil anda terlebih dahulu.');
        } elseif ($user->role === 'customer') {
            return redirect()->route('customer.dashboard');
        }

        return redirect('/'); // Default redirect jika role tidak ditemukan
    }
}
