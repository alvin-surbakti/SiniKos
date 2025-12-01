<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiniKos | Verifikasi Kode</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        /* CSS KHUSUS UNTUK TAMPILAN 6 KOTAK (SESUAI DESAIN) */
        .code-input-group {
            display: flex;
            justify-content: center;
            gap: 10px; /* Jarak antar kotak */
            margin: 30px 0;
        }
        .code-input {
            width: 40px; 
            height: 50px;
            text-align: center;
            font-size: 1.5em;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: var(--light-bg);
            outline: none;
            /* Pastikan input hanya bisa 1 karakter */
        }
        .code-input:focus {
            border-color: var(--primary-blue);
        }
        .email-icon-circle {
            background-color: var(--light-bg);
            border-radius: 50%;
            padding: 15px;
            display: inline-block;
            margin-bottom: 20px;
        }
        .email-icon-circle i {
            font-size: 2.5em;
            color: var(--accent-teal); 
        }
    </style>
</head>
<body class="auth-body">

    <div class="auth-card">
        <a href="{{ url('/forgot-password') }}" style="display: flex; align-items: center; margin-bottom: 40px; color: var(--primary-dark); text-decoration: none;">
            <i class="fas fa-arrow-left" style="margin-right: 10px;"></i> Kembali
        </a>
        
        <div class="auth-header">
            <div class="email-icon-circle" style="background-color: #e3f2fd;">
                <i class="fas fa-shield-alt" style="color: var(--primary-blue);"></i>
            </div>
            
            <h2>Verifikasi Kode</h2>
            <p style="font-size: 0.95em; margin-top: 10px; color: #666; line-height: 1.4;">
                Masukkan kode verifikasi 6 digit yang telah dikirim ke: <br> 
                <strong style="color: var(--primary-dark);">{{ session('email_sent') ?? 'email_tujuan@mail.com' }}</strong>
            </p>
        </div>
        
        <form action="{{ route('password.token.check') }}" method="POST">
            @csrf
            
            <input type="hidden" name="email" value="{{ session('email_sent') }}"> 

            <div class="code-input-group">
                <input type="text" maxlength="1" class="code-input" name="code_1" required autofocus>
                <input type="text" maxlength="1" class="code-input" name="code_2" required>
                <input type="text" maxlength="1" class="code-input" name="code_3" required>
                <input type="text" maxlength="1" class="code-input" name="code_4" required>
                <input type="text" maxlength="1" class="code-input" name="code_5" required>
                <input type="text" maxlength="1" class="code-input" name="code_6" required>
            </div>
            
            @error('token')
                <p style="color: red; font-size: 0.85em; margin-top: -15px;">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Verifikasi Kode</button>
        </form>

        <div class="auth-link-text">
            Tidak menerima kode? <a href="#">Kirim ulang</a>
        </div>
    </div>

    <script>
        document.querySelectorAll('.code-input').forEach(function(input, index, array) {
            input.addEventListener('input', function() {
                if (this.value.length === 1 && index < array.length - 1) {
                    array[index + 1].focus();
                }
            });
            input.addEventListener('keydown', function(e) {
                // Menangani Backspace agar bisa mundur
                if (e.key === 'Backspace' && this.value.length === 0 && index > 0) {
                    array[index - 1].focus();
                }
            });
        });
    </script>

</body>
</html>