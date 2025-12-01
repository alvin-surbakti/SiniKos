<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Review | SiniKos Mitra</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        // --- CUSTOM TAILWIND CONFIG (Disamakan dengan Dashboard) ---
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'mitra-nav': '#323A5E', 
                        'mitra-bg': '#F3F4F6',
                        'mitra-dark': '#242A42',
                        'status-wait': '#F97316', /* Orange Belum Dibalas */
                        'status-ok': '#10B981',   /* Hijau Sudah Dibalas */
                        'active-menu': '#72C3D3',
                        'btn-reply': '#84D1D9',   /* Warna Tombol Balas (Cyan Muda) */
                        'btn-primary': '#3B4062',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <!-- END CUSTOM TAILWIND CONFIG -->
    <style>
        /* Pastikan elemen di BODY memiliki background default */
        body {
            background-color: #F3F4F6;
        }
        /* Style untuk ikon di Navbar */
        .text-active-menu {
            color: #72C3D3;
        }
    </style>
</head>
<body class="bg-mitra-bg font-sans text-gray-800 min-h-screen flex flex-col">

    <!-- NAVBAR (Disamakan dengan Dashboard/Kelola Kos) -->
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
                    <a href="{{ route('mitra.dashboard') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="fas fa-chart-pie"></i> Dasbor
                    </a>
                    <a href="{{ route('mitra.kelola') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="fas fa-home"></i> Kelola Kos
                    </a>
                    <a href="{{ route('mitra.booking') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="far fa-calendar-check"></i> Reservasi Masuk
                    </a>
                    <!-- Menu Aktif: REVIEW -->
                    <a href="{{ route('mitra.review') }}" class="px-5 py-2 bg-active-menu text-mitra-nav rounded-lg font-bold text-sm flex items-center gap-2 shadow-sm">
                        <i class="far fa-star"></i> Penilaian
                    </a>
                </div>

                <!-- User & Logout -->
                <div class="flex items-center gap-4">
                    <!-- Link ke Profil Mitra -->
                    <a href="{{ route('mitra.profile_mitra') }}" class="cursor-pointer hover:text-cyan-400 transition flex items-center gap-2 font-semibold text-sm">
                        <i class="far fa-user"></i>
                        <span>{{ Auth::user()->name }}</span>
                    </a>
                    
                    <a href="{{ route('mitra.login') }}" class="bg-red-500 hover:bg-red-600 text-white px-4 py-1.5 rounded-md text-sm font-bold transition flex items-center gap-2 shadow-sm">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full flex-grow">
        
        <!-- Header Halaman -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-mitra-nav mb-1">Kelola Penilaian</h2>
            <p class="text-gray-500">Lihat dan balas penilaian dari pelanggan Anda</p>
        </div>

        <!-- STATS REVIEW -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Total Review -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wide mb-1">Total Penilaian</p>
                <h3 class="text-3xl font-extrabold text-gray-800">3</h3>
            </div>
            <!-- Rating Rata-rata -->
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wide mb-1">Nilai Rata-rata</p>
                <h3 class="text-3xl font-extrabold text-yellow-500 flex items-center gap-2">
                    4.7 <i class="fas fa-star text-2xl"></i>
                </h3>
            </div>
            <!-- Sudah Dibalas -->
            <div class="bg-white p-6 rounded-2xl border-l-4 border-status-ok shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wide mb-1">Sudah Dibalas</p>
                <h3 class="text-3xl font-extrabold text-status-ok">1</h3>
            </div>
            <!-- Belum Dibalas -->
            <div class="bg-white p-6 rounded-2xl border-l-4 border-status-wait shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wide mb-1">Belum Dibalas</p>
                <h3 class="text-3xl font-extrabold text-status-wait">2</h3>
            </div>
        </div>

        <!-- LIST REVIEW -->
        <div class="space-y-6">

            <!-- REVIEW 1: Belum Dibalas -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-2">
                    <div class="flex items-center gap-3">
                        <h3 class="text-lg font-bold text-gray-800">Kos Pak Herman</h3>
                        <span class="bg-orange-100 text-orange-600 text-xs px-2.5 py-0.5 rounded-full font-bold">Belum Dibalas</span>
                    </div>
                    <span class="text-xs text-gray-400">Andi Pratama • 15/11/2025</span>
                </div>
                
                <!-- Bintang -->
                <div class="flex text-yellow-400 mb-3 text-sm">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>

                <p class="text-gray-600 text-sm leading-relaxed mb-6">
                    Kos yang sangat nyaman dan bersih! Pemilik sangat ramah dan responsif. Fasilitas lengkap sesuai deskripsi. Highly recommended!
                </p>

                <!-- Tombol Balas (Full Width) -->
                <button class="w-full bg-btn-reply text-white font-bold py-3 rounded-xl hover:opacity-90 transition flex items-center justify-center gap-2">
                    <i class="far fa-comment-dots"></i> Balas Penilaian
                </button>
            </div>

            <!-- REVIEW 2: Sudah Dibalas -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-2">
                    <div class="flex items-center gap-3">
                        <h3 class="text-lg font-bold text-gray-800">Kos Pak Herman</h3>
                        <!-- Tidak ada badge 'Belum Dibalas' karena sudah dibalas -->
                    </div>
                    <span class="text-xs text-gray-400">Egi Bustomi • 10/11/2025</span>
                </div>
                
                <div class="flex text-yellow-400 mb-3 text-sm">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                </div>

                <p class="text-gray-600 text-sm leading-relaxed mb-6">
                    Lokasi strategis, dekat dengan kampus dan tempat makan. WiFi kencang. Cuma AC nya agak kurang dingin.
                </p>

                <!-- Kotak Balasan -->
                <div class="bg-cyan-50 border-l-4 border-cyan-400 p-4 rounded-r-lg">
                    <div class="flex items-center gap-2 mb-1 text-xs text-gray-500">
                        <i class="far fa-comment"></i> Balasan Pemilik • 11/11/2025
                    </div>
                    <p class="text-sm text-gray-700 italic">
                        "Terima kasih atas penilaiannya! Untuk AC akan segera kami service. Jangan ragu untuk menghubungi kami jika ada kendala."
                    </p>
                </div>
            </div>

            <!-- REVIEW 3: Belum Dibalas -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-2">
                    <div class="flex items-center gap-3">
                        <h3 class="text-lg font-bold text-gray-800">Kos Pak Herman</h3>
                        <span class="bg-orange-100 text-orange-600 text-xs px-2.5 py-0.5 rounded-full font-bold">Belum Dibalas</span>
                    </div>
                    <span class="text-xs text-gray-400">Tomi Jeri • 08/11/2025</span>
                </div>
                
                <div class="flex text-yellow-400 mb-3 text-sm">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>

                <p class="text-gray-600 text-sm leading-relaxed mb-6">
                    Pelayanan bagus, kamar luas dan bersih. Parkir aman. Worth it dengan harganya!
                </p>

                <button class="w-full bg-btn-reply text-white font-bold py-3 rounded-xl hover:opacity-90 transition flex items-center justify-center gap-2">
                    <i class="far fa-comment-dots"></i> Balas Penilaian
                </button>
            </div>

        </div>

    </main>

</body>
</html>