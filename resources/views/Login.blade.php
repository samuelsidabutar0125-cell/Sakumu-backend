<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Sakumu</title>
        <link rel="stylesheet" href="{{ asset('css/Login.css') }}">
    </head>
    <body>
        <div class="Logo_gold">
            <img src="{{ asset('ASSETS/onboarding6.png') }}" alt="Logo Sakumu Gold">
            <h2>Selamat Datang Kembali</h2>
            <form id="Login_form" method="POST" action="{{ url('/masuk') }}">
                @csrf
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
                </div>
                <div>
                    <label for="password">Password</label>
                    <div class="bungkus_input">
                        <input type="password" id="password" name="password" placeholder="Kata Sandi" required>
                        <img src="{{ asset('ASSETS/Mata.png') }}" alt="Lihat Password" class="mata">
                    </div>
                </div>
                @if ($errors->any())
                    <p style="color:#dc2626; font-size:14px; margin:0 0 12px;">{{ $errors->first() }}</p>
                @endif
                <a href="#">Lupa Password?</a>
                <button type="submit">Masuk</button>
            </form>
            <p>Belum Punya Akun?
                <a href="{{ url('/daftar') }}">Daftar akun</a>
            </p>
        </div>
    </body>
</html>