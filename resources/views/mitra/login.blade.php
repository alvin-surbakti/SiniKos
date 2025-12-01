<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Mitra | SiniKos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'mitra-dark': '#242A42', 
                        'mitra-teal': '#56B4BA', 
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

    <!-- BAGIAN KIRI (Info & Branding) -->
    <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-mitra-teal to-blue-400 p-12 flex-col justify-between text-white relative overflow-hidden">
        <!-- Dekorasi Circle -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full -mr-16 -mt-16 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-mitra-dark opacity-10 rounded-full -ml-20 -mb-20 blur-3xl"></div>

        <div class="relative z-10">
            <a href="/beranda" class="flex items-center gap-3 text-2xl font-extrabold">
                <i class="fas fa-home bg-white text-mitra-teal p-2 rounded-lg"></i> SiniKos
                <span class="text-sm font-normal opacity-80 border-l border-white/30 pl-3 ml-1">Portal Mitra</span>
            </a>
        </div>

        <div class="relative z-10 space-y-8">
            <div class="flex gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold">Kelola Kos dengan Mudah</h3>
                    <p class="text-white/80 text-sm mt-1 leading-relaxed">Dasbor lengkap untuk mengelola properti, reservasi, dan penilaian dalam satu platform.</p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold">Maksimalkan Pendapatan</h3>
                    <p class="text-white/80 text-sm mt-1 leading-relaxed">Jangkau lebih banyak pelanggan dan tingkatkan okupansi kos Anda.</p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold">Platform Terpercaya</h3>
                    <p class="text-white/80 text-sm mt-1 leading-relaxed">Bergabung dengan ratusan pemilik kos yang sudah mempercayai SiniKos.</p>
                </div>
            </div>
        </div>

        <div class="relative z-10 text-sm opacity-60">
            &copy; 2025 SiniKos. All rights reserved.
        </div>
    </div>

    <!-- BAGIAN KANAN (Form Login) -->
    <div class="w-full lg:w-1/2 bg-mitra-dark flex flex-col justify-center items-center p-8">
        
        <div class="bg-white rounded-3xl p-10 w-full max-w-md shadow-2xl">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-800">Masuk Mitra</h2>
                <p class="text-gray-500 mt-2 text-sm">Masuk ke dasbor mitra Anda</p>
            </div>

            <form action="{{ route('mitra.login.post') }}" method="POST">
                @csrf
                
                <!-- Email -->
                <div class="mb-5">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="far fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" name="email" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-mitra-dark focus:ring-1 focus:ring-mitra-dark transition" placeholder="mitra@sinikos.com">
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" name="password" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-mitra-dark focus:ring-1 focus:ring-mitra-dark transition" placeholder="Masukkan password">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer text-gray-400 hover:text-gray-600">
                            <i class="far fa-eye"></i>
                        </div>
                    </div>
                </div>

                <!-- Remember & Forgot -->
                <div class="flex justify-between items-center mb-8 text-sm">
                    <label class="flex items-center text-gray-600 cursor-pointer">
                        <input type="checkbox" class="mr-2 rounded border-gray-300 text-mitra-dark focus:ring-mitra-dark">
                        Ingat saya
                    </label>
                    <a href="#" class="text-mitra-dark font-bold hover:underline">Lupa sandi?</a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-mitra-dark text-white font-bold py-3 rounded-xl hover:bg-opacity-90 transition shadow-lg transform hover:-translate-y-0.5">
                    Masuk
                </button>

                <!-- Demo Account Box (Opsional, sesuai gambar) -->
                <div class="mt-6 bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start gap-3">
                    <div class="w-8 h-8 bg-blue-500 text-white rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-info"></i>
                    </div>
                    <div class="text-xs text-gray-600">
                        <p class="font-bold text-gray-800 mb-1">Demo Akun Mitra:</p>
                        <p>Email: <span class="font-mono">mitra@sinikos.com</span></p>
                        <p>Password: <span class="font-mono">mitra123</span></p>
                    </div>
                </div>

                <!-- Register Link -->
                <div class="mt-8 text-center text-sm text-gray-500">
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <div class="h-px w-16 bg-gray-200"></div>
                        <span>Atau</span>
                        <div class="h-px w-16 bg-gray-200"></div>
                    </div>
                       <p>Belum jadi mitra? <a href="{{ route('mitra.register') }}" class="text-mitra-dark font-bold hover:underline">Daftar sebagai mitra</a></p>
                    <p class="mt-2">Masuk sebagai pengguna? <a href="{{ route('login') }}" class="text-mitra-dark font-bold hover:underline">Klik di sini</a></p>
                </div>

            </form>
        </div>

    </div>

</body>
</html>