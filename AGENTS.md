# AGENTS.md

Panduan untuk AI coding agent (Claude Code, Codex, Cursor, dll.) dan kontributor yang bekerja di repo ini.
Spesifikasi lengkap ada di [`SPEC.md`](./SPEC.md). **Baca SPEC.md sebelum menulis kode.**

## Proyek

Sistem Manajemen Monitoring Pondok Pesantren Hamalatul Quran Asrama Dauroh Takhtim.
Aplikasi web monolitik MVC untuk mengelola data santri, setoran hafalan, absensi, pelanggaran, dan keuangan (SPP, infak, kuitansi).

## Tech stack

- PHP 8.3+, **Laravel 11/12** (MVC monolit, bukan SPA + API terpisah)
- **PostgreSQL** (bukan MySQL/SQLite untuk produksi; SQLite in-memory boleh untuk test)
- Blade + Tailwind CSS, Alpine.js / Livewire untuk interaktivitas ringan
- Laravel Breeze (auth), `spatie/laravel-permission` (role)
- `barryvdh/laravel-dompdf` (kuitansi PDF), `maatwebsite/excel` (ekspor rekap)
- Test: Pest atau PHPUnit. Format: Laravel Pint.

## Perintah umum

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed       # buat tabel + akun demo
php artisan serve                # backend
npm run dev                      # asset (Vite)
php artisan test                 # jalankan test
./vendor/bin/pint                # format kode
```

Jalankan `php artisan test` dan `./vendor/bin/pint` sebelum menyatakan pekerjaan selesai.

## Arsitektur (wajib diikuti)

Pola Boundary-Control-Entity pada class diagram dipetakan ke MVC:

| Class diagram (BCE) | Laravel |
|---|---|
| Boundary (View) | `resources/views/**` (Blade) |
| Control (Controller) | `app/Http/Controllers/**` + `app/Http/Requests/**` (validasi) |
| Entity (Model) | `app/Models/**` (Eloquent) |
| DatabaseAccess (Repository) | Eloquent + `app/Repositories/**` bila query kompleks |
| Enumeration | PHP backed enum di `app/Enums/**` |

Aturan dependensi satu arah: **View → Controller → Model → Database**.

1. View **tidak** boleh memanggil Model/query langsung. Data dikirim dari Controller.
2. Controller tipis: validasi (FormRequest), panggil Model/Service, kembalikan view/redirect.
3. **Aturan bisnis ada di Model/Service**, bukan di Controller atau Blade.
4. Operasi yang mengubah lebih dari satu tabel **wajib** dalam `DB::transaction()`.
5. Jangan menambah microservice, queue eksternal, atau frontend framework terpisah tanpa persetujuan tim.

## Konvensi penamaan

Gunakan istilah domain berbahasa Indonesia sesuai dokumen desain (CD-01). **Nama final** (jangan diganti-ganti):

| Konsep | Nama kelas/tabel |
|---|---|
| Santri, Alamat, Kelas | `Santri`, `Alamat`, `Kelas` / `santri`, `alamat`, `kelas` |
| Setoran hafalan | `SetoranHafalan` / `setoran_hafalan` |
| Rekap hafalan | `RekapHafalan` / `rekap_hafalan` |
| Tagihan SPP | `DataSPP` / `data_spp` |
| Pembayaran | `Pembayaran` / `pembayaran` |
| Pengguna | `User` (tabel `users`) + role via Spatie |

Catatan: dokumen arsitektur lama menyebut `TagihanSPP` dan `TransaksiPembayaran`. Itu **alias lama**; di kode pakai `DataSPP` dan `Pembayaran`.

- Controller: `SantriController`, `SetoranHafalanController`, `PembayaranSppController`, `AuthController`.
- Method controller pakai nama resource Laravel (`index`, `store`, `update`, `destroy`). Operasi domain di Model memakai nama dari class diagram (`simpan`, `perbarui`, `hitungSisaTagihan`, `updateTunggakan`) bila bermakna.
- Kolom DB: `snake_case`. Kelas PHP: `PascalCase`. UI dan pesan ke pengguna: **Bahasa Indonesia**.
- Komentar kode boleh Indonesia atau Inggris, konsisten per file.

## Peran dan otorisasi

Empat peran: `admin`, `pengampu`, `guru`, `wali_santri`. Pakai Policy/middleware `role:`; **jangan** cek role manual di Blade tanpa `@can`/`@role`.

- Wali santri **read-only** dan hanya melihat data anaknya sendiri (scope query berdasarkan relasi wali-santri).
- Guru hanya mengakses santri dari kelas yang diampu.
- Hanya admin yang menulis data santri dan keuangan.

## Aturan bisnis kritis (jangan dilanggar)

- Pembayaran SPP: nominal **> sisa tagihan ditolak** (validasi error), tidak disesuaikan otomatis.
- Simpan `Pembayaran` lalu `updateTunggakan` dalam **satu transaksi**, berurutan.
- Simpan `SetoranHafalan` dan `RekapHafalan::perbarui` dalam **satu transaksi**.
- Hapus `Santri` ikut menghapus `Alamat` (composition). `SetoranHafalan` dan `Pembayaran` tidak boleh hilang diam-diam: gunakan soft delete atau tolak hapus bila ada riwayat.
- Jangan pernah menyimpan password plaintext. Jangan commit `.env` atau data santri asli.

## Keamanan dan privasi

- Semua form pakai CSRF, semua query lewat Eloquent/binding (tanpa string SQL mentah dari input).
- Data santri adalah data pribadi (sebagian anak di bawah umur). Seed/test hanya memakai data fiktif.
- Produksi wajib HTTPS.

## Testing

- Setiap use case MVP punya minimal: 1 feature test jalur utama + 1 test per alur alternatif (lihat SPEC.md).
- Wajib ada test untuk: validasi nominal SPP melebihi sisa, atomisitas transaksi, otorisasi per role.

## Alur kerja dan commit

- Branch: `feat/pp-03-kelola-santri`, `fix/...`, `docs/...` (kode PP-xx dari use case).
- Commit pesan singkat gaya Conventional Commits: `feat(santri): tambah validasi NIS unik`.
- Satu PR = satu use case/fitur. Sebutkan ID use case (PP-xx) dan FR di deskripsi PR.

## Yang perlu ditanyakan dulu (jangan menebak)

Berhenti dan tanyakan bila menemui hal di bagian "Pertanyaan Terbuka" di SPEC.md, misalnya ambang predikat nilai, tarif SPP per kelas, atau relasi wali-santri.
