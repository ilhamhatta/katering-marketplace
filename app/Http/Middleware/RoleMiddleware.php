<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role  // Menambahkan parameter untuk role
     * @return \Symfony\Component\HttpFoundation\Response
     */
    // public function handle(Request $request, Closure $next, $role): Response
    // {
    //     // Cek jika pengguna belum login
    //     if (!Auth::check()) {
    //         return redirect()->route('login');  // Jika belum login, arahkan ke login
    //     }

    //     $userRole = Auth::user()->role;

    //     // Cek jika role pengguna tidak sesuai
    //     switch ($role) {
    //         case 'admin':
    //             if ($userRole == 'admin') {
    //                 return $next($request);
    //             }
    //             break;
    //         case 'customer':
    //             if ($role == 'customer') {
    //                 return $next($request);
    //             }
    //             break;
    //         case 'merchant':
    //             if ($role == 'merchant') {
    //                 return $next($request);
    //             }
    //             break;
    //     }

    //     switch ($userRole) {
    //         case 'admin':
    //             return redirect()->route('admin.dashboard');
    //         case 'customer':
    //             return redirect()->route('customer.dashboard');
    //         case 'merchant':
    //             return redirect()->route('merchant.dashboard');
    //     }
    //     return redirect()->route('home');
    // }

    public function handle(Request $request, Closure $next, $role): Response
    {
        // Cek jika pengguna belum login
        if (!Auth::check()) {
            return redirect()->route('login');  // Jika belum login, arahkan ke login
        }

        $userRole = Auth::user()->role;

        // Cek jika role pengguna tidak sesuai
        if ($userRole !== $role) {
            // Jika role pengguna tidak sesuai, arahkan ke dashboard yang sesuai
            switch ($userRole) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'customer':
                    return redirect()->route('customer.dashboard');
                case 'merchant':
                    return redirect()->route('merchant.dashboard');
                default:
                    return redirect()->route('home');  // Role yang tidak dikenali, arahkan ke home
            }
        }

        // Lanjutkan request jika role sesuai
        return $next($request);
    }
}
