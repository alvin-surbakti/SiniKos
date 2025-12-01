<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter; // <-- TAMBAHKAN INI
use Illuminate\Validation\ValidationException;

class ForgotPasswordController extends Controller
{
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        $email = $request->email;
        $key = 'forgot-password:' . $email;
        $waitMinutes = 5; // Batas waktu tunggu: 5 menit

        // 1. CEK BATAS WAKTU (THROTTLE)
        // Batasi 1 kali percobaan per 300 detik (5 menit)
        if (RateLimiter::tooManyAttempts($key, 1)) {
            $seconds = RateLimiter::availableIn($key);
            
            // Hitung sisa waktu dalam menit untuk ditampilkan ke pengguna
            $waitRemaining = ceil($seconds / 60); 

            // Pesan kesalahan konsisten bahasa Indonesia
            return back()->withErrors([
                'email' => "Anda harus menunggu $waitRemaining menit sebelum meminta kode verifikasi baru. Silakan periksa kotak masuk email Anda terlebih dahulu.",
            ])->onlyInput('email');
        }

        // 2. CATAT UPAYA (HIT) DAN ATUR BATAS WAKTU
        RateLimiter::hit($key, 300); // Batas waktu diatur 5 menit (300 detik)

        // 3. LANJUTKAN DENGAN PROSES PENGIRIMAN EMAIL (LOGIC ASLI)
        $response = $this->broker()->sendResetLink(
            $request->only('email')
        );

        if ($response === Password::RESET_LINK_SENT) {
            // Jika sukses, redirect ke halaman Verifikasi Kode
            return redirect()->route('verification.form')->with('email_sent', $request->email);
        }

        // Jika terjadi kegagalan (misal: email tidak terdaftar)
        // Hapus hit rate limiter agar pengguna bisa coba lagi tanpa harus menunggu 5 menit
        RateLimiter::clear($key);

        // Jika email tidak ditemukan, lempar error validasi
        throw ValidationException::withMessages([
            // Laravel secara default menghasilkan pesan dalam bahasa Inggris, pastikan Anda 
            // sudah mengatur terjemahan di folder resources/lang
            'email' => [trans($response)], 
        ]);
    }

    public function broker()
    {
        return Password::broker();
    }
}