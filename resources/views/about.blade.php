<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami | SiniKos</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Fonts (Inter) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'sinikos-dark': '#242A42', // Warna Navbar & Gradient Atas
                        'sinikos-teal': '#56B4BA', // Warna Gradient Bawah
                        'sinikos-btn': '#3D4C70',  // Warna tombol
                    },
                    fontFamily: {
                        sans: ["Inter", "sans-serif"],
                    }
                }
            }
        }
    </script>
    <style>
        .hero-gradient {
            background: linear-gradient(180deg, #242A42 0%, #3B7E98 60%, #56B4BA 100%);
        }
        /* Hover effect untuk kartu */
        .hover-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
    </style>
</head>

<body class="font-sans bg-white flex flex-col min-h-screen">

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
                    <a href="{{ route('about') }}" class="flex items-center text-white font-bold text-base border-b-2 border-white pb-1">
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

    <!-- HERO ABOUT -->
    <section class="hero-gradient text-center text-white py-24 px-4">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-6">Tentang SiniKos</h1>
        <p class="text-white/90 max-w-2xl mx-auto text-lg leading-relaxed">
            Platform pencarian kos-kosan terpercaya yang menghubungkan pencari hunian dengan pemilik kos di Bondowoso.
        </p>
    </section>

    <!-- Cerita Kami -->
    <section class="py-20 text-center max-w-3xl mx-auto px-6">
        <h2 class="text-3xl font-extrabold text-sinikos-dark mb-8">Cerita Kami</h2>
        <div class="space-y-6 text-gray-600 text-lg leading-relaxed">
            <p>
                SiniKos dibuat oleh mahasiswa <strong>Politeknik Negeri Jember Kampus 2 Bondowoso</strong> angkatan 2024.
                Ide ini muncul karena kesulitan yang sering dialami mahasiswa saat mencari kos yang nyaman dan terjangkau.
            </p>
            <p>
                Kami berharap platform ini bisa menjadi solusi praktis bagi siapa pun yang mencari kos di Bondowoso.
            </p>
        </div>
    </section>

    <!-- Keunggulan -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-sinikos-dark text-center mb-4">Keunggulan Kami</h2>
            <p class="text-gray-600 text-center mb-16 text-lg">Mengapa SiniKos adalah pilihan terbaik untuk kebutuhan hunian Anda</p>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Card 1: Terverifikasi -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center hover-card">
                    <!-- Icon Container: Lingkaran Biru Gelap -->
                    <div class="w-16 h-16 bg-sinikos-dark rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                        <i class="fas fa-check-circle text-3xl text-white"></i>
                    </div>
                    <h3 class="font-bold text-sinikos-dark text-xl mb-3">Terverifikasi</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Semua kos telah melalui proses verifikasi ketat untuk menjamin kualitas.</p>
                </div>

                <!-- Card 2: Aman -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center hover-card">
                    <div class="w-16 h-16 bg-sinikos-dark rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                        <i class="fas fa-shield-alt text-3xl text-white"></i>
                    </div>
                    <h3 class="font-bold text-sinikos-dark text-xl mb-3">Aman & Terpercaya</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Sistem pembayaran aman dengan enkripsi data tingkat tinggi.</p>
                </div>

                <!-- Card 3: Cepat -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center hover-card">
                    <div class="w-16 h-16 bg-sinikos-dark rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                        <i class="fas fa-clock text-3xl text-white"></i>
                    </div>
                    <h3 class="font-bold text-sinikos-dark text-xl mb-3">Reservasi Cepat</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Proses reservasi mudah dan cepat hanya dalam hitungan menit.</p>
                </div>

                <!-- Card 4: Support -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-center hover-card">
                    <div class="w-16 h-16 bg-sinikos-dark rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                        <i class="fas fa-headset text-3xl text-white"></i>
                    </div>
                    <h3 class="font-bold text-sinikos-dark text-xl mb-3">Bantuan 24/7</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Tim kami siap membantu Anda kapan saja.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Nilai-Nilai -->
    <section class="py-20">
        <h2 class="text-3xl font-extrabold text-sinikos-dark text-center mb-4">Nilai-Nilai Kami</h2>
        <p class="text-gray-600 text-center mb-12 text-lg">Prinsip yang menjadi fondasi dalam setiap layanan kami</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto px-6">
            
            <!-- Item 1: Misi -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex items-start gap-6 hover-card">
                <!-- Icon Container: Kotak Rounded Biru Muda/Toska -->
                <div class="w-14 h-14 min-w-[3.5rem] bg-teal-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-bullseye text-sinikos-teal text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-sinikos-dark text-xl mb-2">Misi Kami</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Membantu mahasiswa dan masyarakat Bondowoso menemukan kos yang nyaman, aman, dan terpercaya dengan cara yang mudah.</p>
                </div>
            </div>

            <!-- Item 2: Komunitas -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex items-start gap-6 hover-card">
                <div class="w-14 h-14 min-w-[3.5rem] bg-teal-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-group text-sinikos-teal text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-sinikos-dark text-xl mb-2">Komunitas</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Membangun hubungan baik antara pencari kos dan pemilik kos agar saling mendukung dan berbagi informasi.</p>
                </div>
            </div>

            <!-- Item 3: Kualitas -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex items-start gap-6 hover-card">
                <div class="w-14 h-14 min-w-[3.5rem] bg-teal-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-award text-sinikos-teal text-3xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-sinikos-dark text-xl mb-2">Kualitas Terjamin</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Menampilkan kos-kosan pilihan yang sudah diverifikasi agar pengguna merasa aman dan puas.</p>
                </div>
            </div>

            <!-- Item 4: Berkembang -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 flex items-start gap-6 hover-card">
                <div class="w-14 h-14 min-w-[3.5rem] bg-teal-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-sinikos-teal text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-sinikos-dark text-xl mb-2">Terus Berkembang</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Selalu berinovasi untuk memberikan pengalaman terbaik dalam mencari kos di Bondowoso.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-sinikos-teal py-20 text-center text-white">
        <h2 class="text-3xl font-bold mb-4">Siap Bergabung dengan SiniKos?</h2>
        <p class="text-white/90 max-w-2xl mx-auto mb-8 text-lg">Mulai Cari Kos Sekarang dan temukan hunian impianmu.</p>
        <a href="{{ route('cari_kos') }}" class="bg-white text-sinikos-dark px-8 py-3 rounded-lg font-bold hover:bg-gray-100 inline-block shadow-lg transition">
            <i class="fas fa-search mr-2"></i> Mulai Cari Kos
        </a>
    </section>

    <!-- Footer -->
    <footer class="bg-sinikos-dark text-white py-10 border-t border-gray-700 mt-auto">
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