<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mitra | SiniKos Mitra</title>
    <!-- Memuat Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Memuat Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <style>
        /* Menggunakan font Inter untuk konsistensi */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Warna latar belakang */
        }
        /* Style untuk Navbar konsisten dengan tema Anda */
        .bg-slate-800 {
            background-color: #323A5E;
        }
    </style>
</head>
<body class="bg-mitra-bg font-sans text-gray-800 min-h-screen flex flex-col">

    <!-- NAVBAR (Disamakan dengan Dashboard) -->
    <nav class="bg-mitra-nav text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="bg-white/10 p-2 rounded-lg">
                        <i class="fas fa-home text-xl text-active-menu"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold leading-none">SiniKos Mitra</h1>
                        <p class="text-[10px] text-gray-300">Dasbor Pemilik Kos</p>
                    </div>
                </div>

                <!-- Menu Tengah -->
                <div class="hidden md:flex items-center gap-1 bg-white/5 p-1 rounded-lg">
                    <!-- Menu Aktif (Dashboard) -->
                    <a href="{{ route('mitra.dashboard') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="fas fa-chart-pie"></i> Dasbor
                    </a>
                    <a href="{{ route('mitra.kelola') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="fas fa-home"></i> Kelola Kos
                    </a>
                    <a href="booking" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="far fa-calendar-check"></i> Reservasi Masuk
                    </a>
                    <a href="{{ route('mitra.review') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="far fa-star"></i> Penilaian
                    </a>

                </div>

                <!-- User & Logout -->
                <div class="flex items-center gap-4">
                    <!-- Link ke Profil Mitra -->
                    <a href="{{ route('mitra.profile_mitra') }}" class="cursor-pointer hover:text-cyan-400 transition flex items-center gap-2 font-semibold text-sm">
                        <i class="far fa-user"></i>
                        <span>{{ Auth::user()->name ?? 'Budi Santoso' }}</span>
                    </a>

                    <a href="{{ route('mitra.login') }}" class="bg-red-500 hover:bg-red-600 text-white px-4 py-1.5 rounded-md text-sm font-bold transition flex items-center gap-2 shadow-sm">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- CONTENT (@section('content')) -->
    <main class="w-full flex-grow">
        <div class="p-8 max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Pengaturan Profil</h1>
            <p class="text-gray-600 mb-8">Kelola informasi pribadi dan keamanan akun Anda.</p>
        
            <div class="space-y-8">
                
                <!-- Kartu 1: Informasi Dasar Mitra -->
                <div class="bg-white p-6 md:p-8 rounded-xl shadow-lg border border-gray-100">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-3">Informasi Akun</h2>
                    
                    <form onsubmit="alert('Simulasi: Informasi diperbarui!'); return false;" class="space-y-6">
                        
                        {{-- Nama Mitra --}}
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="Budi Santoso" required
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 text-sm focus:ring-cyan-500 focus:border-cyan-500">
                        </div>
                        
                        {{-- Email (Disabled) --}}
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email (Username)</label>
                            <input type="email" id="email" name="email" value="budi.santoso@sinikos.com" disabled
                                   class="mt-1 block w-full border border-gray-200 bg-gray-50 rounded-lg shadow-sm p-3 text-sm cursor-not-allowed">
                            <p class="mt-1 text-xs text-gray-500">Email tidak dapat diubah tanpa verifikasi.</p>
                        </div>
        
                        {{-- Nomor Telepon --}}
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                            <input type="text" id="phone" name="phone" value="081234567890"
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 text-sm focus:ring-cyan-500 focus:border-cyan-500">
                        </div>
        
                        <div class="flex justify-end pt-4">
                            <button type="submit" class="bg-slate-700 hover:bg-slate-800 text-white px-6 py-2 rounded-lg font-semibold transition shadow-md">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
        
                <!-- Kartu 2: Keamanan (Ubah Password) -->
                <div class="bg-white p-6 md:p-8 rounded-xl shadow-lg border border-gray-100">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6 border-b pb-3">Keamanan Akun</h2>
                    
                    <form onsubmit="alert('Simulasi: Password diubah!'); return false;" class="space-y-6">
                        
                        {{-- Password Lama --}}
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700">Sandi Lama</label>
                            <input type="password" id="current_password" name="current_password" required
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 text-sm focus:ring-cyan-500 focus:border-cyan-500">
                        </div>
                        
                        {{-- Password Baru --}}
                        <div>
                            <label for="new_password" class="block text-sm font-medium text-gray-700">Sandi Baru</label>
                            <input type="password" id="new_password" name="new_password" required
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 text-sm focus:ring-cyan-500 focus:border-cyan-500">
                        </div>
        
                        {{-- Konfirmasi Password Baru --}}
                        <div>
                            <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi sandi Baru</label>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" required
                                   class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 text-sm focus:ring-cyan-500 focus:border-cyan-500">
                        </div>
        
                        <div class="flex justify-end pt-4">
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg font-semibold transition shadow-md">
                                Ubah Sandi
                            </button>
                        </div>
                    </form>
                </div>
                
            </div>
        </div>
    </main>
    <!-- @stack('scripts') akan dimuat di sini -->
    
</body>
</html>