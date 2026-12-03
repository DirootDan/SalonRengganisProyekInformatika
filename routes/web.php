<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaPublikController;
use App\Http\Controllers\Karyawan\ProfilController as KaryawanProfilController;
use App\Http\Controllers\Kasir\AntreanController as KasirAntreanController;
use App\Http\Controllers\Kasir\LaporanController as KasirLaporanController;
use App\Http\Controllers\Kasir\LayananController as KasirLayananController;
use App\Http\Controllers\Kasir\MetodePembayaranController as KasirMetodePembayaranController;
use App\Http\Controllers\Kasir\OtorisasiKatalogController as KasirOtorisasiKatalogController;
use App\Http\Controllers\Kasir\OtorisasiPosController as KasirOtorisasiPosController;
use App\Http\Controllers\Kasir\PermintaanBookingController as KasirPermintaanBookingController;
use App\Http\Controllers\Kasir\PosController as KasirPosController;
use App\Http\Controllers\Kasir\ProdukController as KasirProdukController;
use App\Http\Controllers\Kasir\StrukController as KasirStrukController;
use App\Http\Controllers\Manajer\DashboardController as ManajerDashboardController;
use App\Http\Controllers\Manajer\KaryawanController as ManajerKaryawanController;
use App\Http\Controllers\Manajer\KebijakanBookingController as ManajerKebijakanBookingController;
use App\Http\Controllers\Manajer\LaporanController as ManajerLaporanController;
use App\Http\Controllers\Manajer\LayananController as ManajerLayananController;
use App\Http\Controllers\Manajer\MetodePembayaranController as ManajerMetodePembayaranController;
use App\Http\Controllers\Manajer\PersetujuanOtorisasiController as ManajerPersetujuanOtorisasiController;
use App\Http\Controllers\Manajer\ProdukController as ManajerProdukController;
use App\Http\Controllers\Manajer\PromoController as ManajerPromoController;
use App\Http\Controllers\Manajer\StrukController as ManajerStrukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PetugasController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaPublikController::class, 'index'])->name('beranda.publik');

/* ===== AUTENTIKASI GABUNGAN (Login, Register, Logout) ===== */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* ===== PINTASAN PORTAL STAF / KARYAWAN ===== */
Route::get('/staf', [AuthController::class, 'portalStaf'])->name('portal.staf');
Route::get('/karyawan', [AuthController::class, 'portalStaf'])->name('portal.karyawan');
Route::get('/pos', [AuthController::class, 'portalStaf'])->name('portal.pos');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.proses');

/* ===== LUPA & RESET PASSWORD GABUNGAN ===== */
Route::get('/lupa-password', [AuthController::class, 'showLupaPassword'])->name('password.lupa');
Route::post('/lupa-password', [AuthController::class, 'kirimLinkReset'])
    ->middleware('throttle:5,1')
    ->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

/* ===== AREA KARYAWAN ===== */
Route::middleware('auth:karyawan')->get('/dashboard', function () {
    $user = Auth::guard('karyawan')->user();

    if (! $user || ! $user->sedangAktifBertugas()) {
        Auth::guard('karyawan')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors(['login_id' => 'Akun staf Anda sudah dinonaktifkan. Silakan hubungi manajer.']);
    }

    $rute = $user->rutePeran();

    return redirect()->route($rute ?? 'login');
})->name('dashboard');

