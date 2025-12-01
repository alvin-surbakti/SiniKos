<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiniKos | Pendaftaran Berhasil</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        /* CSS Khusus untuk Tampilan Sukses */
        .success-icon-circle {
            /* Warna latar belakang lingkaran hijau muda */
            background-color: #e8f5e9; 
            border-radius: 50%;
            /* Dimensi Lingkaran */
            width: 80px; 
            height: 80px;
            /* Pemusatan sempurna menggunakan Flexbox */
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px auto; 
        }

        .success-icon-circle i {
            /* Ukuran Ikon Centang */
            font-size: 3em; 
            color: #4caf50; /* Warna ikon hijau */
        }

        .success-message {
            text-align: center;
        }

        .success-message h2 {
            color: #333;
            font-size: 1.8em;
            margin-bottom: 25px;
        }

        .btn-primary {
            /* Menggunakan styling tombol login untuk tombol Masuk */
            background-color: var(--primary-dark); 
            color: white !important;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            text-decoration: none;
            display: block;
            text-align: center;
        }
    </style>
</head>
<body class="auth-body">

    <div class="auth-card">
        <div class="success-message">
            <div class="success-icon-circle">
                <i class="fas fa-check"></i>
            </div>
            
            <h2>Pendaftaran Berhasil!</h2>
            <p style="margin-bottom: 30px; color: #555;">
                Akun Anda telah berhasil dibuat. Silakan masuk untuk mulai mencari kos impian Anda.
            </p>
            
            <a href="{{ route('login') }}" class="btn btn-primary">
                Masuk ke Akun
            </a>
        </div>
    </div>

</body>
</html>