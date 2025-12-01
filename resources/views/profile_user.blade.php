<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | SiniKos</title>
    <!-- Tailwind CSS CDN --><script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome --><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Fonts (Inter) --><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'sinikos-dark': '#242A42', // Warna Navbar & Footer
                        'sinikos-teal': '#56B4BA', // Warna Aksen
                        'sinikos-btn': '#3D4C70',  // Warna tombol sekunder
                        'sinikos-light-blue': '#E0F2F7', // Warna background header profil
                    },
                    fontFamily: {
                        sans: ["Inter", "sans-serif"],
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom styles if any, for example, to match the gradient background in the header */
        .profile-header-bg {
            background-image: linear-gradient(to right, #242A42, #56B4BA); /* Dark blue to Teal gradient */
        }
    </style>
</head>

<body class="font-sans bg-gray-100 flex flex-col min-h-screen">

    <!-- Navbar (placeholder - Anda bisa menyertakan navbar utama di sini) --><nav class="bg-sinikos-dark shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center h-20">
            <!-- Logo --><a href="{{ route('beranda') }}" class="text-3xl font-extrabold text-white tracking-wide">SiniKos</a>

            <!-- Menu Links --><div class="hidden md:flex space-x-12">
                <a href="{{ route('beranda') }}" class="text-gray-300 hover:text-white text-base font-medium transition">Beranda</a>
                <a href="{{ route('cari_kos') }}" class="text-gray-300 hover:text-white text-base font-medium transition">Cari Kos</a>
                <a href="{{ route('about') }}" class="text-gray-300 hover:text-white text-base font-medium transition">Tentang Kami</a>
            </div>
            <!-- Tombol Masuk/Daftar (atau Profil jika sudah login) --><div class="hidden md:flex space-x-4">
                @auth 
                    <!-- Jika user sudah login, tampilkan tombol profil --><a href="{{ route('user.profile') }}" class="flex items-center text-white px-4 py-2 rounded-lg font-medium bg-sinikos-teal hover:bg-opacity-90 transition">
                        <i class="fas fa-user-circle mr-2"></i> Profil
                    </a>
                @else
                    <!-- Jika belum login, tampilkan tombol Masuk/Daftar --><a href="{{ route('login') }}" class="text-white px-5 py-2 rounded-lg font-medium border border-white hover:bg-white hover:text-sinikos-dark transition">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-sinikos-teal text-white px-5 py-2 rounded-lg font-bold hover:bg-opacity-90 transition">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto p-6 lg:p-10">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Header Profil --><div class="profile-header-bg text-white p-6 md:p-8 relative">
                <a href="{{ route('beranda') }}" class="absolute top-4 left-4 text-white hover:text-gray-200">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
                <h1 class="text-2xl md:text-3xl font-bold text-center mt-4">Profil Saya</h1>
                <p class="text-center text-gray-200 mt-2">Kelola informasi akun Anda</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 p-6 md:p-8">
                <!-- Kolom Kiri: Informasi Personal --><div class="lg:col-span-1 bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                    <div class="flex flex-col items-center mb-6">
                        <div class="w-24 h-24 bg-sinikos-teal text-white text-5xl flex items-center justify-center rounded-full font-bold mb-4">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <h2 class="text-xl font-bold text-sinikos-dark">{{ Auth::user()->name }}</h2>
                        <p class="text-gray-500 text-sm">Member sejak {{ Auth::user()->created_at->format('Y') }}</p>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-600 text-sm font-medium mb-1">Email</label>
                            <p class="text-sinikos-dark font-semibold">{{ Auth::user()->email }}</p>
                        </div>
                        <div>
                            <label class="block text-gray-600 text-sm font-medium mb-1">Telepon</label>
                            <p class="text-sinikos-dark font-semibold">{{ Auth::user()->phone ?? 'Belum diisi' }}</p>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="mt-8">
                        @csrf
                        <button type="submit" class="w-full bg-red-500 text-white py-2 px-4 rounded-lg font-semibold hover:bg-red-600 transition">
                            <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                        </button>
                    </form>
                </div>

                <!-- Kolom Kanan: Riwayat Pemesanan & Pengaturan Akun --><div class="lg:col-span-2 space-y-6">
                    <!-- Riwayat Pemesanan --><div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h2 class="text-xl font-bold text-sinikos-dark mb-4">Riwayat Pemesanan</h2>
                        <div class="border border-gray-200 rounded-lg p-4 flex items-center space-x-4">
                            <i class="fas fa-home text-4xl text-gray-400"></i>
                            <div class="flex-grow">
                                <h3 class="font-semibold text-sinikos-dark">Kos Putra Fahmi</h3>
                                <p class="text-gray-600 text-sm">Jl. Diponegoro No. 100, Kota Kediri</p>
                                <p class="text-gray-500 text-xs mt-1">
                                    <i class="far fa-calendar-alt mr-1"></i> Dipesan: 2025-12-01
                                    <span class="mx-2">|</span>
                                    <i class="fas fa-moon mr-1"></i> Durasi: 3 Bulan
                                </p>
                            </div>
                            <div class="flex-shrink-0 text-right">
                                <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-0.5 rounded-full">AKTIF</span>
                                <a href="#" class="block text-sinikos-teal text-sm font-medium mt-2 hover:underline">Lihat Detail</a>
                                <a href="#" class="block text-sinikos-btn text-sm font-medium hover:underline">Hubungi Pemilik</a>
                            </div>
                        </div>
                        <!-- Anda bisa menambahkan lebih banyak riwayat pemesanan di sini --></div>

                    <!-- Pengaturan Akun --><div class="bg-white rounded-lg p-6 border border-gray-200 shadow-sm">
                        <h2 class="text-xl font-bold text-sinikos-dark mb-4">Pengaturan Akun</h2>
                        <ul class="space-y-3">
                            <li>
                                <a href="#" class="flex items-center text-sinikos-dark hover:text-sinikos-teal transition">
                                    <i class="fas fa-key mr-3 text-lg"></i>
                                    <span>Ubah Kata Sandi</span>
                                    <i class="fas fa-chevron-right ml-auto text-gray-400"></i>
                                </a>
                            </li>
                            <!-- Tambahkan pengaturan lain jika ada, misal ubah email, dll. --></ul>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer --><footer class="bg-sinikos-dark text-white py-10 border-t border-gray-700 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="flex items-center justify-center mb-6">
                <i class="fas fa-home text-2xl mr-2"></i>
                <span class="text-3xl font-extrabold tracking-wide">SiniKos</span>
            </div>
            <p class="text-sm text-gray-400">
                &copy; 2025 SiniKos. Semua hak dilindungi.
            </p>
        </div>
    </footer>

</body>
</html>
```

