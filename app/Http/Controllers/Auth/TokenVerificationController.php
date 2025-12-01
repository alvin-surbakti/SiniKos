<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TokenVerificationController extends Controller
{
    public function checkToken(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'code_1' => 'required|numeric|digits:1',
            'code_2' => 'required|numeric|digits:1',
            'code_3' => 'required|numeric|digits:1',
            'code_4' => 'required|numeric|digits:1',
            'code_5' => 'required|numeric|digits:1',
            'code_6' => 'required|numeric|digits:1',
        ]);
        
        // 2. Gabungkan 6 input menjadi 1 token string
        $inputToken = 
            $request->code_1 . 
            $request->code_2 . 
            $request->code_3 . 
            $request->code_4 . 
            $request->code_5 . 
            $request->code_6;

        // 3. Logic Simulasi Verifikasi Token
        if ($inputToken === '123456') { // Ganti dengan token yang Anda inginkan
            
            // Jika kode benar, arahkan ke form Reset Password
            return redirect()->route('password.reset.form')
                             ->with('verified_email', $request->email); 
        } 
        
        // --- JIKA GAGAL ---
        // Kembali ke halaman sebelumnya dengan error
        return back()->withErrors(['token' => 'Kode verifikasi salah atau sudah kadaluwarsa.']);
    }
}