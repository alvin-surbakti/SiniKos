<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Kos | SiniKos</title>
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
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-sinikos-dark shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-3xl font-extrabold text-white tracking-wide">SiniKos</a>
                </div>
                
                <!-- Menu -->
                <div class="hidden md:flex space-x-12">
                    <a href="{{ route('home') }}" class="text-gray-300 hover:text-white text-base font-medium transition">Beranda</a>
                    <a href="{{ route('cari_kos') }}" class="nav-link active text-base font-medium transition border-b-2 border-white pb-1">Cari Kos</a>
                    <a href="{{ route('about') }}" class="text-gray-300 hover:text-white text-base font-medium transition">Tentang Kami</a>
                </div>
                
                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-white font-semibold hover:text-sinikos-teal transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="bg-white text-sinikos-dark px-6 py-2 rounded-lg text-sm font-bold hover:bg-gray-100 transition shadow-sm">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="bg-sinikos-btn text-white px-6 py-2 rounded-lg text-sm font-bold hover:bg-opacity-90 transition shadow-sm border border-gray-600">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Header & Pencarian -->
    <section class="hero-gradient pt-20 pb-32 text-center">
        <div class="max-w-4xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 drop-shadow-sm">
                Temukan Kos Impian Anda
            </h1>
            <p class="text-white/90 text-lg mb-10 font-medium">
                Jelajahi berbagai pilihan kos nyaman di sekitar Anda sekarang
            </p>
            
            <!-- Search Bar -->
            <div class="bg-white p-2 rounded-xl shadow-lg max-w-2xl mx-auto flex items-center">
                <form action="{{ route('cari_kos') }}" method="GET" class="flex w-full items-center">
                    <div class="pl-4 text-gray-400"><i class="fas fa-map-marker-alt text-lg"></i></div>
                    <input 
                        type="text" 
                        name="keyword" 
                        placeholder="Masukkan lokasi atau nama kos..." 
                        class="w-full px-4 py-3 text-gray-700 font-medium focus:outline-none rounded-lg"
                        value="{{ request('keyword') }}"
                    >
                    <button type="submit" class="bg-sinikos-btn text-white px-8 py-3 rounded-lg font-bold hover:bg-opacity-90 transition shadow-md whitespace-nowrap">
                        Cari Kos
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Daftar Kos Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 mt-8 flex-grow">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            
            <!-- CARD 1 -->
            <!-- PERHATIKAN: href mengarah ke route 'kos.detail' dengan parameter ID (misal 1) -->
            <a href="{{ route('kos.detail', 1) }}" class="kos-card group">
                <div class="relative h-56 overflow-hidden">
                    <img src="https://placehold.co/400x300/242A42/FFF?text=Kos+Putra" alt="Kos Putra" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <span class="absolute top-4 right-4 bg-blue-100 text-blue-800 px-3 py-1 rounded-md text-xs font-bold shadow-sm uppercase tracking-wider">Putra</span>
                </div>
                <div class="p-5 flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-sinikos-dark text-lg mb-2 group-hover:text-teal-600 transition-colors line-clamp-1">Kos Sejahtera</h3>
                        <p class="text-sm text-gray-500 flex items-start mb-4"><i class="fas fa-map-marker-alt mt-1 mr-2 text-teal-500"></i><span>Tegalampel, Bondowoso</span></p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">WiFi</span>
                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">AC</span>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-gray-100 flex justify-between items-end">
                        <div class="flex flex-col">
                            <span class="block text-xs text-gray-400 font-medium">Harga per bulan</span>
                            <span class="text-lg font-bold text-sinikos-dark">Rp 600.000</span>
                            <span class="text-xs text-gray-500 mt-1">⭐️ 4.5 | 5 Kamar</span>
                        </div>
                        <span class="bg-sinikos-teal text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-teal-600 transition shadow-sm">Detail</span>
                    </div>
                </div>
            </a>

            <!-- CARD 2 -->
            <a href="{{ route('kos.detail', 2) }}" class="kos-card group">
                <div class="relative h-56 overflow-hidden">
                    <img src="https://placehold.co/400x300/56B4BA/FFF?text=Kos+Putri" alt="Kos Putri" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <span class="absolute top-4 right-4 bg-pink-100 text-pink-800 px-3 py-1 rounded-md text-xs font-bold shadow-sm uppercase tracking-wider">Putri</span>
                </div>
                <div class="p-5 flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-sinikos-dark text-lg mb-2 group-hover:text-teal-600 transition-colors line-clamp-1">Kos Melati Indah</h3>
                        <p class="text-sm text-gray-500 flex items-start mb-4"><i class="fas fa-map-marker-alt mt-1 mr-2 text-teal-500"></i><span>Kota Kulon, Bondowoso</span></p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">KM Dalam</span>
                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">Kasur</span>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-gray-100 flex justify-between items-end">
                        <div class="flex flex-col">
                            <span class="block text-xs text-gray-400 font-medium">Harga per bulan</span>
                            <span class="text-lg font-bold text-sinikos-dark">Rp 450.000</span>
                            <span class="text-xs text-gray-500 mt-1">⭐️ 4.8 | 2 Kamar</span>
                        </div>
                        <span class="bg-sinikos-teal text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-teal-600 transition shadow-sm">Detail</span>
                    </div>
                </div>
            </a>

            <!-- CARD 3 -->
            <a href="{{ route('kos.detail', 3) }}" class="kos-card group">
                <div class="relative h-56 overflow-hidden">
                    <img src="https://placehold.co/400x300/3D4C70/FFF?text=Kos+Campur" alt="Kos Campur" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <span class="absolute top-4 right-4 bg-gray-100 text-gray-800 px-3 py-1 rounded-md text-xs font-bold shadow-sm uppercase tracking-wider">Campur</span>
                </div>
                <div class="p-5 flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-sinikos-dark text-lg mb-2 group-hover:text-teal-600 transition-colors line-clamp-1">Kos Harmoni</h3>
                        <p class="text-sm text-gray-500 flex items-start mb-4"><i class="fas fa-map-marker-alt mt-1 mr-2 text-teal-500"></i><span>Tamansari, Bondowoso</span></p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">AC</span>
                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">Dapur</span>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-gray-100 flex justify-between items-end">
                        <div class="flex flex-col">
                            <span class="block text-xs text-gray-400 font-medium">Harga per bulan</span>
                            <span class="text-lg font-bold text-sinikos-dark">Rp 750.000</span>
                            <span class="text-xs text-gray-500 mt-1">⭐️ 4.0 | 7 Kamar</span>
                        </div>
                        <span class="bg-sinikos-teal text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-teal-600 transition shadow-sm">Detail</span>
                    </div>
                </div>
            </a>

            <!-- CARD 4 -->
            <a href="{{ route('kos.detail', 4) }}" class="kos-card group">
                <div class="relative h-56 overflow-hidden">
                    <img src="https://placehold.co/400x300/242A42/FFF?text=Kos+Putra" alt="Kos Putra" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <span class="absolute top-4 right-4 bg-blue-100 text-blue-800 px-3 py-1 rounded-md text-xs font-bold shadow-sm uppercase tracking-wider">Putra</span>
                </div>
                <div class="p-5 flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-sinikos-dark text-lg mb-2 group-hover:text-teal-600 transition-colors line-clamp-1">Kos Bintang Fajar</h3>
                        <p class="text-sm text-gray-500 flex items-start mb-4"><i class="fas fa-map-marker-alt mt-1 mr-2 text-teal-500"></i><span>Kademangan, Bondowoso</span></p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">WiFi</span>
                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">Parkir</span>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-gray-100 flex justify-between items-end">
                        <div class="flex flex-col">
                            <span class="block text-xs text-gray-400 font-medium">Harga per bulan</span>
                            <span class="text-lg font-bold text-sinikos-dark">Rp 550.000</span>
                            <span class="text-xs text-gray-500 mt-1">⭐️ 4.2 | 1 Kamar</span>
                        </div>
                        <span class="bg-sinikos-teal text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-teal-600 transition shadow-sm">Detail</span>
                    </div>
                </div>
            </a>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-sinikos-dark text-white py-10 mt-12 border-t border-gray-700">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h3 class="text-2xl font-extrabold mb-4">SiniKos</h3>
            <p class="text-sm text-gray-400">© 2025 SiniKos. Semua hak dilindungi.</p>
        </div>
    </footer>

</body>
</html>