// MODUL 2: Area Manajer (Dipecah per tanggung jawab / Single Responsibility Principle)
Route::middleware(['auth:karyawan', 'peran:Manajer'])
    ->prefix('manajer')->name('manajer.')->group(function () {
        Route::get('/dashboard', [ManajerDashboardController::class, 'index'])->name('dashboard');

        // CRUD Karyawan (Route Model Binding: {karyawan})
        Route::get('/karyawan', [ManajerKaryawanController::class, 'index'])->name('karyawan');
        Route::post('/karyawan', [ManajerKaryawanController::class, 'store'])->name('karyawan.simpan');
        Route::put('/karyawan/{karyawan}', [ManajerKaryawanController::class, 'update'])->name('karyawan.update');
        Route::delete('/karyawan/{karyawan}', [ManajerKaryawanController::class, 'destroy'])->name('karyawan.hapus');

        // CRUD Layanan (Route Model Binding: {layanan})
        Route::get('/layanan', [ManajerLayananController::class, 'index'])->name('layanan');
        Route::post('/layanan', [ManajerLayananController::class, 'store'])->name('layanan.simpan');
        Route::put('/layanan/{layanan}', [ManajerLayananController::class, 'update'])->name('layanan.update');
        Route::delete('/layanan/{layanan}', [ManajerLayananController::class, 'destroy'])->name('layanan.hapus');

        // CRUD Produk (Route Model Binding: {produk})
        Route::get('/produk', [ManajerProdukController::class, 'index'])->name('produk');
        Route::post('/produk', [ManajerProdukController::class, 'store'])->name('produk.simpan');
        Route::put('/produk/{produk}', [ManajerProdukController::class, 'update'])->name('produk.update');
        Route::delete('/produk/{produk}', [ManajerProdukController::class, 'destroy'])->name('produk.hapus');

        // CRUD Promo (Route Model Binding: {promo})
        Route::get('/promo', [ManajerPromoController::class, 'index'])->name('promo');
        Route::post('/promo', [ManajerPromoController::class, 'store'])->name('promo.simpan');
        Route::put('/promo/{promo}', [ManajerPromoController::class, 'update'])->name('promo.update');
        Route::delete('/promo/{promo}', [ManajerPromoController::class, 'destroy'])->name('promo.hapus');

        // Laporan & Ekspor CSV
        Route::get('/laporan', [ManajerLaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/ekspor', [ManajerLaporanController::class, 'eksporCsv'])->name('laporan.ekspor');

        // Metode Pembayaran & Struk Nota (Route Model Binding: {metode})
        Route::get('/metode-pembayaran', [ManajerMetodePembayaranController::class, 'index'])->name('metode');
        Route::post('/metode-pembayaran', [ManajerMetodePembayaranController::class, 'store'])->name('metode.simpan');
        Route::put('/metode-pembayaran/{metode}', [ManajerMetodePembayaranController::class, 'update'])->name('metode.update');
        Route::patch('/metode-pembayaran/{metode}/toggle', [ManajerMetodePembayaranController::class, 'toggle'])->name('metode.toggle');

        Route::get('/struk', [ManajerStrukController::class, 'edit'])->name('struk');
        Route::put('/struk', [ManajerStrukController::class, 'update'])->name('struk.simpan');

        // Pengaturan Kebijakan Booking & Buka Blokir Pelanggan (Route Model Binding: {pelanggan})
        Route::get('/kebijakan-booking', [ManajerKebijakanBookingController::class, 'edit'])->name('kebijakan');
        Route::put('/kebijakan-booking', [ManajerKebijakanBookingController::class, 'update'])->name('kebijakan.simpan');
        Route::post('/kebijakan-booking/buka-blokir/{pelanggan}', [ManajerKebijakanBookingController::class, 'bukaBlokir'])->name('kebijakan.buka');

        // Persetujuan Otorisasi Kasir & Log Audit Perubahan
        Route::get('/persetujuan-otorisasi', [ManajerPersetujuanOtorisasiController::class, 'index'])->name('persetujuan');
        Route::post('/persetujuan-otorisasi/{idOtorisasi}/setujui', [ManajerPersetujuanOtorisasiController::class, 'setujui'])->name('persetujuan.setujui');
        Route::post('/persetujuan-otorisasi/{idOtorisasi}/tolak', [ManajerPersetujuanOtorisasiController::class, 'tolak'])->name('persetujuan.tolak');
    });

// MODUL 3: Area Kasir (Dipecah per tanggung jawab / Satu Controller = Satu Resource)
Route::middleware(['auth:karyawan', 'peran:Kasir'])
    ->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/dashboard', [KasirPosController::class, 'index'])->name('dashboard');
        Route::post('/transaksi/bayar', [KasirPosController::class, 'store'])->name('bayar');
        Route::post('/transaksi/otorisasi-hold', [KasirOtorisasiPosController::class, 'hold'])->name('otorisasi.hold');
        Route::post('/transaksi/direct-override', [KasirOtorisasiPosController::class, 'directOverride'])->name('otorisasi.direct');
        Route::delete('/transaksi/otorisasi-hold/{idOtorisasi}', [KasirOtorisasiPosController::class, 'batalkanHold'])->name('otorisasi.batal');

        // Permintaan Booking & Antrean Hari Ini
        Route::get('/permintaan-booking', [KasirPermintaanBookingController::class, 'index'])->name('permintaan');
        Route::post('/permintaan-booking/{idReservasi}/terima', [KasirPermintaanBookingController::class, 'terima'])->name('permintaan.terima');
        Route::post('/permintaan-booking/{idReservasi}/tolak', [KasirPermintaanBookingController::class, 'tolak'])->name('permintaan.tolak');

        Route::get('/antrean-hari-ini', [KasirAntreanController::class, 'index'])->name('antrean');
        Route::post('/antrean-hari-ini/{idReservasi}/layanan/{idLayanan}/ganti-petugas', [KasirAntreanController::class, 'gantiPetugas'])->name('antrean.ganti-petugas');
        Route::get('/ringkasan-badge', [KasirPosController::class, 'ringkasanBadge'])->name('badge-ringkasan');

        // Pengajuan & Pembatalan Hak Akses 1x Pakai Katalog (Layanan & Produk)
        Route::post('/otorisasi-katalog', [KasirOtorisasiKatalogController::class, 'store'])->name('otorisasi-katalog.store');
        Route::delete('/otorisasi-katalog/{idOtorisasi}', [KasirOtorisasiKatalogController::class, 'destroy'])->name('otorisasi-katalog.destroy');

        // CRUD Layanan Kasir (Terproteksi Hak Akses 1x Pakai Manajer)
        Route::get('/layanan', [KasirLayananController::class, 'index'])->name('layanan');
        Route::post('/layanan', [KasirLayananController::class, 'store'])->name('layanan.store');
        Route::put('/layanan/{layanan}', [KasirLayananController::class, 'update'])->name('layanan.update');
        Route::delete('/layanan/{layanan}', [KasirLayananController::class, 'destroy'])->name('layanan.destroy');

        // CRUD Produk Kasir (Terproteksi Hak Akses 1x Pakai Manajer)
        Route::get('/produk', [KasirProdukController::class, 'index'])->name('produk');
        Route::post('/produk', [KasirProdukController::class, 'store'])->name('produk.store');
        Route::put('/produk/{produk}', [KasirProdukController::class, 'update'])->name('produk.update');
        Route::delete('/produk/{produk}', [KasirProdukController::class, 'destroy'])->name('produk.destroy');

        // Laporan & Pengaturan Baca-Saja Kasir
        Route::get('/laporan', [KasirLaporanController::class, 'index'])->name('laporan');
        Route::get('/metode-pembayaran', [KasirMetodePembayaranController::class, 'index'])->name('metode');
        Route::get('/struk', [KasirStrukController::class, 'index'])->name('struk');
        Route::get('/struk/cetak/{transaksi}', [KasirStrukController::class, 'cetak'])->name('struk.cetak');
    });

