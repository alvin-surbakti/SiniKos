<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mitra | SiniKos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'mitra-dark': '#242A42', 
                        'mitra-teal': '#75D0C6', /* Warna Toska Terang sesuai gambar */
                        'mitra-btn': '#3D4C70',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="font-sans h-screen flex overflow-hidden">

    <!-- BAGIAN KIRI (Info - Background Toska) -->
    <div class="hidden lg:flex w-5/12 bg-mitra-teal p-12 flex-col text-white relative">
        
        <!-- Logo Area -->
        <div class="mb-16">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-mitra-teal shadow-sm">
                    <i class="fas fa-building text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-extrabold tracking-wide">SiniKos</h1>
                    <p class="text-sm font-medium opacity-90">Portal Mitra</p>
                </div>
            </div>
        </div>

        <!-- Feature List -->
        <div class="space-y-10">
            <!-- Item 1 -->
            <div class="flex gap-5">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-1">Registrasi Mudah & Cepat</h3>
                    <p class="text-white/80 text-sm leading-relaxed">Daftar dalam hitungan menit dan mulai kelola kos Anda segera.</p>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="flex gap-5">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-1">Tanpa Biaya Pendaftaran</h3>
                    <p class="text-white/80 text-sm leading-relaxed">Gratis bergabung! Mulai kelola kos tanpa biaya di muka.</p>
                </div>
            </div>

            <!-- Item 3 -->
            <div class="flex gap-5">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-1">Verifikasi Instan</h3>
                    <p class="text-white/80 text-sm leading-relaxed">Akun langsung aktif dan siap digunakan setelah registrasi.</p>
                </div>
            </div>
        </div>

        <div class="mt-auto text-xs text-white/60">
            &copy; 2025 SiniKos. All rights reserved.
        </div>
    </div>

    <!-- BAGIAN KANAN (Form - Background Dark Navy) -->
    <div class="w-full lg:w-7/12 bg-mitra-dark overflow-y-auto">
        <div class="min-h-full flex items-center justify-center p-8">
            
            <!-- Card Putih -->
            <div class="bg-white rounded-3xl p-10 w-full max-w-xl shadow-2xl">
                
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-extrabold text-gray-800">Daftar Sebagai Mitra</h2>
                    <p class="text-gray-500 mt-2">Bergabung dan kelola kos Anda dengan mudah</p>
                </div>

                <form action="{{ route('mitra.register.post') }}" method="POST">
                     @csrf
                     <input type="hidden" name="role" value="mitra"> <!-- Penanda role mitra -->

                    <div class="space-y-5">
                        
                        <!-- Informasi Pribadi -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-4 border-b pb-2">Informasi Pribadi</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap *</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="far fa-user"></i></span>
                                        <input type="text" name="name" class="w-full pl-9 pr-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-mitra-dark focus:ring-1 focus:ring-mitra-dark" placeholder="Nama lengkap Anda">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Email *</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="far fa-envelope"></i></span>
                                        <input type="email" name="email" class="w-full pl-9 pr-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-mitra-dark focus:ring-1 focus:ring-mitra-dark" placeholder="email@example.com">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Nomor Telepon *</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fas fa-phone-alt"></i></span>
                                        <input type="text" name="phone" class="w-full pl-9 pr-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-mitra-dark focus:ring-1 focus:ring-mitra-dark" placeholder="081234567890">
                                    </div>
                                    <p class="text-[10px] text-gray-400 mt-1">Format: 08xxxxxxxxxx</p>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Bisnis -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-4 border-b pb-2 mt-2">Informasi Bisnis (Opsional)</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Bisnis</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="far fa-building"></i></span>
                                        <input type="text" name="business_name" class="w-full pl-9 pr-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-mitra-dark focus:ring-1 focus:ring-mitra-dark" placeholder="Nama bisnis kos Anda">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Kantor/Domisili</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fas fa-map-marker-alt"></i></span>
                                        <input type="text" name="address" class="w-full pl-9 pr-3 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-mitra-dark focus:ring-1 focus:ring-mitra-dark" placeholder="Alamat lengkap">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Bio Singkat</label>
                                    <textarea name="bio" rows="2" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-mitra-dark focus:ring-1 focus:ring-mitra-dark" placeholder="Ceritakan sedikit tentang bisnis kos Anda..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Keamanan -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-4 border-b pb-2 mt-2">Keamanan</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Sandi *</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fas fa-lock"></i></span>
                                        <input type="password" name="password" class="w-full pl-9 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-mitra-dark focus:ring-1 focus:ring-mitra-dark" placeholder="Minimal 6 karakter">
                                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 cursor-pointer"><i class="far fa-eye"></i></span>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1">Konfirmasi Sandi *</label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fas fa-lock"></i></span>
                                        <input type="password" name="password_confirmation" class="w-full pl-9 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-mitra-dark focus:ring-1 focus:ring-mitra-dark" placeholder="Ketik ulang password">
                                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 cursor-pointer"><i class="far fa-eye"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Checkbox Terms -->
                        <div class="flex items-start pt-2">
                            <div class="flex items-center h-5">
                                <input type="checkbox" required class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-mitra-dark cursor-pointer">
                            </div>
                            <label class="ml-2 text-xs text-gray-600 leading-tight">
                                Saya menyetujui <a href="#" class="font-bold text-mitra-dark hover:underline">Syarat dan Ketentuan</a> serta <a href="#" class="font-bold text-mitra-dark hover:underline">Kebijakan Privasi</a> SiniKos.
                            </label>
                        </div>

                        <!-- Button -->
                        <button type="submit" class="w-full bg-mitra-btn text-white font-bold py-3 rounded-lg hover:bg-opacity-90 transition shadow-lg transform hover:-translate-y-0.5 mt-2">
                            Daftar Sebagai Mitra
                        </button>

                    </div>
                </form>

                <!-- Info Box (Hijau) -->
                <div class="mt-8 bg-green-50 border border-green-100 rounded-xl p-4 flex items-start gap-3">
                    <div class="mt-0.5 text-green-600">
                        <i class="fas fa-check-circle text-lg"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-green-800 mb-1">Keuntungan Menjadi Mitra:</h4>
                        <ul class="text-xs text-green-700 space-y-1 list-disc pl-4">
                            <li>Dasbor lengkap untuk kelola kos</li>
                            <li>Terima reservasi langsung dari pelanggan</li>
                            <li>Sistem penilaian & nilai terintegrasi</li>
                            <li>Gratis tanpa biaya tersembunyi</li>
                        </ul>
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="mt-8 text-center space-y-2 text-xs text-gray-500">
                    <p>Sudah punya akun mitra? <a href="{{ route('mitra.login') }}" class="font-bold text-mitra-dark hover:underline">Masuk di sini</a></p>
                    <p>Daftar sebagai pengguna? <a href="{{ route('register') }}" class="font-bold text-mitra-dark hover:underline">Klik di sini</a></p>
                </div>

            </div>
        </div>
    </div>

</body>
</html>