<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        .dashboard-container {
            padding: 50px;
            text-align: center;
            margin-top: 50px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 100px auto;
        }
        .dashboard-container h1 {
            color: var(--primary-dark);
        }
    </style>
</head>
<body style="background-color: #f5f5f7;">

    <div class="dashboard-container">
        <h1>Selamat Datang di Dashboard!</h1>
        
        @auth
            <p style="font-size: 1.2em; margin-bottom: 30px;">
                Ini adalah halaman aman, **{{ Auth::user()->name }}**.
            </p>
            <p>Email Anda: **{{ Auth::user()->email }}**</p>
        @endauth

        <p style="margin-top: 30px;">
            <a href="{{ url('/') }}" class="btn btn-secondary">Kembali ke Beranda</a>
        </p>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 20px;">
            @csrf
            <button type="submit" class="btn btn-primary" style="background-color: #f05060;">
                Keluar
            </button>
        </form>
    </div>

</body>
</html> 