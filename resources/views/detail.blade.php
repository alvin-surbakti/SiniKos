<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Menggunakan ?? untuk mencegah error jika variabel kosong -->
    <title>{{ $kos->nama_kos ?? 'Detail Kos' }} | SiniKos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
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
        .hero-gradient {
            background: linear-gradient(180deg, #242A42 0%, #3B7E98 60%, #56B4BA 100%);
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        /* Efek transisi modal */
        #imageModal {
            transition: opacity 0.3s ease-in-out;
        }
        /* Style tombol navigasi slide */
        .nav-btn {
            background-color: rgba(255, 255, 255, 0.2);
            transition: all 0.2s;
        }
        .nav-btn:hover {
            background-color: rgba(255, 255, 255, 0.5);
            transform: scale(1.1);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

    {{-- MAP DATABASE FIELDS TO VIEW --}}
    @php
        $kosData = (object) [
            'nama_kos' => $kos->name ?? 'Kos Tidak Ditemukan',
            'alamat' => $kos->location ?? 'Lokasi tidak tersedia',
            'deskripsi' => 'Kos nyaman dengan fasilitas lengkap. Lokasi strategis dan lingkungan aman.',
            'fasilitas' => [],
            'tipe' => 'Campur',
            'harga_per_bulan' => $kos->price ?? 0,
            'jumlah_kamar_tersedia' => $kos->status == 'tersedia' ? $kos->total_bedrooms : 0,
        ];

        if ($kos->has_wifi ?? false) $kosData->fasilitas[] = 'WiFi Unlimited';
        if ($kos->has_laundry ?? false) $kosData->fasilitas[] = 'Laundry';
        $kosData->fasilitas[] = $kos->total_bedrooms . ' Kamar Tidur';
        $kosData->fasilitas[] = $kos->total_bathrooms . ' Kamar Mandi';
        $kosData->fasilitas[] = 'Listrik Termasuk';

        // DATA TAMBAHAN UNTUK FITUR BARU (LOKASI & ULASAN)
        $lokasiTerdekat = [
            ['nama' => 'Terminal Bondowoso', 'jarak' => '3.84 km', 'icon' => 'fa-bus'],
            ['nama' => 'Halte Pasar Blindungan', 'jarak' => '4.46 km', 'icon' => 'fa-train'], 
            ['nama' => 'Alun-Alun Bondowoso', 'jarak' => '1.2 km', 'icon' => 'fa-tree'],
            ['nama' => 'Kampus UNEJ', 'jarak' => '0.5 km', 'icon' => 'fa-graduation-cap'],
        ];

        // Replace $kos with $kosData for view usage
        $kosData->id = $kos->id; // Preserve the ID for form actions
        $kosData->photo1 = $kos->photo1 ?? null;
        $kosData->photo2 = $kos->photo2 ?? null;
        $kosData->photo3 = $kos->photo3 ?? null;
        $kosData->photo4 = $kos->photo4 ?? null;
        $kosData->photo5 = $kos->photo5 ?? null;
        $kos = $kosData;

        // MENGGUNAKAN GAMBAR DARI DATABASE
        // Jika tidak ada foto di database, gunakan gambar default
        $imgUtama = $kos->photo1 ? asset($kos->photo1) : asset('images/kos_utama.jpg');
        $img2 = $kos->photo2 ? asset($kos->photo2) : asset('images/kamar_tidur.jpg');
        $img3 = $kos->photo3 ? asset($kos->photo3) : asset('images/kamar_mandi.jpg');
        $img4 = $kos->photo4 ? asset($kos->photo4) : asset('images/parkiran.jpg');
        $img5 = $kos->photo5 ? asset($kos->photo5) : asset('images/ruang_tamu.jpg');
    @endphp

    <!-- NAVBAR -->
    <nav class="bg-sinikos-dark shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('beranda') }}" class="text-3xl font-extrabold text-white tracking-wide">SiniKos</a>
                </div>

                <!-- Menu -->
                <div class="hidden md:flex space-x-12">
                    <!-- Link Beranda -->
                    <a href="{{ route('beranda') }}" class="text-gray-300 hover:text-white text-base font-medium transition">Beranda</a>
                    <!-- Link Cari Kos -->
                    <a href="{{ route('cari_kos') }}" class="text-white font-bold text-base border-b-2 border-white pb-1">Cari Kos</a>
                    <!-- Link Tentang Kami -->
                    <a href="{{ route('about') }}" class="text-gray-300 hover:text-white text-base font-medium transition">Tentang Kami</a>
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
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero-gradient pt-10 pb-20 text-white">
        <div class="max-w-7xl mx-auto px-4">
            <a href="{{ route('cari_kos') }}" class="inline-flex items-center text-white/80 hover:text-white mb-6 transition">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
            <h1 class="text-4xl font-extrabold mb-2">{{ $kos->nama_kos }}</h1>
            <p class="text-white/90 text-lg flex items-center">
                <i class="fas fa-map-marker-alt mr-2"></i> 
                {{ $kos->alamat }}
            </p>
        </div>
    </section>

    <!-- KONTEN UTAMA -->
    <main class="max-w-7xl mx-auto px-4 pb-12 -mt-10 relative z-10">
        
        <!-- KOLASE FOTO (Sekarang Bisa Diklik!) -->
        <div class="bg-white p-2 rounded-xl shadow-sm mb-8">
            <div class="grid grid-cols-4 grid-rows-2 gap-2 h-[400px] rounded-lg overflow-hidden">
                <!-- Foto Utama (Besar Kiri) -->
                <!-- PERBAIKAN: Menggunakan openGallery(index) agar sesuai dengan JS -->
                <div class="col-span-2 row-span-2 relative group cursor-pointer" onclick="openGallery(0)">
                    <!-- Tambahkan onerror agar jika gambar lokal tidak ketemu, pakai placeholder -->
                    <img src="{{ $imgUtama }}" onerror="this.src='https://placehold.co/800x600/242A42/FFF?text=Foto+Tidak+Ditemukan'" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" alt="Foto Utama">
                    <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition flex items-center justify-center">
                        <i class="fas fa-search-plus text-white opacity-0 group-hover:opacity-100 text-3xl transition duration-300"></i>
                    </div>
                </div>
                <!-- Foto 2 -->
                <div class="relative group cursor-pointer" onclick="openGallery(1)">
                    <img src="{{ $img2 }}" onerror="this.src='https://placehold.co/400x300/56B4BA/FFF?text=Foto+Tidak+Ditemukan'" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" alt="Kamar">
                </div>
                <!-- Foto 3 -->
                <div class="relative group cursor-pointer" onclick="openGallery(2)">
                    <img src="{{ $img3 }}" onerror="this.src='https://placehold.co/400x300/3D4C70/FFF?text=Foto+Tidak+Ditemukan'" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" alt="Kamar Mandi">
                </div>
                <!-- Foto 4 -->
                <div class="relative group cursor-pointer" onclick="openGallery(3)">
                    <img src="{{ $img4 }}" onerror="this.src='https://placehold.co/400x300/gray/FFF?text=Foto+Tidak+Ditemukan'" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" alt="Dapur">
                </div>
                <!-- Foto 5 (Overlay) -->
                <div class="relative group cursor-pointer" onclick="openGallery(4)">
                    <img src="{{ $img5 }}" onerror="this.src='https://placehold.co/400x300/333/FFF?text=Foto+Tidak+Ditemukan'" class="w-full h-full object-cover transition duration-500 group-hover:scale-105" alt="Lainnya">
                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center group-hover:bg-black/40 transition">
                        <span class="text-white font-bold text-lg">+Foto Lainnya</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- KOLOM KIRI (Info Detail) -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Deskripsi -->
                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                    <h2 class="text-2xl font-bold text-sinikos-dark mb-4">Deskripsi</h2>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $kos->deskripsi }}
                    </p>
                </div>

                <!-- Fasilitas -->
                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                    <h2 class="text-2xl font-bold text-sinikos-dark mb-6">Fasilitas</h2>
                    <div class="grid grid-cols-2 gap-y-4 gap-x-8">
                        @foreach($kos->fasilitas as $fasilitas)
                            <div class="flex items-center text-gray-700">
                                <i class="fas fa-check-circle text-green-500 mr-3 text-lg"></i> 
                                <span>{{ $fasilitas }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Peraturan Kos -->
                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                    <h2 class="text-2xl font-bold text-sinikos-dark mb-6">Peraturan Kos</h2>
                    <ul class="space-y-4">
                        <li class="flex items-start text-gray-700">
                            <i class="fas fa-times-circle text-red-500 mt-1 mr-3 text-lg"></i>
                            <span>Dilarang membawa lawan jenis ke dalam kamar.</span>
                        </li>
                        <li class="flex items-start text-gray-700">
                            <i class="fas fa-times-circle text-red-500 mt-1 mr-3 text-lg"></i>
                            <span>Tamu maksimal berkunjung sampai jam 22.00 WIB.</span>
                        </li>
                        <li class="flex items-start text-gray-700">
                            <i class="fas fa-exclamation-circle text-orange-500 mt-1 mr-3 text-lg"></i>
                            <span>Kebersihan fasilitas bersama dijaga bersama.</span>
                        </li>
                    </ul>
                </div>

                <!-- LOKASI & AREA SEKITAR (FITUR BARU) -->
                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                    <h2 class="text-2xl font-bold text-sinikos-dark mb-6">Lokasi & Area Sekitar</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Peta (Kiri) -->
                        <div class="md:col-span-2">
                            <div class="w-full h-64 bg-gray-200 rounded-xl overflow-hidden border border-gray-200 relative">
                                <iframe 
                                    width="100%" 
                                    height="100%" 
                                    frameborder="0" 
                                    style="border:0" 
                                    src="https://www.google.com/maps?q={{ urlencode($kos->alamat ?? 'Bondowoso') }}&output=embed" 
                                    allowfullscreen>
                                </iframe>
                            </div>
                            <div class="mt-2">
                                <p class="text-gray-600 text-sm mb-1"><i class="fas fa-map-pin mr-1"></i> {{ $kos->alamat }}</p>
                            </div>
                        </div>

                        <!-- Daftar Lokasi Terdekat (Kanan) -->
                        <div class="md:col-span-1">
                            <div class="flex items-center justify-between mb-4 border-b pb-2">
                                <h3 class="font-semibold text-gray-700">Lokasi Populer</h3>
                            </div>
                            <ul class="space-y-4">
                                @foreach($lokasiTerdekat as $lokasi)
                                <li class="flex items-center justify-between group">
                                    <div class="flex items-center text-gray-600">
                                        <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center mr-3 text-sinikos-dark group-hover:bg-sinikos-teal group-hover:text-white transition">
                                            <i class="fas {{ $lokasi['icon'] }} text-xs"></i>
                                        </div>
                                        <span class="text-sm font-medium line-clamp-1">{{ $lokasi['nama'] }}</span>
                                    </div>
                                    <span class="text-xs font-bold text-gray-400">{{ $lokasi['jarak'] }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- RATING & ULASAN (FITUR BARU) -->
                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-sinikos-dark">Rating & Ulasan</h2>
                        @auth
                            <button onclick="openReviewModal()" class="bg-sinikos-dark text-white text-sm px-4 py-2 rounded-lg font-medium hover:bg-opacity-90 transition">
                                <i class="fas fa-pen mr-2"></i> Tulis Ulasan
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="bg-sinikos-dark text-white text-sm px-4 py-2 rounded-lg font-medium hover:bg-opacity-90 transition">
                                <i class="fas fa-sign-in-alt mr-2"></i> Masuk untuk Ulasan
                            </a>
                        @endauth
                    </div>

                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Ringkasan Rating -->
                    <div class="bg-blue-50/50 p-6 rounded-xl mb-8 flex items-center gap-6 flex-wrap">
                        <div class="text-center border-r border-gray-200 pr-6 mr-6">
                            <div class="text-5xl font-extrabold text-sinikos-dark">{{ number_format($averageRating, 1) }}</div>
                            <div class="text-yellow-400 text-sm my-1">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($averageRating))
                                        <i class="fas fa-star"></i>
                                    @elseif($i - 0.5 <= $averageRating)
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </div>
                            <div class="text-xs text-gray-500">({{ $totalReviews }} ulasan)</div>
                        </div>
                        <div class="flex-1 min-w-[200px] space-y-2">
                            @for($i = 5; $i >= 1; $i--)
                            <div class="flex items-center gap-3 text-xs">
                                <span class="w-3 text-gray-600 font-bold">{{ $i }}</span>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-yellow-400 h-2 rounded-full" style="width: {{ $ratingDistribution[$i]['percentage'] }}%"></div>
                                </div>
                                <span class="text-gray-500 text-xs w-8">{{ $ratingDistribution[$i]['count'] }}</span>
                            </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Daftar Review -->
                    <div class="space-y-6">
                        @forelse($reviews as $review)
                        <div class="border-b border-gray-100 pb-6 last:border-0 last:pb-0">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-500 flex items-center justify-center font-bold text-sm">
                                        {{ substr($review->user->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800 text-sm">{{ $review->user->name }}</h4>
                                        <div class="text-yellow-400 text-xs">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    <i class="fas fa-star"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                                <span class="text-xs text-gray-400">{{ $review->created_at->format('d F Y') }}</span>
                            </div>
                            <p class="text-gray-600 text-sm leading-relaxed pl-14">
                                {{ $review->comment }}
                            </p>
                        </div>
                        @empty
                        <p class="text-gray-500 text-sm">Belum ada ulasan untuk kos ini.</p>
                        @endforelse
                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN (Booking Card) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 sticky top-24">
                    
                    @php
                        $badgeColor = match($kos->tipe) {
                            'Putra' => 'bg-blue-100 text-blue-800',
                            'Putri' => 'bg-pink-100 text-pink-800',
                            default => 'bg-gray-100 text-gray-800',
                        };
                    @endphp
                    <span class="inline-block px-4 py-1 {{ $badgeColor }} rounded-full text-xs font-bold uppercase tracking-wider mb-6">
                        {{ $kos->tipe }}
                    </span>

                    <span class="block text-sm text-gray-500 font-medium mb-1">Harga Sewa</span>
                    <div class="flex items-end gap-1 mb-8">
                        <h3 class="text-4xl font-extrabold text-sinikos-dark">
                            Rp {{ number_format($kos->harga_per_bulan, 0, ',', '.') }}
                        </h3>
                        <span class="text-gray-500 mb-1 font-medium">/bln</span>
                    </div>

                    <div class="flex justify-between items-center mb-8 pb-4 border-b border-gray-100">
                        <span class="text-gray-600">Kamar Tersedia</span>
                        <span class="font-bold text-sinikos-teal">{{ $kos->jumlah_kamar_tersedia }} kamar</span>
                    </div>

                    <a href="https://wa.me/6281239642628?text=Halo%20saya%20tertarik%20dengan%20{{ urlencode($kos->nama_kos) }}" target="_blank" class="w-full bg-sinikos-dark hover:bg-opacity-90 text-white font-bold py-4 rounded-xl transition flex items-center justify-center gap-3 shadow-lg group">
                        <i class="fab fa-whatsapp text-2xl group-hover:scale-110 transition"></i> 
                        Hubungi Pemilik Kos
                    </a>

                    <p class="text-xs text-center text-gray-400 mt-4 leading-relaxed">
                        Anda akan diarahkan ke WhatsApp pemilik kos untuk negosiasi dan pembayaran.
                    </p>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-sinikos-dark text-white py-10 mt-12 border-t border-gray-700">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h3 class="text-2xl font-extrabold mb-4">SiniKos</h3>
            <p class="text-sm text-gray-400">© 2025 SiniKos. Semua hak dilindungi.</p>
        </div>
    </footer>

    <!-- MODAL (Lightbox) dengan Navigasi Slide -->
    <div id="imageModal" class="fixed inset-0 z-[100] bg-black/95 hidden flex items-center justify-center opacity-0 transition-opacity duration-300">

        <!-- Tombol Close (X) -->
        <button class="absolute top-6 right-6 text-white text-5xl hover:text-gray-300 transition z-50 focus:outline-none" onclick="closeModal()">
            &times;
        </button>

        <!-- Tombol Previous (<) -->
        <button class="nav-btn absolute left-4 md:left-10 text-white text-4xl p-3 rounded-full z-50 focus:outline-none" onclick="prevImage()">
            <i class="fas fa-chevron-left"></i>
        </button>

        <!-- Wadah Gambar -->
        <div class="relative max-w-5xl max-h-[85vh] w-full flex justify-center p-4">
            <img id="modalImage" src="" class="max-w-full max-h-[85vh] rounded-lg shadow-2xl object-contain transition-transform duration-300 scale-95">
        </div>

        <!-- Tombol Next (>) -->
        <button class="nav-btn absolute right-4 md:right-10 text-white text-4xl p-3 rounded-full z-50 focus:outline-none" onclick="nextImage()">
            <i class="fas fa-chevron-right"></i>
        </button>

        <!-- Indikator Halaman (Opsional) -->
        <div class="absolute bottom-6 text-white text-sm bg-black/50 px-4 py-1 rounded-full">
            <span id="currentIndex">1</span> / <span id="totalIndex">5</span>
        </div>
    </div>

    <!-- MODAL REVIEW FORM -->
    <div id="reviewModal" class="fixed inset-0 z-[110] bg-black/50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-sinikos-dark">Tulis Ulasan</h3>
                    <button onclick="closeReviewModal()" class="text-gray-400 hover:text-gray-600 text-2xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form action="{{ route('kos.review.store', $kos->id ?? 0) }}" method="POST" id="reviewForm">
                    @csrf

                    <!-- Rating Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Beri Rating</label>
                        <div class="flex gap-2">
                            @for($i = 1; $i <= 5; $i++)
                            <input type="radio" id="rating-{{ $i }}" name="rating" value="{{ $i }}" class="hidden peer" required>
                            <label for="rating-{{ $i }}" class="cursor-pointer text-2xl text-gray-300 hover:text-yellow-400 peer-checked:text-yellow-400 transition">
                                <i class="far fa-star"></i>
                            </label>
                            @endfor
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Pilih rating dari 1 sampai 5 bintang</p>
                    </div>

                    <!-- Comment -->
                    <div class="mb-6">
                        <label for="comment" class="block text-sm font-semibold text-gray-700 mb-2">Ulasan Anda</label>
                        <textarea
                            name="comment"
                            id="comment"
                            rows="4"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-sinikos-teal focus:border-transparent resize-none"
                            placeholder="Bagikan pengalaman Anda tentang kos ini..."
                            maxlength="1000"
                            required
                        ></textarea>
                        <p class="text-xs text-gray-500 mt-1">Maksimal 1000 karakter</p>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-3">
                        <button type="button" onclick="closeReviewModal()" class="flex-1 bg-gray-200 text-gray-700 font-semibold py-3 rounded-xl hover:bg-gray-300 transition">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 bg-sinikos-dark text-white font-semibold py-3 rounded-xl hover:bg-opacity-90 transition">
                            <i class="fas fa-paper-plane mr-2"></i> Kirim Ulasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        // 1. Simpan semua URL gambar ke dalam Array JavaScript
        const galleryImages = [
            "{{ $imgUtama }}",
            "{{ $img2 }}",
            "{{ $img3 }}",
            "{{ $img4 }}",
            "{{ $img5 }}"
        ];

        let currentImageIndex = 0;

        // Buka Modal pada index tertentu
        function openGallery(index) {
            currentImageIndex = index;
            updateModalImage();
            
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('modalImage');
            
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                img.classList.remove('scale-95');
                img.classList.add('scale-100');
            }, 10);
        }

        // Update gambar berdasarkan index saat ini
        function updateModalImage() {
            const img = document.getElementById('modalImage');
            const counterCurrent = document.getElementById('currentIndex');
            const counterTotal = document.getElementById('totalIndex');

            // Set src gambar
            img.src = galleryImages[currentImageIndex];
            
            // Update Text Counter (1/5, 2/5, dst)
            counterCurrent.innerText = currentImageIndex + 1;
            counterTotal.innerText = galleryImages.length;
        }

        // Fungsi Next (Geser Kanan)
        function nextImage() {
            currentImageIndex++;
            // Jika sudah di foto terakhir, balik ke awal (looping)
            if (currentImageIndex >= galleryImages.length) {
                currentImageIndex = 0;
            }
            updateModalImage();
        }

        // Fungsi Prev (Geser Kiri)
        function prevImage() {
            currentImageIndex--;
            // Jika di foto pertama, lompat ke foto terakhir
            if (currentImageIndex < 0) {
                currentImageIndex = galleryImages.length - 1;
            }
            updateModalImage();
        }

        // Tutup Modal
        function closeModal() {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('modalImage');
            
            modal.classList.add('opacity-0');
            img.classList.remove('scale-100');
            img.classList.add('scale-95');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                img.src = ''; 
            }, 300);
        }
        
        // Kontrol Keyboard (Panah Kiri/Kanan & ESC)
        document.addEventListener('keydown', function(event) {
            const modal = document.getElementById('imageModal');
            if (!modal.classList.contains('hidden')) {
                if (event.key === "Escape") closeModal();
                if (event.key === "ArrowRight") nextImage();
                if (event.key === "ArrowLeft") prevImage();
            }
        });

        // Review Modal Functions
        function openReviewModal() {
            const modal = document.getElementById('reviewModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeReviewModal() {
            const modal = document.getElementById('reviewModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        // Star Rating Interaction
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('input[name="rating"]');
            stars.forEach((star, index) => {
                star.addEventListener('change', function() {
                    // Update visual feedback for stars
                    const labels = document.querySelectorAll('label[for^="rating-"]');
                    labels.forEach((label, labelIndex) => {
                        const icon = label.querySelector('i');
                        if (labelIndex <= index) {
                            icon.className = 'fas fa-star';
                        } else {
                            icon.className = 'far fa-star';
                        }
                    });
                });
            });
        });

        // Close modal when clicking outside
        document.getElementById('reviewModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeReviewModal();
            }
        });
    </script>

</body>
</html>