<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PetugasController;
use App\Models\Karyawan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Profil akun untuk semua peran karyawan (Manajer, Kasir, Stylist, Therapist).
 *
 * Akses dijaga middleware 'peran' pada route (karyawan harus login, aktif, dan berjabatan dikenal).
 * Karyawan hanya dapat mengubah data dirinya sendiri (nama, email, kata sandi, foto).
 * Username, jabatan, persen komisi, dan status aktif sengaja TIDAK bisa diubah dari sini.
 */
class ProfilController extends Controller
{
    private const LAYOUT_PETUGAS = 'Karyawan.Petugas.layout';

    /** Layout yang dipakai halaman profil untuk tiap jabatan. */
    private const LAYOUT_PERAN = [
        Karyawan::JABATAN_MANAJER   => 'Manajer.layout',
        Karyawan::JABATAN_KASIR     => 'Karyawan.Kasir.layout',
        Karyawan::JABATAN_STYLIST   => self::LAYOUT_PETUGAS,
        Karyawan::JABATAN_THERAPIST => self::LAYOUT_PETUGAS,
    ];

    public function show(Request $request)
    {
        $karyawan = $this->karyawanLogin();

        $layoutPeran = self::LAYOUT_PERAN[$karyawan->role_jabatan] ?? null;
        abort_if($layoutPeran === null, 403, 'Jabatan akun ini belum dikenali.');

        $errorsBag = session()->get('errors');
        $bukaTabPassword = $request->query('tab') === 'password'
            || ($errorsBag?->hasAny(['password_lama', 'password']) ?? false);

        $data = compact('karyawan', 'layoutPeran', 'bukaTabPassword');

        // Layout Petugas (Stylist & Therapist) membutuhkan variabel ini dari setiap halaman yang memakainya
        if ($layoutPeran === self::LAYOUT_PETUGAS) {
            $data += [
                'petugas'  => $karyawan,
                'peran'    => $karyawan->role_jabatan,
                'tampilan' => ucfirst($karyawan->role_jabatan),
            ];
        }

        return view('Karyawan.profil', $data);
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $karyawan = $this->karyawanLogin();

        // Hanya nama & email yang diambil. Kolom sensitif (role_jabatan, persen_komisi, aktif, username)
        // tidak pernah ikut diproses walaupun dikirim lewat request.
        $data = $request->validate([
            'nama_staff' => ['required', 'string', 'max:100'],
            'email'      => [
                'required',
                'email',
                'max:100',
                Rule::unique('karyawan', 'email')->ignore($karyawan->id_karyawan, 'id_karyawan'),
                // Cegah email yang sama dengan akun pelanggan, karena fitur lupa password mencari email di karyawan lebih dulu
                Rule::unique('pelanggan', 'email'),
            ],
        ], [
            'nama_staff.required' => 'Nama lengkap wajib diisi.',
            'nama_staff.max'      => 'Nama lengkap maksimal 100 karakter.',
            'email.required'      => 'Alamat email wajib diisi.',
            'email.email'         => 'Format alamat email tidak valid.',
            'email.max'           => 'Alamat email maksimal 100 karakter.',
            'email.unique'        => 'Alamat email ini sudah digunakan oleh akun lain.',
        ]);

        $karyawan->update($data);

        return redirect()->route('karyawan.profil')
            ->with('status', 'Informasi profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $karyawan = $this->karyawanLogin();

        $request->validate([
            'password_lama' => ['required', 'string'],
            'password'      => ['required', 'string', 'min:6', 'confirmed', 'different:password_lama'],
        ], [
            'password_lama.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required'      => 'Kata sandi baru wajib diisi.',
            'password.min'           => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed'     => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different'     => 'Kata sandi baru tidak boleh sama dengan kata sandi saat ini.',
        ]);

        if (! Hash::check($request->input('password_lama'), $karyawan->password)) {
            return back()
                ->withErrors(['password_lama' => 'Kata sandi saat ini yang Anda masukkan tidak sesuai.'])
                ->withInput();
        }

        // Cast 'hashed' pada model Karyawan akan meng-hash password secara otomatis
        $karyawan->update(['password' => $request->input('password')]);

        return redirect()->route('karyawan.profil')
            ->with('status', 'Kata sandi akun Anda berhasil diperbarui.');
    }

    public function updateFoto(Request $request): RedirectResponse
    {
        $karyawan = $this->karyawanLogin();

        $request->validate([
            'foto_profil' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto_profil.required' => 'Pilih foto terlebih dahulu.',
            'foto_profil.image'    => 'File harus berupa gambar.',
            'foto_profil.mimes'    => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto_profil.max'      => 'Ukuran foto maksimal 2 MB.',
            'foto_profil.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
        ]);

        $fotoLama = $karyawan->foto_profil;

        // Satu folder per akun, dipisah dari pelanggan: storage/app/public/foto-profil/karyawan/{id_karyawan}/
        $karyawan->foto_profil = $request->file('foto_profil')
            ->store('foto-profil/karyawan/'.$karyawan->id_karyawan, 'public');
        $karyawan->save();

        // Foto lama dihapus setelah foto baru berhasil tersimpan
        if ($fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('karyawan.profil')
            ->with('status', 'Foto profil berhasil diperbarui.');
    }

    public function hapusFoto(): RedirectResponse
    {
        $karyawan = $this->karyawanLogin();

        if ($karyawan->foto_profil) {
            Storage::disk('public')->delete($karyawan->foto_profil);
            $karyawan->foto_profil = null;
            $karyawan->save();
        }

        return redirect()->route('karyawan.profil')
            ->with('status', 'Foto profil berhasil dihapus.');
    }

    private function karyawanLogin(): Karyawan
    {
        /** @var Karyawan $karyawan */
        $karyawan = Auth::guard('karyawan')->user();

        return $karyawan;
    }
}