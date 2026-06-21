<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminVerified
{
    public function handle(Request $request, Closure $next)
    {
        // Pastikan user sudah login dan perannya adalah admin
        if (Auth::check() && Auth::user()->role === 'admin') {
            
            // Cek apakah session OTP admin belum bernilai true
            if (session('admin_otp_verified') !== true) {
                
                // Cegah looping jika user sudah berada di rute OTP Admin
                if (!$request->routeIs('admin.otp*')) {
                    return redirect()->route('admin.otp.form')
                                     ->withErrors(['email' => 'Keamanan: Anda harus memverifikasi OTP terlebih dahulu.']);
                }
            }
        }

        return $next($request);
    }
}