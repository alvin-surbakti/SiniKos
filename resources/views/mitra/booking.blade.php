<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Masuk | SiniKos Mitra</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'mitra-nav': '#323A5E', 
                        'mitra-bg': '#F3F4F6',
                        'mitra-dark': '#242A42',
                        'status-wait': '#F97316',
                        'status-ok': '#10B981',
                        'status-no': '#EF4444',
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

    <style>
        body {
            background-color: #F3F4F6;
        }
        .text-active-menu {
            color: #72C3D3;
        }
    </style>
</head>
<body class="bg-mitra-bg font-sans text-gray-800 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-mitra-nav text-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="bg-white/10 p-2 rounded-lg">
                        <i class="fas fa-home text-xl text-active-menu"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold leading-none">SiniKos Mitra</h1>
                        <p class="text-[10px] text-gray-300">Dasbor Pemilik Kos</p>
                    </div>
                </div>

                <div class="hidden md:flex items-center gap-1 bg-white/5 p-1 rounded-lg">
                    <a href="{{ route('mitra.dashboard') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="fas fa-chart-pie"></i> Dasbor
                    </a>
                    <a href="{{ route('mitra.kelola') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="fas fa-home"></i> Kelola Kos
                    </a>
                    <a href="{{ route('mitra.booking') }}" class="px-5 py-2 bg-active-menu text-mitra-nav rounded-lg font-bold text-sm flex items-center gap-2 shadow-sm">
                        <i class="far fa-calendar-check"></i> Reservasi Masuk
                    </a>
                    <a href="{{ route('mitra.review') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="far fa-star"></i> Penilaian
                    </a>
                </div>

                <div class="flex items-center gap-4">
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

        <div class="mb-8">
            <h2 class="text-3xl font-bold text-mitra-nav mb-1">Riwayat Pemesanan</h2>
            <p class="text-gray-500">Kelola reservasi yang masuk untuk kos Anda</p>
        </div>

        <!-- STATISTIK -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wide mb-1">Total Reservasi</p>
                <h3 class="text-3xl font-extrabold text-gray-800">2</h3>
            </div>
            <div class="bg-white p-6 rounded-2xl border-l-4 border-status-wait shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wide mb-1">Menunggu</p>
                <h3 class="text-3xl font-extrabold text-status-wait">1</h3>
            </div>
            <div class="bg-white p-6 rounded-2xl border-l-4 border-status-ok shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wide mb-1">Dikonfirmasi</p>
                <h3 class="text-3xl font-extrabold text-status-ok">1</h3>
            </div>
            <div class="bg-white p-6 rounded-2xl border-l-4 border-status-no shadow-sm">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-wide mb-1">Ditolak</p>
                <h3 class="text-3xl font-extrabold text-status-no">0</h3>
            </div>
        </div>

        <!-- TAB FILTER -->
        <div class="flex space-x-1 bg-gray-200 p-1 rounded-xl mb-8 max-w-3xl">
            <button class="flex-1 py-2 px-4 rounded-lg bg-white text-mitra-nav font-bold shadow-sm transition">Semua</button>
            <button class="flex-1 py-2 px-4 rounded-lg text-gray-600 hover:bg-white/50 font-medium transition">Menunggu</button>
            <button class="flex-1 py-2 px-4 rounded-lg text-gray-600 hover:bg-white/50 font-medium transition">Dikonfirmasi</button>
            <button class="flex-1 py-2 px-4 rounded-lg text-gray-600 hover:bg-white/50 font-medium transition">Ditolak</button>
        </div>

        <!-- LIST BOOKING -->
        <div class="space-y-6">

            <!-- ITEM 1 -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <h3 class="text-lg font-bold text-gray-800">Kos Pak Herman</h3>
                            <span class="bg-orange-100 text-orange-600 text-xs px-2.5 py-0.5 rounded-full font-bold">Menunggu</span>
                        </div>
                        <p class="text-xs text-gray-400">Reservasi ID: #BOOK-8829 • Tanggal Reservasi: 20/11/2025</p>
                    </div>
                </div>
                
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">

                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-1 text-gray-400"><i class="far fa-user"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Nama Penyewa</p>
                                <p class="font-bold text-gray-800">Andi Pratama</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 text-gray-400"><i class="far fa-envelope"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Email</p>
                                <p class="font-bold text-gray-800">andi@example.com</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 text-gray-400"><i class="fas fa-phone-alt"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Nomor HP</p>
                                <p class="font-bold text-gray-800">081234567890</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-1 text-gray-400"><i class="far fa-calendar-alt"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Tanggal Pemesanan</p>
                                <p class="font-bold text-gray-800">1 Desember 2025</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 text-gray-400"><i class="far fa-clock"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Durasi Sewa</p>
                                <p class="font-bold text-gray-800">6 Bulan</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 text-gray-400"><i class="fas fa-money-bill-wave"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Total Biaya</p>
                                <p class="font-bold text-mitra-nav text-lg">Rp 9.000.000</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100 flex flex-col sm:flex-row gap-3">
                    <button class="flex-1 bg-status-ok hover:bg-green-600 text-white py-3 rounded-xl font-bold transition flex items-center justify-center gap-2">
                        <i class="fas fa-check"></i> Konfirmasi Reservasi
                    </button>
                    <button class="flex-1 bg-status-no hover:bg-red-600 text-white py-3 rounded-xl font-bold transition flex items-center justify-center gap-2">
                        <i class="fas fa-times"></i> Tolak
                    </button>
                </div>
            </div>

            <!-- ITEM 2 -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden opacity-80 hover:opacity-100 transition">
                <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <h3 class="text-lg font-bold text-gray-800">Kos Pak Herman</h3>
                            <span class="bg-green-100 text-green-600 text-xs px-2.5 py-0.5 rounded-full font-bold">Dikonfirmasi</span>
                        </div>
                        <p class="text-xs text-gray-400">Reservasi ID: #BOOK-8830 • Tanggal Reservasi: 18/11/2025</p>
                    </div>
                </div>
                
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-1 text-gray-400"><i class="far fa-user"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Nama Penyewa</p>
                                <p class="font-bold text-gray-800">Hasan</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 text-gray-400"><i class="far fa-envelope"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Email</p>
                                <p class="font-bold text-gray-800">hasan@example.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-1 text-gray-400"><i class="far fa-calendar-alt"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Tanggal Pemesanan</p>
                                <p class="font-bold text-gray-800">25 Nov 2025</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-1 text-gray-400"><i class="fas fa-money-bill-wave"></i></div>
                            <div>
                                <p class="text-sm text-gray-500">Total Biaya</p>
                                <p class="font-bold text-gray-800">Rp 4.500.000</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </main>

</body>
</html>
