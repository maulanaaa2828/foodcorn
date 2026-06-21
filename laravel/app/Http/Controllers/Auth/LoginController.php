<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        // Jika sudah login, arahkan ke dashboard masing-masing sesuai role
        if (Auth::check()) {
            $user = Auth::user();
            
            if ($user->role === 'driver') {
                return redirect('/driver/dashboard');
            }
            if ($user->role === 'admin') {
                // Jika admin mencoba ke /login tapi belum OTP, lempar ke form OTP
                if (session('admin_otp_verified') !== true) {
                    return redirect()->route('admin.otp.form');
                }
                return redirect('/admin/dashboard');
            }
            
            // Default untuk mahasiswa / dosen
            return redirect('/dashboard');
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi inputan dari client
        $credentials = $request->validate([
            'nim' => 'required|string',
            'password' => 'required|string',
        ]);

        // Proses pencocokan ke database (mencocokkan NIM & password)
        if (Auth::attempt(['nim' => $credentials['nim'], 'password' => $credentials['password']])) {
            
            // Regenerasi session untuk mencegah serangan Session Fixation
            $request->session()->regenerate();
            
            $user = Auth::user();

            // =========================================================
            // PEMISAHAN LOGIKA REDIRECT BERDASARKAN ROLE
            // =========================================================

            // 1. JALUR DRIVER (Langsung masuk ke halamannya)
            if ($user->role === 'driver') {
                return redirect()->intended('/driver/dashboard');
            }

            // 2. JALUR ADMIN (Arahkan ke form OTP 2FA)
            if ($user->role === 'admin') {
                // Pasang penanda bahwa admin belum memvalidasi OTP-nya
                session(['admin_otp_verified' => false]);
                return redirect()->route('admin.otp.form');
            }

            // 3. JALUR MAHASISWA & DOSEN
            if (in_array($user->role, ['mahasiswa', 'dosen'])) {
                // Jika mereka first login, Middleware 'CheckFirstLogin' Anda 
                // akan otomatis mencegatnya saat mereka menuju '/dashboard'
                return redirect()->intended('/dashboard');
            }

            // Fallback default jika role tidak dikenali
            return redirect('/');
        }

        // Jika salah, kembali ke halaman login dengan membawa pesan eror
        return back()->withErrors([
            'nim' => 'NIM / NIDN atau Password salah. Silakan periksa kembali.',
        ])->withInput($request->only('nim'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        // Bersihkan semua session, termasuk session OTP Admin dan Setup First Login
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}