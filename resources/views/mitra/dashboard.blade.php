<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Mitra | SiniKos</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        // --- CUSTOM TAILWIND CONFIG (Diambil dari file Kelola Kos) ---
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'mitra-nav': '#323A5E', 
                        'mitra-bg': '#F3F4F6',
                        'mitra-card-1': '#E0E7FF', 
                        'mitra-card-2': '#DCFCE7', 
                        'mitra-card-3': '#FFEDD5', 
                        'mitra-card-4': '#FEF9C3', 
                        'btn-add': '#3B4062', 
                        'btn-manage': '#67C3D4', 
                        'btn-book': '#0ABF53', 
                        'btn-review': '#D99A08', 
                        'btn-primary': '#3B4062', 
                        'active-menu': '#72C3D3', 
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
        /* Definisi Warna Ikon untuk Statistik */
        .icon-color-1 { color: #3B82F6; } /* Blue for Total Kos */
        .icon-color-2 { color: #10B981; } /* Green for Kamar Tersedia */
        .icon-color-3 { color: #F97316; } /* Orange for Booking Pending */
        .icon-color-4 { color: #F59E0B; } /* Yellow for Rating */
    </style>
</head>
<body class="bg-mitra-bg font-sans text-gray-800 min-h-screen flex flex-col">

    <!-- NAVBAR (Disamakan dengan Kelola Kos) -->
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
                    <a href="{{ route('mitra.dashboard') }}" class="px-5 py-2 bg-active-menu text-mitra-nav rounded-lg font-bold text-sm flex items-center gap-2 shadow-sm">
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
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full flex-grow">
        
        <!-- Welcome Section -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-1">Selamat Datang, {{ $user->name }}!</h2>
            <p class="text-gray-500">Kelola kos-kosan Anda dengan mudah dari dashboard ini</p>
        </div>

        <!-- STATS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            <?php
                // Data Statistik Dinamis
                $stats = [
                    ['icon' => 'fa-store', 'label' => 'Total Kos', 'val' => $totalKos, 'color' => 'icon-color-1', 'bg' => 'bg-blue-50'],
                    ['icon' => 'fa-users', 'label' => 'Total Kamar', 'val' => $totalBedrooms, 'color' => 'icon-color-2', 'bg' => 'bg-green-50'],
                    ['icon' => 'fa-calendar-alt', 'label' => 'Booking Pending', 'val' => $bookingPending, 'color' => 'icon-color-3', 'bg' => 'bg-orange-50'],
                    ['icon' => 'fa-star', 'label' => 'Rating Rata-rata', 'val' => $averageRating > 0 ? number_format($averageRating, 1) : '-', 'color' => 'icon-color-4', 'bg' => 'bg-yellow-50'],
                ];
            ?>
            @foreach($stats as $stat)
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-12 h-12 {{ $stat['bg'] }} {{ $stat['color'] }} rounded-xl flex items-center justify-center text-xl">
                        <i class="fas {{ $stat['icon'] }}"></i>
                    </div>
                    <i class="fas fa-chart-line text-gray-300"></i>
                </div>
                <p class="text-gray-500 text-sm mb-1">{{ $stat['label'] }}</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stat['val'] }}</h3>
            </div>
            @endforeach
        </div>

        <!-- AKSI CEPAT -->
        <h3 class="text-xl font-bold text-gray-700 mb-5">Aksi Cepat</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
            
            {{-- Action 1: Tambah Kos Baru (Link ke Kelola Kos) --}}
            <a href="{{ route('mitra.kelola') }}" class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition cursor-pointer group">
                <div class="h-16 bg-btn-add rounded-xl flex items-center justify-center text-white text-2xl mb-4 group-hover:scale-[1.02] transition">
                    <i class="fas fa-plus"></i>
                </div>
                <h4 class="font-bold text-gray-800 mb-1">Tambah Kos Baru</h4>
                <p class="text-xs text-gray-500">Daftarkan properti kos baru Anda</p>
            </a>

            {{-- Action 2: Kelola Kos --}}
            <a href="{{ route('mitra.kelola') }}" class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition cursor-pointer group">
                <div class="h-16 bg-btn-manage rounded-xl flex items-center justify-center text-white text-2xl mb-4 group-hover:scale-[1.02] transition">
                    <i class="fas fa-store-alt"></i>
                </div>
                <h4 class="font-bold text-gray-800 mb-1">Kelola Kos</h4>
                <p class="text-xs text-gray-500">Atur dan pembaruan data kos Anda</p>
            </a>

            {{-- Action 3: Lihat Booking --}}
            <a href="#" class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition cursor-pointer group">
                <div class="h-16 bg-btn-book rounded-xl flex items-center justify-center text-white text-2xl mb-4 group-hover:scale-[1.02] transition">
                    <i class="far fa-calendar-check"></i>
                </div>
                <h4 class="font-bold text-gray-800 mb-1">Lihat Reservasi</h4>
                <p class="text-xs text-gray-500">Cek reservasi yang masuk</p>
            </a>

            {{-- Action 4: Kelola Penilaian --}}
            <a href="#" class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition cursor-pointer group">
                <div class="h-16 bg-btn-review rounded-xl flex items-center justify-center text-white text-2xl mb-4 group-hover:scale-[1.02] transition">
                    <i class="far fa-star"></i>
                </div>
                <h4 class="font-bold text-gray-800 mb-1">Kelola Penilaian</h4>
                <p class="text-xs text-gray-500">Balas dan kelola penilaian pelanggan</p>
            </a>
        </div>

        <!-- EMPTY STATE / BIG CTA -->
        <div class="bg-gradient-to-b from-cyan-50 to-blue-50 rounded-3xl border border-blue-100 p-12 text-center relative overflow-hidden">
            <div class="relative z-10">
                <div class="w-16 h-16 bg-white/80 backdrop-blur-sm rounded-2xl flex items-center justify-center text-btn-manage text-3xl mx-auto mb-4 shadow-sm">
                    <i class="fas fa-store"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Mulai Daftarkan Kos Anda!</h3>
                <p class="text-gray-500 max-w-xl mx-auto mb-8 text-sm leading-relaxed">
                    Belum ada kos yang terdaftar. Mulai dengan menambahkan kos pertama Anda untuk menerima reservasi dari pelanggan.
                </p>
                <a href="{{ route('mitra.kelola') }}" class="bg-btn-add text-white px-6 py-3 rounded-lg text-sm font-bold hover:bg-opacity-90 transition flex items-center gap-2 mx-auto shadow-lg">
                    <i class="fas fa-plus"></i> Tambah Kos Pertama
                </a>
            </div>
            
            <!-- Dekorasi -->
            <div class="absolute top-0 left-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-30 pointer-events-none"></div>
        </div>

    </main>

</body>
</html>