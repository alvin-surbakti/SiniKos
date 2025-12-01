<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil | SiniKos</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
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
                    animation: {
                        'bounce-slow': 'bounce 2s infinite',
                        'scale-in': 'scaleIn 0.5s ease-out forwards',
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                    },
                    keyframes: {
                        scaleIn: {
                            '0%': { transform: 'scale(0)', opacity: '0' },
                            '100%': { transform: 'scale(1)', opacity: '1' },
                        },
                        fadeInUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #242A42 0%, #3B7E98 50%, #56B4BA 100%);
        }
    </style>
</head>
<body class="hero-gradient font-sans min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Dekorasi Background -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute top-10 left-10 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-sinikos-teal opacity-10 rounded-full blur-3xl"></div>
    </div>

    <!-- Card Success -->
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-10 text-center relative z-10 animate-fade-in-up">
        
        <!-- Ikon Centang Animasi -->
        <div class="mx-auto w-24 h-24 bg-green-50 rounded-full flex items-center justify-center mb-6 animate-scale-in">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center shadow-inner">
                <i class="fas fa-check text-4xl text-green-500"></i>
            </div>
        </div>

        <h1 class="text-3xl font-extrabold text-sinikos-dark mb-3">Pendaftaran Berhasil!</h1>
        <p class="text-gray-500 mb-8 leading-relaxed">
            Selamat bergabung dengan SiniKos. Akun Anda telah berhasil dibuat. Silakan masuk untuk mulai mencari kos impian Anda.
        </p>

        <!-- Tombol Aksi -->
        <div class="space-y-4">
      <a href="{{ route('mitra.login') }}" class="block w-full bg-sinikos-dark text-white font-bold py-3.5 rounded-xl hover:bg-opacity-90 transition shadow-lg transform hover:-translate-y-1"> Masuk ke Akun Saya
            </a>
        </div>

        <!-- Footer Kecil -->
        <p class="mt-8 text-xs text-gray-400">
            Butuh bantuan? <a href="#" class="text-sinikos-teal hover:underline">Hubungi Bantuan</a>
        </p>
    </div>

</body>
</html>