// MODUL 4A: Area Stylist
Route::middleware(['auth:karyawan', 'peran:Stylist'])
    ->prefix('stylist')->name('stylist.')->group(function () {
        Route::get('/dashboard', [PetugasController::class, 'jadwalStylist'])->name('dashboard');
        Route::post('/jadwal/{idReservasi}/layanan/{idLayanan}/selesai', [PetugasController::class, 'tandaiLayananSelesai'])->name('layanan.selesai');
        Route::get('/komisi', [PetugasController::class, 'komisiStylist'])->name('komisi');
    });

// MODUL 4B: Area Therapist
Route::middleware(['auth:karyawan', 'peran:Therapist'])
    ->prefix('therapist')->name('therapist.')->group(function () {
        Route::get('/dashboard', [PetugasController::class, 'jadwalTherapist'])->name('dashboard');
        Route::post('/jadwal/{idReservasi}/layanan/{idLayanan}/selesai', [PetugasController::class, 'tandaiLayananSelesai'])->name('layanan.selesai');
        Route::get('/komisi', [PetugasController::class, 'komisiTherapist'])->name('komisi');
    });

/* ===== PROFIL AKUN KARYAWAN (semua peran: Manajer, Kasir, Stylist, Therapist) ===== */
Route::middleware(['auth:karyawan', 'peran:Manajer,Kasir,Stylist,Therapist'])
    ->prefix('karyawan')->name('karyawan.')->group(function () {
        Route::get('/profil', [KaryawanProfilController::class, 'show'])->name('profil');
        Route::put('/profil', [KaryawanProfilController::class, 'updateProfil'])->name('profil.update');
        Route::put('/profil/password', [KaryawanProfilController::class, 'updatePassword'])->name('profil.password');
        Route::post('/profil/foto', [KaryawanProfilController::class, 'updateFoto'])->name('profil.foto');
        Route::delete('/profil/foto', [KaryawanProfilController::class, 'hapusFoto'])->name('profil.foto.hapus');
    });

/* ===== MODUL 1: AREA PELANGGAN ===== */
Route::prefix('pelanggan')->name('pelanggan.')->middleware('auth:pelanggan')->group(function () {
    Route::get('/beranda', [PelangganController::class, 'beranda'])->name('beranda');
    Route::get('/layanan', [PelangganController::class, 'layanan'])->name('layanan');

    // Rute booking dilindungi middleware cek.blokir (sisi server)
    Route::middleware('cek.blokir')->group(function () {
        Route::get('/booking', [PelangganController::class, 'booking'])->name('booking');
        Route::get('/booking/petugas-tersedia', [PelangganController::class, 'petugasTersedia'])->name('booking.petugas');
        Route::post('/booking', [PelangganController::class, 'simpanBooking'])->name('booking.simpan');
    });

    Route::post('/booking/{idReservasi}/batal', [PelangganController::class, 'batalkanBooking'])->name('booking.batal');
    Route::get('/riwayat', [PelangganController::class, 'riwayat'])->name('riwayat');
    Route::post('/notifikasi/baca', [PelangganController::class, 'bacaNotifikasi'])->name('notifikasi.baca');

    Route::get('/profil', [PelangganController::class, 'profil'])->name('profil');
    Route::put('/profil', [PelangganController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [PelangganController::class, 'updatePassword'])->name('profil.password');

    // Foto profil
    Route::post('/profil/foto', [PelangganController::class, 'updateFoto'])->name('profil.foto');
    Route::delete('/profil/foto', [PelangganController::class, 'hapusFoto'])->name('profil.foto.hapus');
});
