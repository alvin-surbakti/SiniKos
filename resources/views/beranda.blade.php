<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiniKos | Temukan Kos Anda</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
                    animation: {
                        'fade-in': 'fadeIn 1s ease-in-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* HERO SLIDESHOW ANIMATION */
        .hero-slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }
        .slide.active {
            opacity: 1;
        }
        /* Overlay Gelap agar teks terbaca */
        .overlay {
            background: linear-gradient(to bottom, rgba(36, 42, 66, 0.9), rgba(36, 42, 66, 0.7), rgba(86, 180, 186, 0.8));
            position: absolute;
            inset: 0;
        }

        /* Hover Card Effect */
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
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
                    <a href="{{ route('beranda') }}">
                        <img src="{{ asset('images/logo.png') }}" alt="SiniKos Logo" class="h-12 w-auto">
                    </a>
                </div>

                <!-- Menu -->
                <div class="hidden md:flex space-x-12">
                    <!-- Link Beranda -->
                    <a href="{{ route('beranda') }}" class="flex items-center text-white font-bold text-base border-b-2 border-white pb-1">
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
    </nav>

    <!-- HERO SECTION INTERAKTIF -->
    <section class="relative pt-32 pb-48 text-center text-white overflow-hidden">
        <!-- Background Slideshow -->
        <div class="hero-slider">
            <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1522771753035-4a53c9d1314a?q=80&w=1920&auto=format&fit=crop');"></div>
            <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1598928506311-c55ded91a20c?q=80&w=1920&auto=format&fit=crop');"></div>
            <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?q=80&w=1920&auto=format&fit=crop');"></div>
            <div class="overlay"></div>
        </div>

        <div class="max-w-4xl mx-auto px-4 relative z-10 animate-fade-in">
            <span class="inline-block py-1 px-3 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 text-sm font-semibold mb-6 text-teal-100">
                👋 Solusi Cari Kos di Bondowoso
            </span>
            <h1 class="text-5xl md:text-6xl font-extrabold mb-6 drop-shadow-lg leading-tight">
                Temukan Kos Nyaman <br> <span class="text-sinikos-teal">Di SiniKos Aja!</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-200 mb-12 font-light max-w-2xl mx-auto">
                Platform cari kos terpercaya dengan pilihan, fasilitas lengkap, dan harga transparan untuk mahasiswa & pekerja.
            </p>
            
            <!-- Search Bar Besar -->
            <div class="bg-white p-3 rounded-2xl shadow-2xl max-w-3xl mx-auto flex flex-col md:flex-row items-center gap-3 transform hover:scale-[1.02] transition duration-300">
                <form action="{{ route('cari_kos') }}" method="GET" class="flex w-full items-center gap-3">
                    <div class="pl-4 text-gray-400 text-xl">
                        <i class="fas fa-search"></i>
                    </div>
                    <input 
                        type="text" 
                        name="keyword" 
                        placeholder="Cari lokasi, nama kos, atau kampus..." 
                        class="w-full px-4 py-4 text-gray-700 font-medium focus:outline-none text-lg bg-transparent"
                    >
                    <button type="submit" class="bg-sinikos-dark text-white px-10 py-4 rounded-xl font-bold hover:bg-sinikos-btn transition shadow-lg whitespace-nowrap text-lg flex items-center gap-2">
                        Cari Kos <i class="fas fa-arrow-right text-sm"></i>
                    </button>
                </form>
            </div>

            <!-- Statistik Singkat -->
            <div class="mt-16 grid grid-cols-3 gap-8 max-w-2xl mx-auto border-t border-white/20 pt-8">
                <div>
                    <p class="text-3xl font-bold text-sinikos-teal">10+</p>
                    <p class="text-sm text-gray-300">Pilihan Kos</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-sinikos-teal">10+</p>
                    <p class="text-sm text-gray-300">Penghuni Puas</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-sinikos-teal">24/7</p>
                    <p class="text-sm text-gray-300">Layanan Bantuan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION (Data Asli, Tampilan Baru) -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <span class="text-sinikos-teal font-bold tracking-wider uppercase text-sm">Kenapa Kami?</span>
            <h2 class="text-4xl font-extrabold text-sinikos-dark mb-4 mt-2">Mengapa Pilih SiniKos?</h2>
            <p class="text-gray-500 mb-16 text-lg max-w-2xl mx-auto">Platform terpercaya untuk kebutuhan hunian Anda dengan standar kualitas terbaik.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover-lift group">
                    <div class="w-16 h-16 bg-sinikos-dark rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                        <i class="fas fa-shield-alt text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-sinikos-dark mb-3">Terpercaya</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Semua kos telah terverifikasi dan terpercaya untuk keamanan dan kenyamanan.</p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover-lift group">
                    <div class="w-16 h-16 bg-sinikos-dark rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                        <i class="fas fa-lock text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-sinikos-dark mb-3">Aman & Terpercaya</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Sistem pembayaran aman dengan enkripsi data tingkat tinggi.</p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover-lift group">
                    <div class="w-16 h-16 bg-sinikos-dark rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                        <i class="fas fa-clock text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-sinikos-dark mb-3">Reservasi Cepat</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Proses reservasi mudah dan cepat hanya dalam hitungan menit.</p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover-lift group">
                    <div class="w-16 h-16 bg-sinikos-dark rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                        <i class="fas fa-wallet text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-sinikos-dark mb-3">Terjangkau</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Berbagai pilihan harga kos yang transparan dan sesuai dengan budget.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="bg-sinikos-teal py-24 text-center text-white relative overflow-hidden">
        <!-- Hiasan Background -->
        <div class="absolute top-0 left-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        
        <div class="max-w-4xl mx-auto px-4 relative z-10">
            <h2 class="text-4xl md:text-5xl font-extrabold mb-6">Siap Menemukan Kos Impianmu?</h2>
            <p class="text-white/90 text-xl mb-10 font-light">Mulai pencarian sekarang dan temukan hunian yang sempurna untuk mendukung aktivitasmu.</p>
            <a href="{{ route('cari_kos') }}" class="bg-white text-sinikos-dark px-12 py-4 rounded-full font-bold hover:bg-gray-100 transition shadow-2xl inline-flex items-center gap-3 transform hover:scale-105">
                <i class="fas fa-search"></i> Jelajahi Kos Sekarang
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-sinikos-dark text-white py-12 border-t border-gray-700">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="flex items-center justify-center mb-6 gap-3">
                <i class="fas fa-home text-2xl"></i>
                <span class="text-3xl font-extrabold tracking-wide">SiniKos</span>
            </div>
            
            <div class="flex justify-center gap-8 mb-8 text-sm text-gray-400">
                <a href="{{ route('about') }}" class="hover:text-white transition">Tentang Kami</a>
                <a href="#" class="hover:text-white transition">Kebijakan Privasi</a>
                <a href="#" class="hover:text-white transition">Bantuan</a>
            </div>

            <p class="text-sm text-gray-500">
                &copy; 2025 SiniKos. Semua hak dilindungi.
            </p>
        </div>
    </footer>

    <!-- SCRIPT SLIDESHOW -->
    <script>
        const slides = document.querySelectorAll('.slide');
        let currentSlide = 0;

        function nextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        setInterval(nextSlide, 5000);
    </script>

</body>
</html>