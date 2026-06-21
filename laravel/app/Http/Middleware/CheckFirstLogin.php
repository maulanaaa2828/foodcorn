<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckFirstLogin
{
    public function handle(Request $request, Closure $next)
    {
        // CEK ROLE DI SINI: Hanya cegat jika rolenya mahasiswa ATAU dosen
        if (Auth::check() && Auth::user()->is_first_login && in_array(Auth::user()->role, ['mahasiswa', 'dosen'])) {
            
            // Mencegah looping jika user sedang berada di rute setup itu sendiri
            if (!$request->routeIs('password.first_login*')) {
                
                // Antisipasi request AJAX/Fetch
                if ($request->wantsJson()) {
                    return response()->json([
                        'status' => 'force_setup',
                        'message' => 'Anda harus memperbarui email & password terlebih dahulu.',
                        'redirect' => route('password.first_login.form')
                    ], 403);
                }
                
                return redirect()->route('password.first_login.form');
            }
        }

        return $next($request);
    }
}