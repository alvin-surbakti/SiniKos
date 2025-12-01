<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiniKos | Reset Kata Sandi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        /* CSS Khusus untuk Tampilan Reset Password (Sesuai Desain Figma) */
        
        .auth-header {
            text-align: center;
        }

        /* PERBAIKAN FOKUS: Menentukan ukuran dan pemusatan ikon */
        .auth-header .email-icon-circle {
            background-color: #e0f7fa; /* Warna latar belakang hijau muda */
            border-radius: 50%;
            /* Dimensi Lingkaran */
            width: 70px; /* Diperbesar sedikit */
            height: 70px; /* Diperbesar sedikit */
            /* Pemusatan sempurna menggunakan Flexbox */
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto; 
        }

        .auth-header .email-icon-circle i {
            /* Ukuran Ikon Gembok */
            font-size: 3em; 
            color: #00bcd4; /* Warna ikon teal */
            /* Penting: Pastikan tidak ada line-height yang aneh yang membuatnya penyet */
            line-height: 1; 
        }

        /* ... (CSS lainnya tidak diubah) ... */

        .auth-header h2 {
            color: #333; 
            margin-bottom: 10px;
        }

        .auth-header p {
            color: #666; 
            line-height: 1.4;
            font-size: 0.95em;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-with-icon .form-control {
            flex-grow: 1;
            padding: 12px 15px 12px 45px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            outline: none;
            background-color: #f9f9f9; 
        }

        .input-with-icon .form-control:focus {
            border-color: var(--primary-blue);
        }

        .input-icon-left {
            position: absolute;
            left: 15px;
            color: #aaa;
            font-size: 1em;
        }

        .input-icon-right {
            position: absolute;
            right: 15px;
            color: #aaa;
            cursor: pointer;
            font-size: 0.9em;
        }

        .password-requirements {
            text-align: left;
            margin-top: 20px;
            padding: 15px;
            background-color: #fcfcfc; 
            border-radius: 8px;
            font-size: 0.9em;
            border: 1px solid #eee;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .password-requirements p {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            color: #555;
        }
        .password-requirements i {
            color: var(--primary-blue); 
            margin-right: 10px;
            font-size: 1.1em;
        }
        
        .btn-primary {
            background-color: var(--primary-dark); 
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #303f9f; 
        }
    </style>
</head>
<body class="auth-body">

    <div class="auth-card">
        <div class="auth-header">
            <div class="email-icon-circle"> 
                <i class="fas fa-lock"></i>
            </div>
            
            <h2>Reset Password</h2>
            <p style="font-size: 0.95em; margin-top: 10px; color: #666; line-height: 1.4;">
                Buat password baru untuk akun <br> 
                <strong style="color: var(--primary-dark);">{{ session('verified_email') ?? 'contoh@gmail.com' }}</strong>
            </p>
        </div>
        
        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <input type="hidden" name="email" value="{{ session('verified_email') }}"> 

            <div class="form-group" style="margin-top: 30px;">
                <label for="password">Password Baru</label>
                <div class="input-with-icon">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password baru">
                    <span class="input-icon-left"><i class="fas fa-lock"></i></span>
                    <span class="input-icon-right"><i class="fas fa-eye"></i></span>
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <div class="input-with-icon">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Konfirmasi password baru">
                    <span class="input-icon-left"><i class="fas fa-lock"></i></span>
                    <span class="input-icon-right"><i class="fas fa-eye"></i></span>
                </div>
                @error('password')
                    <span style="color: red; font-size: 0.85em; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="password-requirements">
                <p style="font-weight: 600; margin-bottom: 10px;">Password harus memenuhi:</p>
                <p><i class="far fa-circle"></i> Minimal 8 karakter</p>
                <p><i class="far fa-circle"></i> Huruf besar (A-Z)</p>
                <p><i class="far fa-circle"></i> Huruf kecil (a-z)</p>
                <p><i class="far fa-circle"></i> Angka (0-9)</p>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 30px;">Reset Password</button>
        </form>
    </div>

    <script>
        // Fungsionalitas show/hide password
        document.querySelectorAll('.input-icon-right').forEach(icon => {
            icon.addEventListener('click', function() {
                const input = this.previousElementSibling; 
                if (input.type === 'password') {
                    input.type = 'text';
                    this.innerHTML = '<i class="fas fa-eye-slash"></i>'; 
                } else {
                    input.type = 'password';
                    this.innerHTML = '<i class="fas fa-eye"></i>'; 
                }
            });
        });
    </script>

</body>
</html>