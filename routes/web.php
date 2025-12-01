<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\TokenVerificationController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MitraController;
use Illuminate\Http\Request;

// =========================================================
// 1. RUTE UMUM (Dapat Diakses Siapa Saja)
// =========================================================

Route::get('/', function () {
    return redirect('/beranda');
});

Route::get('/beranda', function () {
    return view('beranda');
})->name('beranda');

Route::get('/cari_kos', [PageController::class, 'cariKos'])->name('cari_kos');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/forgot-password', function () {
    return view('forgot_password');
})->name('password.request');

Route::get('/reset-password/{token}', function ($token) {
    return redirect()->route('verification.form');
})->name('password.reset');

Route::get('/verify-code', function () {
    return view('verify_code');
})->name('verification.form');

Route::get('/reset-password-form', function () {
    return view('reset_password');
})->name('password.reset.form');

// =========================================================
// 2. RUTE AUTHENTIKASI (LOGIN/REGISTER) - DILINDUNGI 'guest'
// =========================================================

Route::middleware('guest')->group(function () {
    // REGISTER
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/register/success', [RegisterController::class, 'showSuccess'])->name('register.success');

    // LOGIN
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // MITRA LOGIN
    Route::get('/mitra/login', function () {
        return view('mitra.login');
    })->name('mitra.login');
    Route::post('/mitra/login', [LoginController::class, 'login'])->name('mitra.login.post');

    // MITRA REGISTER
    Route::get('/mitra/register', function () {
        return view('mitra.register');
    })->name('mitra.register');
    Route::post('/mitra/register', [RegisterController::class, 'register'])->name('mitra.register.post');
    Route::get('/mitra/register_success', function () {
        return view('mitra.register_success');
    })->name('mitra.register_success');

    // FORGOT PASSWORD & TOKEN VERIFICATION
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::post('/verify-code-check', [TokenVerificationController::class, 'checkToken'])->name('password.token.check');
    Route::post('/reset-password-action', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// =========================================================
// 3. RUTE DILINDUNGI (Hanya untuk pengguna yang SUDAH login)
// =========================================================

Route::middleware(['auth'])->group(function () {
    // LOGOUT
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // DASHBOARD USER
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // DETAIL KOS
    Route::get('/detail', function () {
        return view('detail');
    })->name('detail');
    Route::get('/kos/{id}', [PageController::class, 'show'])->name('kos.show');

    // PROFILE USER
    Route::get('/profile', function () {
        return view('profile_user');
    })->name('user.profile');
    Route::get('/profile_mitra', [Controller::class, 'profile_mitra'])->name('profile_mitra');
});

// =========================================================
// 4. RUTE MITRA (GROUP DENGAN PREFIX 'mitra')
// =========================================================

Route::middleware(['auth'])->prefix('mitra')->group(function () {
    Route::get('/dashboard', [MitraController::class, 'dashboard'])->name('mitra.dashboard');
    Route::get('/kelola', [MitraController::class, 'kelola'])->name('mitra.kelola');
    Route::get('/kelola-kos/create', function () {
        return view('mitra.kos.create');
    })->name('mitra.kos.create');
    Route::post('/kos', [MitraController::class, 'store'])->name('mitra.kos.store');
    Route::put('/kos/{kos}', [MitraController::class, 'update'])->name('mitra.kos.update');
    Route::delete('/kos/{kos}', [MitraController::class, 'destroy'])->name('mitra.kos.destroy');
    Route::get('/booking', function () {
        return view('mitra.booking');
    })->name('mitra.booking');
    Route::get('/review', function () {
        return view('mitra.review');
    })->name('mitra.review');
    Route::get('/profile_mitra', function () {
        return view('mitra.profile_mitra');
    })->name('mitra.profile_mitra');
});

