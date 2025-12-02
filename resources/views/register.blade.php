<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiniKos | Daftar Akun Baru</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="auth-body">

    <div class="auth-card">
        @if (session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="auth-header">
            <h2>Daftar Akun</h2>
            <p>Buat akun baru di SiniKos</p>
        </div>
        
        <form action="{{ url('/register') }}" method="POST">
            @csrf 

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <div class="input-with-icon">
                    <input type="text" id="name" name="name" class="form-control" placeholder="Masukkan nama lengkap" value="{{ old('name') }}">
                    <span class="input-icon-left"><i class="fas fa-user"></i></span>
                </div>
                @error('name')
                    <span style="color: red; font-size: 0.85em; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-with-icon">
                    <input type="email" id="email" name="email" class="form-control" placeholder="contoh@email.com" value="{{ old('email') }}">
                    <span class="input-icon-left"><i class="fas fa-envelope"></i></span>
                </div>
                @error('email')
                    <span style="color: red; font-size: 0.85em; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <div class="input-with-icon">
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
                    <span class="input-icon-left"><i class="fas fa-phone"></i></span>
                </div>
                @error('phone')
                    <span style="color: red; font-size: 0.85em; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <div class="input-with-icon">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                    <span class="input-icon-left"><i class="fas fa-lock"></i></span>
                    <span class="input-icon-right"><i class="fas fa-eye"></i></span>
                </div>
                @error('password')
                    <span style="color: red; font-size: 0.85em; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <div class="input-with-icon">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Masukkan ulang kata sandi">
                    <span class="input-icon-left"><i class="fas fa-lock"></i></span>
                    <span class="input-icon-right"><i class="fas fa-eye"></i></span>
                </div>
            </div>
            
            <div class="checkbox-group">
                <label>
                    <input type="checkbox" name="terms" value="1"> Saya setuju dengan syarat dan ketentuan yang berlaku
                </label>
                @error('terms')
                    <span style="color: red; font-size: 0.85em; display: block; margin-top: 5px;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
        </form>

        <div class="auth-link-text">
            Sudah punya akun? <a href="{{ url('/login') }}">Masuk di sini</a>
        </div>

        <div class="divider">Atau</div>
        
        <div class="auth-link-text" style="margin-top: 10px;">
            <a href="{{ url('/') }}">Lanjutkan tanpa Masuk</a>
        </div>
    </div>

</body>
</html>