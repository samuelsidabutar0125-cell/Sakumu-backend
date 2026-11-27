<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Daftar - Sakumu</title>
        <link rel="stylesheet" href="{{ asset('css/Daftar_akun.css') }}">
    </head>
    <body>
        <div class="Logo_Sakumu">
            <img src="{{ asset('ASSETS/onboarding5.png') }}" alt="Logo Sakumu">
            <h2>Buat Akun Baru</h2>
            <form id="formDaftar" method="POST" action="{{ url('/daftar') }}">
                @csrf
                <div>
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="name" value="{{ old('name') }}" placeholder="Nama Anda" required>
                </div>
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email anda" required>
                </div>
                <div>
                    <label for="password">Password</label>
                    <div class="bungkus_input">
                        <input type="password" id="password" name="password" placeholder="Min. 8 karakter, ada simbol" required>
                        <img src="{{ asset('ASSETS/Mata.png') }}" alt="Lihat Password Mata" class="mata">
                    </div>
                </div>
                <div>
                    <label for="password_confirmation">Ulangi Password</label>
                    <div class="bungkus_input">
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                        <img src="{{ asset('ASSETS/Mata.png') }}" alt="Lihat Password Mata" class="mata">
                    </div>
                </div>
                <p id="pesan" style="color:#dc2626;">{{ $errors->first() }}</p>
                <button type="submit">Daftar Sekarang</button>
                <p>Sudah Punya Akun? <a href="{{ url('/masuk') }}">Login</a></p>
            </form>
        </div>
    </body>
</html>