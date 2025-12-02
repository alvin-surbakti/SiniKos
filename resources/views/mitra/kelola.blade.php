<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kos | SiniKos</title>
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
<body class="bg-mitra-bg font-sans text-gray-800 min-h-screen flex flex-col">

    <!-- NAVBAR (Disamakan dengan Dashboard) -->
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
                    <a href="{{ route('mitra.dashboard') }}" class="px-5 py-2 text-gray-300 hover:text-white hover:bg-white/5 rounded-lg text-sm font-medium flex items-center gap-2 transition">
                        <i class="fas fa-chart-pie"></i> Dasbor
                    </a>
                    <a href="{{ route('mitra.kelola') }}" class="px-5 py-2 bg-active-menu text-mitra-nav rounded-lg font-bold text-sm flex items-center gap-2 shadow-sm">
                        <i class="fas fa-home"></i> Kelola Kos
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
    <!-- Header -->
    <section class="hero-gradient pt-20 pb-16 text-center">
        <div class="max-w-4xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 drop-shadow-sm">
                Kelola Kos Anda
            </h1>
            <p class="text-white/90 text-lg mb-10 font-medium">
                Tambah, edit, atau hapus kos yang Anda kelola
            </p>

            <!-- Button Tambah Kos -->
            <button onclick="openModal()" class="bg-sinikos-btn text-white px-8 py-3 rounded-lg font-bold hover:bg-opacity-90 transition shadow-md">
                Tambah Kos Baru
            </button>
        </div>
    </section>

    <!-- Success Message -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Daftar Kos Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16 mt-8 flex-grow">

        <!-- Grid Layout (4 Kolom di Desktop) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            @forelse($kos as $item)
            <div class="kos-card group">
                <!-- Image -->
                <div class="relative h-56 overflow-hidden">
                    <img src="{{ asset($item->image_url) }}" onerror="this.src='https://placehold.co/400x300/242A42/FFF?text={{ urlencode($item->name) }}'" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <span class="absolute top-4 right-4 bg-blue-100 text-blue-800 px-3 py-1 rounded-md text-xs font-bold shadow-sm uppercase tracking-wider">
                        {{ $item->status == 'tersedia' ? 'Tersedia' : 'Penuh' }}
                    </span>
                </div>

                <!-- Content -->
                <div class="p-5 flex-grow flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-sinikos-dark text-lg mb-1 group-hover:text-teal-600 transition-colors line-clamp-1">
                            {{ $item->name }}
                        </h3>

                        <!-- Rating & Sisa Kamar (BARU) -->
                        <div class="flex justify-between items-center mb-3">
                            <div class="flex items-center text-xs font-medium text-gray-600">
                                <i class="fas fa-star star-active mr-1"></i> 4.5
                            </div>
                            <div class="text-xs font-bold {{ $item->status == 'tersedia' ? 'text-green-600 bg-green-50' : 'text-red-500 bg-red-50' }} px-2 py-1 rounded-full">
                                {{ $item->status == 'tersedia' ? 'Tersedia' : 'Penuh' }}
                            </div>
                        </div>

                        <p class="text-sm text-gray-500 flex items-start mb-4">
                            <i class="fas fa-map-marker-alt mt-1 mr-2 text-teal-500"></i>
                            <span class="line-clamp-1">{{ $item->location }}</span>
                        </p>

                        <!-- Fasilitas -->
                        <div class="flex flex-wrap gap-2 mb-4">
                            @if($item->has_wifi)
                                <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">WiFi</span>
                            @endif
                            @if($item->has_laundry)
                                <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">Laundry</span>
                            @endif
                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">{{ $item->total_bedrooms }} Kamar</span>
                            <span class="text-xs bg-gray-50 text-gray-600 px-2 py-1 rounded border border-gray-100">{{ $item->total_bathrooms }} Kamar Mandi</span>
                        </div>
                    </div>

                    <!-- Footer Card -->
                    <div class="pt-4 border-t border-gray-100 flex justify-between items-end">
                        <div class="flex flex-col">
                            <span class="block text-xs text-gray-400 font-medium">Harga per bulan</span>
                            <span class="text-lg font-bold text-sinikos-dark">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex space-x-2">
                            <button onclick="editKos({{ $item->id }}, '{{ $item->name }}', '{{ $item->location }}', {{ $item->price }}, '{{ $item->status }}', {{ $item->has_wifi ? 'true' : 'false' }}, {{ $item->has_laundry ? 'true' : 'false' }}, {{ $item->total_bedrooms }}, {{ $item->total_bathrooms }})" class="bg-blue-500 text-white px-3 py-2 rounded-lg text-xs font-bold hover:bg-blue-600 transition">Edit</button>
                            <button onclick="deleteKos({{ $item->id }}, '{{ $item->name }}')" class="bg-red-500 text-white px-3 py-2 rounded-lg text-xs font-bold hover:bg-red-600 transition">Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-home text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum ada kos tersedia</h3>
                <p class="text-gray-500">Tambahkan kos pertama Anda untuk mulai mengelola.</p>
            </div>
            @endforelse

        </div>
    </section>

    <!-- Modal Tambah/Edit Kos -->
    <div id="kosModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-start justify-center pt-8 pb-8 overflow-y-auto">
        <div class="bg-white rounded-lg p-6 w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
            <h2 id="modalTitle" class="text-2xl font-bold mb-4">Tambah Kos Baru</h2>
            <form id="kosForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="kosId" name="kos_id">
                <input type="hidden" name="_method" id="method" value="POST">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nama Kos</label>
                    <input type="text" id="name" name="name" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                    <input type="text" id="location" name="location" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Harga per Bulan</label>
                    <input type="number" id="price" name="price" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Upload Gambar Utama (Opsional)</label>
                    <input type="file" id="image" name="image" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal" accept="image/*">
                    <p class="text-xs text-gray-500 mt-1">Atau masukkan URL gambar di bawah</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">URL Gambar Utama (Opsional)</label>
                    <input type="text" id="image_url" name="image_url" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal" placeholder="images/kos_putra.jpg">
                </div>

                <!-- Photo Upload Fields -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Foto Detail Kos (Opsional)</label>
                    <div class="grid grid-cols-1 gap-3">
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Foto 1 (Utama)</label>
                            <input type="file" id="photo1" name="photo1" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal text-sm" accept="image/*">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Foto 2 (Kamar)</label>
                            <input type="file" id="photo2" name="photo2" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal text-sm" accept="image/*">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Foto 3 (Kamar Mandi)</label>
                            <input type="file" id="photo3" name="photo3" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal text-sm" accept="image/*">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Foto 4 (Dapur/Parkir)</label>
                            <input type="file" id="photo4" name="photo4" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal text-sm" accept="image/*">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Foto 5 (Ruang Tamu/Lainnya)</label>
                            <input type="file" id="photo5" name="photo5" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal text-sm" accept="image/*">
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Upload maksimal 5 foto detail kos. Foto akan ditampilkan di halaman detail kos.</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select id="status" name="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal" required>
                        <option value="tersedia">Tersedia</option>
                        <option value="penuh">Penuh</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Fasilitas</label>
                    <div class="flex items-center">
                        <input type="checkbox" id="has_wifi" name="has_wifi" value="1" class="mr-2">
                        <label for="has_wifi" class="text-sm">WiFi</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="has_laundry" name="has_laundry" value="1" class="mr-2">
                        <label for="has_laundry" class="text-sm">Laundry</label>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Jumlah Kamar Tidur</label>
                    <input type="number" id="total_bedrooms" name="total_bedrooms" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Jumlah Kamar Mandi</label>
                    <input type="number" id="total_bathrooms" name="total_bathrooms" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-sinikos-teal focus:border-sinikos-teal" required>
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 border border-blue-500" style="background-color: #3b82f6; color: white; border: 1px solid #3b82f6; opacity: 1; visibility: visible;">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
            <h2 class="text-2xl font-bold mb-4">Konfirmasi Hapus</h2>
            <p id="deleteMessage" class="mb-4">Apakah Anda yakin ingin menghapus kos ini?</p>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600">Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Kos Baru';
            document.getElementById('kosForm').action = '{{ route("mitra.kos.store") }}';
            document.getElementById('method').value = 'POST';
            document.getElementById('kosId').value = '';
            document.getElementById('kosForm').reset();
            document.getElementById('kosModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('kosModal').classList.add('hidden');
        }

        function editKos(id, name, location, price, status, hasWifi, hasLaundry, bedrooms, bathrooms) {
            document.getElementById('modalTitle').textContent = 'Edit Kos';
            document.getElementById('kosForm').action = '{{ route("mitra.kos.update", ":id") }}'.replace(':id', id);
            document.getElementById('method').value = 'PUT';
            document.getElementById('kosId').value = id;
            document.getElementById('name').value = name;
            document.getElementById('location').value = location;
            document.getElementById('price').value = price;
            document.getElementById('image_url').value = '';
            document.getElementById('status').value = status;
            document.getElementById('has_wifi').checked = hasWifi;
            document.getElementById('has_laundry').checked = hasLaundry;
            document.getElementById('total_bedrooms').value = bedrooms;
            document.getElementById('total_bathrooms').value = bathrooms;
            document.getElementById('kosModal').classList.remove('hidden');
        }

        function deleteKos(id, name) {
            document.getElementById('deleteMessage').textContent = `Apakah Anda yakin ingin menghapus kos "${name}"?`;
            document.getElementById('deleteForm').action = '{{ route("mitra.kos.destroy", ":id") }}'.replace(':id', id);
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>

</body>
</html>
