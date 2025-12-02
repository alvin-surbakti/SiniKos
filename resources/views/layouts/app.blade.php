<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SiniKos')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Konfigurasi Tema -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'sinikos-dark': '#242A42',
                        'sinikos-teal': '#56B4BA',
                        'sinikos-btn': '#3D4C70',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        .nav-link.active {
            color: #ffffff;
            font-weight: 700;
            position: relative;
        }
        .kos-card {
            border-radius: 12px;
            transition: all 0.3s ease;
            background: white;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .kos-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        .hero-gradient {
            background: linear-gradient(180deg, #242A42 0%, #3B7E98 60%, #56B4BA 100%);
        }
        /* Warna Bintang Rating */
        .star-active { color: #FBBF24; } /* Kuning Emas */
        .star-inactive { color: #D1D5DB; } /* Abu-abu */
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-sinikos-dark shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('beranda') }}">
                        <img src="{{ asset('images/logo.png') }}" alt="SiniKos Logo" class="h-12 w-auto">
                    </a>
                </div>

                <!-- Menu -->
                <div class="hidden md:flex space-x-12">
                    <!-- Link Beranda -->
                    <a href="{{ route('beranda') }}" class="flex items-center text-gray-300 hover:text-white text-base font-medium transition">
                        <i class="fas fa-home mr-2"></i>Beranda
                    </a>
                    <!-- Link Cari Kos -->
                    <a href="{{ route('cari_kos') }}" class="flex items-center text-gray-300 hover:text-white text-base font-medium transition">
                        <i class="fas fa-search mr-2"></i>Cari Kos
                    </a>
                    <!-- Link Tentang Kami -->
                    <a href="{{ route('about') }}" class="flex items-center text-gray-300 hover:text-white text-base font-medium transition">
                        <i class="fas fa-info-circle mr-2"></i>Tentang Kami
                    </a>
                </div>

                <!-- User Authentication -->
                <div class="flex items-center space-x-4">
                    @guest
                        <a href="{{ route('login') }}" class="bg-white text-sinikos-dark px-6 py-2 rounded-lg text-sm font-bold hover:bg-gray-100 transition shadow-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-sinikos-btn text-white px-6 py-2 rounded-lg text-sm font-bold hover:bg-opacity-90 transition shadow-sm border border-gray-600">Daftar</a>
                    @endguest

                    @auth
                        <span class="text-white font-medium mr-4">Halo, {{ Auth::user()->name }}</span>
                        <a href="{{ route('user.profile') }}" class="flex items-center text-white px-4 py-2 rounded-lg font-medium bg-sinikos-teal hover:bg-opacity-90 transition mr-2">
                            <i class="fas fa-user-circle mr-2"></i> Profil
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-600 transition">Keluar</button>
                        </form>
                    @endauth
                </div>
        </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer id="about" class="bg-sinikos-dark text-white py-10 border-t border-gray-700 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="flex items-center justify-center mb-6">
                <i class="fas fa-home text-2xl mr-2"></i>
                <span class="text-2xl font-extrabold tracking-wide">SiniKos</span>
            </div>
            <p class="text-sm text-gray-400">
                &copy; 2025 SiniKos. Semua hak dilindungi.
            </p>
        </div>
    </footer>

</body>
</html>
