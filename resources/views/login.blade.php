<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiniKos | Masuk ke Akun</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="auth-body">

    <div class="auth-card">
        @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                @foreach ($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif
        @if (session('status'))
            <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('status') }}
            </div>
        @endif
        
        <div class="auth-header">
            <h2>Selamat Datang</h2>
            <p>Masuk ke akun SiniKos Anda</p>
        </div>
        
        <form action="{{ url('/login') }}" method="POST">
            @csrf 

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-with-icon">
                    <input type="email" id="email" name="email" class="form-control" placeholder="contoh@email.com" value="{{ old('email') }}">
                    <span class="input-icon-left"><i class="fas fa-envelope"></i></span> 
                </div>
            </div>

            <div class="form-group">
                <label for="password">Sandi</label>
                <div class="input-with-icon">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password">
                    <span class="input-icon-left"><i class="fas fa-lock"></i></span>
                    <span class="input-icon-right"><i class="fas fa-eye"></i></span>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; margin-bottom: 25px; font-size: 0.9em;">
                <label>
                    <input type="checkbox" name="remember" style="margin-right: 5px;"> Ingat saya
                </label>
                <a href="{{ url('/forgot-password') }}">Lupa Sandi?</a>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
        </form>

        <div class="auth-link-text">
            Belum punya akun? <a href="{{ url('/register') }}">Daftar sekarang</a>
        </div>

        <div class="divider">Atau</div>
        
        <div class="auth-link-text">
            <a href="{{ url('/login') }}">Lanjutkan tanpa Masuk</a> 
        </div>
        
        <!-- PERUBAHAN DISINI: Menambahkan onclick untuk pindah halaman -->
        <button type="button" class="btn btn-mitra" style="margin-top: 20px;" onclick="window.location.href='{{ url('/mitra/login') }}'">
            Masuk sebagai Mitra
        </button>
    </div>

</body>
</html>