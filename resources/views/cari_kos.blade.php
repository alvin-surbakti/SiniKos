@extends('layouts.app')

@section('title', 'Cari Kos | SiniKos')

@section('content')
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
                    <div class="pl-4 text-gray-400">
                        <i class="fas fa-map-marker-alt text-lg"></i>
                    </div>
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

        <!-- Grid Layout (4 Kolom di Desktop) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            @forelse($kos as $item)
            <a href="{{ route('kos.show', ['id' => $item->id]) }}" class="kos-card group">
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
                        <button type="button" onclick="window.location.href='{{ route('kos.show', ['id' => $item->id]) }}'" class="bg-sinikos-teal text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-teal-600 transition shadow-sm">Detail</button>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-home text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum ada kos tersedia</h3>
                <p class="text-gray-500">Kos akan muncul di sini setelah ditambahkan oleh mitra.</p>
            </div>
            @endforelse

        </div>
    </section>
@endsection
