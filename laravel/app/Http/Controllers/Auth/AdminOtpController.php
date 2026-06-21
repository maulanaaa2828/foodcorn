<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Exception;

class AdminOtpController extends Controller
{
    /**
     * TAHAP 1: Tampilkan form untuk memasukkan email Admin
     */
    public function showEmailForm()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        return view('Auth.admin-otp-email'); 
    }

    /**
     * TAHAP 1 (POST): Proses verifikasi email input & kirim OTP
     */
    public function sendAdminCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email' 
        ], [
            'email.required' => 'Email wajib diisi!',
            'email.email'    => 'Format email tidak valid!'
        ]);

        // =========================================================================
        // PROTEKSI KEAMANAN: Kunci email harus tepat afoodcourtapp@gmail.com
        // =========================================================================
        if ($request->email !== 'afoodcourtapp@gmail.com') {
            return back()->withErrors([
                'email' => 'Akses Ditolak: Email yang Anda masukkan bukan email resmi Admin sistem!'
            ])->withInput();
        }

        try {
            $otp = rand(100000, 999999);

            session([
                'admin_otp' => $otp,
                'admin_otp_expires_at' => now()->addMinutes(10)
            ]);

            // Kirim kode OTP ke email resmi admin
            Mail::raw("Kode OTP Login Admin FoodCourt Anda adalah: $otp. Kode ini berlaku selama 10 menit.", function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Kode OTP Login Admin - FoodCourt');
            });

            return redirect()->route('admin.otp.verify.form')
                             ->with('status', 'Kode OTP berhasil dikirim ke email resmi Admin!');

        } catch (Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email: ' . $e->getMessage()]);
        }
    }

    /**
     * TAHAP 2: Tampilkan form input OTP 6 Digit
     */
    public function showVerifyForm()
    {
        if (Auth::user()->role !== 'admin' || !session('admin_otp')) {
            return redirect()->route('admin.otp.form');
        }
        return view('auth.admin-otp-verify'); 
    }

    /**
     * TAHAP 2 (POST): Validasi OTP
     */
    public function verifyAdminCode(Request $request)
    {
        $request->validate([
            'token' => 'required|numeric'
        ], [
            'token.required' => 'Kode OTP wajib diisi!'
        ]);

        if ($request->token == session('admin_otp') && now()->lt(session('admin_otp_expires_at'))) {
            // Tandai admin telah lolos verifikasi OTP
            session(['admin_otp_verified' => true]);
            
            // Bersihkan token dari session
            session()->forget(['admin_otp', 'admin_otp_expires_at']);
            
            return redirect('/admin/dashboard')->with('success', 'Berhasil login sebagai Admin!');
        }

        return back()->withErrors(['token' => 'Kode OTP salah atau telah kedaluwarsa!']);
    }
}