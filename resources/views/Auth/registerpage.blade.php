<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan - Salon Rengganis</title>
    <x-meta-situs />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/pages/auth/auth.css', 'resources/js/loginpage.js'])
</head>
<body class="auth-register">

    <main class="login-card">
        <div class="logo" aria-hidden="true"><x-ikon name="bunga" /></div>
        <h1>Buat Akun</h1>
        <p class="subtitle">Daftar untuk mulai booking di Salon Rengganis</p>

        @if ($errors->any())
            <div class="error-msg">
                @foreach ($errors->all() as $error)
                    <x-ikon name="peringatan" /> {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <!-- Rute disesuaikan menjadi register.proses -->
        <form method="POST" action="{{ route('register.proses') }}" id="loginForm">
            @csrf

            <label for="nama_cust" class="field-label">Nama Lengkap</label>
            <input type="text" id="nama_cust" name="nama_cust" value="{{ old('nama_cust') }}"
                   placeholder="Masukan nama lengkap..." required autocomplete="name" autofocus>

            <label for="no_telp" class="field-label">No. Telepon</label>
            <input type="tel" id="no_telp" name="no_telp" value="{{ old('no_telp') }}"
                   placeholder="08xxxxxxxxxx" required autocomplete="tel">

            <label for="email" class="field-label">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="nama@email.com" required autocomplete="email">

            <label for="password" class="field-label">Password</label>
            <div class="password-field">
                <input type="password" id="password" name="password"
                       placeholder="Minimal 6 karakter" required autocomplete="new-password">
                <button type="button" class="btn-toggle-password" data-target="password"
                        aria-label="Tampilkan password" aria-pressed="false" hidden>
                    <span class="ikon-mata-buka"><x-ikon name="mata" /></span>
                    <span class="ikon-mata-tutup" hidden><x-ikon name="mata-tutup" /></span>
                </button>
            </div>

            <label for="password_confirmation" class="field-label">Ulangi Password</label>
            <div class="password-field">
                <input type="password" id="password_confirmation" name="password_confirmation"
                       placeholder="••••••••" required autocomplete="new-password">
                <button type="button" class="btn-toggle-password" data-target="password_confirmation"
                        aria-label="Tampilkan konfirmasi password" aria-pressed="false" hidden>
                    <span class="ikon-mata-buka"><x-ikon name="mata" /></span>
                    <span class="ikon-mata-tutup" hidden><x-ikon name="mata-tutup" /></span>
                </button>
            </div>

            <button type="submit" id="submitBtn">Daftar Sekarang</button>
        </form>

        <div class="link-row center">
            <!-- Rute disesuaikan menjadi login -->
            <a href="{{ route('login') }}">Sudah punya akun? Login</a>
        </div>

        <p class="footer-note">
            <a href="{{ route('beranda.publik') }}">&larr; Kembali ke Beranda Salon</a>
        </p>
    </main>

<x-anti-klik-ganda />

</body>
</html>