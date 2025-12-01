<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kos | SiniKos Mitra</title>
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
        /* Pastikan elemen di BODY memiliki background default */
        body {
            background-color: #F3F4F6;
        }
        /* Style untuk ikon di Navbar */
        .text-active-menu {
            color: #72C3D3;
        }
        /* Style untuk gambar placeholder/simulasi */
        .kos-image {
            background-image: url('https://placehold.co/600x400/E5E7EB/4B5563?text=FOTO+KOS');
            background-size: cover;
            background-position: center;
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
                        <p class="text-[10px] text-gray-300">Dashboard Pemilik Kos</p>
                    </div>
                </div>

                <!-- Menu Tengah -->
                <div class="hidden md:flex items-center gap-1 bg-white/5 p-1 rounded-lg">
                    <a href="{{ route('mitra.dashboard') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                    <!-- Menu Aktif: KELOLA KOS -->
                    <a href="{{ route('mitra.kelola') }}" class="px-5 py-2 bg-active-menu text-mitra-nav rounded-lg font-bold text-sm flex items-center gap-2 shadow-sm">
                        <i class="fas fa-home"></i> Kelola Kos
                    </a>
                    <a href="{{ route('mitra.booking') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="far fa-calendar-check"></i> Booking Masuk
                    </a>
                    <a href="{{ route('mitra.profile') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="far fa-star"></i> Review
                    </a>
                </div>

                <!-- User & Logout -->
                <div class="flex items-center gap-4">
                    <!-- Link ke Profil Mitra -->
                    <a href="{{ route('mitra.profile_mitra') }}" class="cursor-pointer hover:text-cyan-400 transition flex items-center gap-2 font-semibold text-sm">
                        <i class="far fa-user"></i> 
                        <span>Budi Santoso</span>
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
        
        <!-- Header Halaman -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-bold text-mitra-nav mb-1">Kelola Kos Saya</h2>
                <p class="text-gray-500">Atur dan kelola properti kos Anda</p>
            </div>
            <!-- Tombol Tambah Kos di kanan atas -->
            <a href="{{ route('mitra.tambah_kos') }}" class="bg-btn-primary hover:bg-opacity-90 text-white px-6 py-2.5 rounded-lg font-bold text-sm shadow-md transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Kos
            </a>
        </div>

        <!-- LIST KOS (Menggantikan Empty State) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <?php 
                // Data SIMULASI untuk 3 Kos
                $kosList = [
                    [
                        'id' => 1,
                        'name' => 'Kos Pak Herman',
                        'type' => 'Putra',
                        'location' => 'Jl. Raya Situbondo, Blindungan',
                        'price' => '350/bln',
                        'available_rooms' => 4,
                        'image' => 'https://placehold.co/600x400/D1D5DB/1F2937?text=FOTO+SIMULASI',
                    ],
                    [
                        'id' => 2,
                        'name' => 'Kos Melati Residence',
                        'type' => 'Putri',
                        'location' => 'Jl. Diponegoro No. 150, Kota',
                        'price' => '450/bln',
                        'available_rooms' => 2,
                        'image' => 'https://placehold.co/600x400/D1D5DB/1F2937?text=FOTO+SIMULASI',
                    ],
                    [
                        'id' => 3,
                        'name' => 'Home Stay Sempana',
                        'type' => 'Campur',
                        'location' => 'Dekat Kampus 3, Bondowoso',
                        'price' => '700/bln',
                        'available_rooms' => 8,
                        'image' => 'https://placehold.co/600x400/D1D5DB/1F2937?text=FOTO+SIMULASI',
                    ],
                ];
            ?>
            
            @foreach($kosList as $kos)
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="relative h-48 kos-image" style="background-image: url('{{ $kos['image'] }}');">
                    <!-- Badge Tipe Kos -->
                    <span class="absolute top-3 right-3 bg-white text-mitra-nav text-xs font-bold px-3 py-1 rounded-full shadow-md">
                        {{ $kos['type'] }}
                    </span>
                </div>
                
                <div class="p-4">
                    <h3 class="text-xl font-bold text-gray-800 mb-2 truncate">{{ $kos['name'] }}</h3>
                    
                    <div class="space-y-1 text-sm text-gray-600">
                        <!-- Lokasi -->
                        <p class="flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-cyan-500"></i> {{ $kos['location'] }}
                        </p>
                        <!-- Harga -->
                        <p class="flex items-center gap-2">
                            <i class="fas fa-rupiah-sign text-green-500"></i> Rp {{ $kos['price'] }}
                        </p>
                        <!-- Kamar Tersedia -->
                        <p class="flex items-center gap-2">
                            <i class="fas fa-bed text-blue-500"></i> {{ $kos['available_rooms'] }} kamar tersedia
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3 mt-4">
                        <a href="{{ route('mitra.kos.edit', ['id' => $kos['id']]) }}" class="flex-1 bg-btn-manage hover:bg-opacity-90 text-white font-bold py-2 rounded-lg transition flex items-center justify-center gap-2 text-sm shadow-md">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button onclick="confirmDelete('{{ $kos['name'] }}')" class="flex-1 bg-red-500 hover:bg-red-600 text-white font-bold py-2 rounded-lg transition flex items-center justify-center gap-2 text-sm shadow-md">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
            
        </div>
        <!-- END LIST KOS -->

    </main>
    
    <!-- Script untuk konfirmasi Hapus (Menggantikan alert) -->
    <script>
        function confirmDelete(kosName) {
            // Anda harus menggunakan modal UI khusus di sini, tapi untuk simulasi, kita pakai alert.
            // Karena Gemini melarang alert(), kita ganti dengan console.log dan notifikasi simulasi.
            console.log(`Konfirmasi hapus kos: ${kosName}`);
            const deleteMessage = document.createElement('div');
            deleteMessage.className = 'fixed top-4 right-4 bg-red-600 text-white p-4 rounded-lg shadow-xl z-50 transition-all duration-300';
            deleteMessage.innerHTML = `<i class="fas fa-trash mr-2"></i> ${kosName} akan dihapus (Simulasi konfirmasi).`;
            document.body.appendChild(deleteMessage);
            setTimeout(() => {
                deleteMessage.remove();
            }, 3000);
        }
    </script>
</body>
</html>