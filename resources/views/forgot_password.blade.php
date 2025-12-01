<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiniKos | Lupa Kata Sandi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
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
        <a href="{{ url('/login') }}" style="display: flex; align-items: center; margin-bottom: 40px; color: var(--primary-dark); text-decoration: none;">
            <i class="fas fa-arrow-left" style="margin-right: 10px;"></i> Kembali
        </a>
        
        <div class="auth-header">
            <div class="email-icon-circle">
                <i class="far fa-envelope"></i>
            </div>
            
            <h2>Lupa Kata Sandi?</h2>
            <p style="font-size: 0.95em; margin-top: 10px; color: #666; line-height: 1.4;">
                Masukkan email Anda dan kami akan mengirimkan kode verifikasi untuk reset kata sandi
            </p>
        </div>
        
        <form action="{{ route('password.email') }}" method="POST">
            @csrf 
            <div class="form-group" style="margin-top: 30px;">
                <label for="email">Email</label>
                <div class="input-with-icon">
                    <input type="email" id="email" name="email" class="form-control" placeholder="contoh@email.com" value="{{ old('email') }}">
                    <span class="input-icon-left"><i class="fas fa-envelope"></i></span> 
                </div>
                @error('email')
                    <span style="color: red; font-size: 0.85em; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; margin-bottom: 20px;">Kirim Kode Verifikasi</button>
        </form>

        <div class="auth-link-text">
            Ingat sandi Anda? <a href="{{ url('/login') }}">Masuk</a>
        </div>
    </div>

</body>
</html>