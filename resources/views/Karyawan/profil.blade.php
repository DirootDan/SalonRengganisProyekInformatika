@extends($layoutPeran)

@section('judul', 'Profil Saya - Salon Rengganis')
@section('header', 'Profil Saya')
@section('sub_header', 'Kelola informasi akun dan keamanan kata sandi Anda.')

@push('styles')
    @vite(['resources/css/pages/staf/profil.css'])
@endpush

@section('isi')
    @if ($layoutPeran === 'Karyawan.Petugas.layout')
        <div class="kepala-halaman">
            <div>
                <h1>Profil Saya</h1>
                <p>Kelola informasi akun dan keamanan kata sandi Anda.</p>
            </div>
        </div>
    @endif

    <div class="profil-wrapper">
        <!-- Kartu Ringkasan Akun -->
        <aside class="profil-kartu-info">
            <!-- Foto Profil (atau inisial jika belum punya foto) -->
            <div class="profil-avatar-besar" id="avatarInisial">
                <img id="avatarImg" class="avatar-img" alt="Foto profil {{ $karyawan->nama_staff }}"
                     src="{{ $karyawan->foto_url }}"
                     {{ $karyawan->foto_profil ? '' : 'hidden' }}>
                <span id="avatarHuruf" {{ $karyawan->foto_profil ? 'hidden' : '' }}>
                    {{ strtoupper(substr($karyawan->nama_staff, 0, 1)) }}
                </span>
            </div>

            <!-- Aksi Foto Profil: tambah/ganti & hapus -->
            <div class="foto-aksi">
                <form method="POST" action="{{ route('karyawan.profil.foto') }}" enctype="multipart/form-data" id="formFoto">
                    @csrf
                    <input type="file" name="foto_profil" id="inputFoto" accept="image/png,image/jpeg,image/webp" hidden>
                    <button type="button" class="btn-foto" id="btnPilihFoto">
                        <x-ikon name="kamera" /> {{ $karyawan->foto_profil ? 'Ganti Foto' : 'Tambah Foto' }}
                    </button>
                    <button type="submit" class="btn-foto btn-foto-simpan" id="btnSimpanFoto" hidden>Simpan Foto</button>
                </form>

                @if ($karyawan->foto_profil)
                    <form method="POST" action="{{ route('karyawan.profil.foto.hapus') }}"
                          class="form-hapus-foto"
                          data-confirm-title="Konfirmasi Hapus Foto Profil"
                          data-confirm-item="Foto Profil {{ $karyawan->nama_staff }}"
                          data-confirm-description="Apakah Anda yakin ingin menghapus foto profil Anda saat ini?"
                          data-confirm-button="Ya, Hapus Foto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-foto-hapus">Hapus Foto</button>
                    </form>
                @endif

                <p class="foto-hint">JPG, PNG, atau WEBP. Maks. 2 MB.</p>
            </div>

            <h2 class="profil-nama" id="previewNama">{{ $karyawan->nama_staff }}</h2>
            <span class="profil-badge">{{ $karyawan->role_jabatan }}</span>

            <div class="profil-detail-list">
                <div class="profil-detail-item">
                    <span class="detail-label">Username</span>
                    <span class="detail-val">{{ $karyawan->username }}</span>
                </div>
                <div class="profil-detail-item">
                    <span class="detail-label">Email Terdaftar</span>
                    <span class="detail-val" id="previewEmail">{{ $karyawan->email }}</span>
                </div>
                <div class="profil-detail-item">
                    <span class="detail-label">Bergabung Sejak</span>
                    <span class="detail-val">
                        {{ $karyawan->created_at ? $karyawan->created_at->translatedFormat('d F Y') : '-' }}
                    </span>
                </div>
            </div>
        </aside>

        <!-- Area Pengaturan Tab (Edit Data Diri & Ganti Kata Sandi) -->
        <section class="profil-konten">
            <div class="profil-tabs" role="tablist" aria-label="Pengaturan Profil">
                <button type="button" class="tab-btn {{ !$bukaTabPassword ? 'aktif' : '' }}" id="tabBtnBiodata" data-target="tab-biodata" role="tab" aria-controls="tab-biodata" aria-selected="{{ !$bukaTabPassword ? 'true' : 'false' }}" tabindex="{{ !$bukaTabPassword ? '0' : '-1' }}">
                    <x-ikon name="pengguna" /> Data Diri
                </button>
                <button type="button" class="tab-btn {{ $bukaTabPassword ? 'aktif' : '' }}" id="tabBtnPassword" data-target="tab-password" role="tab" aria-controls="tab-password" aria-selected="{{ $bukaTabPassword ? 'true' : 'false' }}" tabindex="{{ $bukaTabPassword ? '0' : '-1' }}">
                    <x-ikon name="gembok" /> Ganti Kata Sandi
                </button>
            </div>

            <!-- Panel 1: Edit Data Diri -->
            <div class="tab-panel {{ !$bukaTabPassword ? 'aktif' : '' }}" id="tab-biodata" role="tabpanel" aria-labelledby="tabBtnBiodata">
                <div class="panel-header">
                    <h2>Informasi Pribadi</h2>
                    <p>Pastikan email Anda aktif karena dipakai untuk mengatur ulang kata sandi.</p>
                </div>

                <form method="POST" action="{{ route('karyawan.profil.update') }}" id="formBiodata">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nama_staff" class="label">Nama Lengkap</label>
                        <input type="text" id="nama_staff" name="nama_staff" class="input-profil"
                               value="{{ old('nama_staff', $karyawan->nama_staff) }}"
                               placeholder="Masukkan nama lengkap Anda" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label for="email" class="label">Alamat Email</label>
                        <input type="email" id="email" name="email" class="input-profil"
                               value="{{ old('email', $karyawan->email) }}"
                               placeholder="contoh@email.com" maxlength="255" required>
                    </div>

                    <p class="catatan-profil">
                        Username, jabatan, dan komisi hanya dapat diubah oleh Manajer melalui pengelolaan karyawan.
                    </p>

                    <div class="form-actions">
                        <button type="submit" class="btn-profil" id="btnSimpanBiodata">Simpan Perubahan</button>
                    </div>
                </form>
            </div>

            <!-- Panel 2: Ganti Kata Sandi -->
            <div class="tab-panel {{ $bukaTabPassword ? 'aktif' : '' }}" id="tab-password" role="tabpanel" aria-labelledby="tabBtnPassword">
                <div class="panel-header">
                    <h2>Ubah Kata Sandi Akun</h2>
                    <p>Gunakan kombinasi minimal 6 karakter agar akun Anda tetap aman.</p>
                </div>

                <form method="POST" action="{{ route('karyawan.profil.password') }}" id="formPassword">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="password_lama" class="label">Kata Sandi Saat Ini</label>
                        <div class="input-password-wrap">
                            <input type="password" id="password_lama" name="password_lama" class="input-profil"
                                   placeholder="Masukkan kata sandi saat ini" autocomplete="current-password" required>
                            <button type="button" class="toggle-pw" data-input="password_lama" aria-label="Tampilkan Kata Sandi"><x-ikon name="mata" /></button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="label">Kata Sandi Baru</label>
                        <div class="input-password-wrap">
                            <input type="password" id="password" name="password" class="input-profil"
                                   placeholder="Minimal 6 karakter" minlength="6" autocomplete="new-password" required>
                            <button type="button" class="toggle-pw" data-input="password" aria-label="Tampilkan Kata Sandi"><x-ikon name="mata" /></button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="label">Konfirmasi Kata Sandi Baru</label>
                        <div class="input-password-wrap">
                            <input type="password" id="password_confirmation" name="password_confirmation" class="input-profil"
                                   placeholder="Ulangi kata sandi baru" minlength="6" autocomplete="new-password" required>
                            <button type="button" class="toggle-pw" data-input="password_confirmation" aria-label="Tampilkan Kata Sandi"><x-ikon name="mata" /></button>
                        </div>
                        <small id="pwMatchInfo" class="pw-match-info"></small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-profil" id="btnSimpanPassword">Perbarui Kata Sandi</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/Karyawan/profil.js'])
@endpush