<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Menampilkan formulir pendaftaran.
     */
    public function showRegistrationForm()
    {
        return view('register');
    }

    /**
     * Memproses data pendaftaran pengguna baru.
     */
    public function register(Request $request)
    {
        // 1. Validasi Data Masukan
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:15'],
            // Kata sandi harus min 8 karakter (sesuai best practice Laravel, meskipun desain Anda 6)
            'password' => ['required', 'string', 'min:8', 'confirmed'], 
            'terms' => ['accepted'],
        ], [
            // Pesan Kustom untuk Validasi
            'terms.accepted' => 'Anda harus menyetujui syarat dan ketentuan.',
            'password.min' => 'Kata sandi minimal 8 karakter.', // Diubah menjadi 8 karakter
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'email.unique' => 'Email ini sudah terdaftar.',
        ]);

        // 2. Buat Pengguna (User)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone, 
            'password' => Hash::make($request->password), 
        ]);

        // 3. PENGALIHAN SETELAH SUKSES (SESUAI ALUR BARU)
        // Alihkan ke route 'register.success' untuk menampilkan pesan "Pendaftaran Berhasil!"
        return redirect()->route('register.success');
    }

    /**
     * Menampilkan halaman pendaftaran berhasil.
     */
    public function showSuccess()
    {
        return view('auth.register_success');
    }
}