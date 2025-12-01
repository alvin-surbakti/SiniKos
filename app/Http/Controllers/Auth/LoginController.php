<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan formulir login.
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Memproses data formulir login.
     */
    public function login(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->has('remember');

        // 2. Verifikasi Kredensial dengan Keamanan Hashing Otomatis
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Cek role user dan redirect sesuai role
            $user = Auth::user();
            if ($user->role === 'mitra') {
                return redirect()->route('mitra.dashboard')->with('status', 'Selamat datang di dashboard mitra!');
            }

            // Redirect ke halaman Beranda setelah Login Berhasil untuk user biasa
            return redirect()->intended('/beranda')->with('status', 'Selamat datang! Anda berhasil masuk.');
        }

        // 3. Redirect kembali jika Login Gagal
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak valid.',
        ])->onlyInput('email');
    }

    /**
     * Logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Anda berhasil keluar.');
    }
}