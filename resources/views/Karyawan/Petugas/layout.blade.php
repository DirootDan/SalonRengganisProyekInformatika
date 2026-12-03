@php
// Data layout Petugas selalu diambil dari akun yang sedang login,
// sehingga tidak bergantung pada variabel yang dikirim tiap halaman.
$petugas = auth('karyawan')->user();
$peran = $petugas->role_jabatan;
$tampilan = \App\Http\Controllers\PetugasController::TAMPILAN_PERAN[$peran];
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', "Panel {$peran} - Salon Rengganis")</title>
    <x-meta-situs />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/pages/staf/dashboard.css'])
    @stack('styles')

</head>

<body class="petugas-app">
    <div class="petugas-shell">
        <header class="topbar-petugas">
            <div class="topbar-inner">
                <div class="brand-grup">
                    <span class="brand-ikon" aria-hidden="true"><x-ikon :name="$tampilan['ikon']" /></span>
                    <div>
                        <span class="brand-nama">Salon Rengganis</span>
                        <span class="brand-sub">Portal Kerja {{ $peran }}</span>
                    </div>
                </div>

                <nav class="menu-petugas" aria-label="Menu {{ $peran }}">
                    <a href="{{ route($tampilan['prefix_rute'].'.dashboard') }}"
                        class="{{ request()->routeIs($tampilan['prefix_rute'].'.dashboard') ? 'aktif' : '' }}"><x-ikon name="kalender" /> Jadwal Reservasi Pribadi</a>
                    <a href="{{ route($tampilan['prefix_rute'].'.komisi') }}"
                        class="{{ request()->routeIs($tampilan['prefix_rute'].'.komisi') ? 'aktif' : '' }}"><x-ikon name="uang" /> Laporan Komisi Saya</a>
                    <a href="{{ route('karyawan.profil') }}"
                        class="{{ request()->routeIs('karyawan.profil*') ? 'aktif' : '' }}"><x-ikon name="pengguna" /> Profil Saya</a>

                </nav>

                <div class="akun-petugas">
                    <a href="{{ route('karyawan.profil') }}" class="akun-petugas-link" title="Buka profil saya">
                        <span class="avatar-mini-petugas">
                            @if ($petugas->foto_url)
                            <img src="{{ $petugas->foto_url }}" alt="">
                            @else
                            {{ strtoupper(substr($petugas->nama_staff, 0, 1)) }}
                            @endif
                        </span>
                        <span class="nama-staf">{{ $petugas->nama_staff }} ({{ $peran }})</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-keluar">Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="wadah-petugas">
            @if (session('status'))
            <div class="alert-sukses" role="status"><x-ikon name="cek" /> {{ session('status') }}</div>
            @endif
            @if ($errors->any())
            <div class="alert-galat" role="alert">
                @foreach ($errors->all() as $pesan)
                <div><x-ikon name="peringatan" /> {{ $pesan }}</div>
                @endforeach
            </div>
            @endif

            @yield('isi')
        </main>
    </div>

    <x-confirm-modal />
    @stack('scripts')
    <x-anti-klik-ganda />
</body>

</html>