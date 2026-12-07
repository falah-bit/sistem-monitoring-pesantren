# SPEC.md: Sistem Manajemen Monitoring Pondok Pesantren Hamalatul Quran Asrama Dauroh Takhtim

Turunan dari dokumen UML dan Arsitektur (Kelompok Bismillah, Kelas D). Dokumen ini adalah sumber kebenaran untuk implementasi. Bila bertentangan dengan dokumen UML, **SPEC.md yang berlaku** (inkonsistensi UML sudah diputuskan di bagian 9).

## 1. Tujuan

Membantu pondok mencatat dan memantau perkembangan hafalan, kehadiran, kedisiplinan, dan keuangan santri dalam satu aplikasi web, dengan akses sesuai peran.

## 2. Ruang lingkup dan fase

| Fase | Use case | Keterangan |
|---|---|---|
| **MVP (Fase 1)** | PP-01, PP-02, PP-03, PP-05, PP-09, PP-11 | Sudah punya AD/SD/CD lengkap (kecuali PP-01, PP-02, PP-11 cukup dari use case description) |
| Fase 2 | PP-04, PP-06, PP-10, PP-12 | Filter santri, absensi, infak, tunggakan |
| Fase 3 | PP-07, PP-08, PP-13, PP-14 | Monitoring keaktifan, pelanggaran/SP, rekap otomatis, portal wali |

Di luar lingkup: aplikasi mobile native, payment gateway, notifikasi WhatsApp/SMS, multi-pondok.

## 3. Aktor dan hak akses

| Role | Boleh | Tidak boleh |
|---|---|---|
| `admin` | CRUD santri, input SPP/infak, cetak kuitansi, tunggakan, laporan | - |
| `pengampu` | Lihat hafalan, absensi, keaktifan; kelola pelanggaran dan tindak lanjut; laporan | Ubah data keuangan |
| `guru` | Input setoran hafalan dan absensi untuk **kelas yang diampu** | Lihat/ubah keuangan, santri kelas lain |
| `wali_santri` | **Read-only**: hafalan, kehadiran, pelanggaran relevan, status pembayaran **anaknya** | Ubah data apa pun, lihat santri lain |

## 4. Kebutuhan fungsional MVP

### PP-01 Autentikasi dan login dashboard
- Login dengan `username` + `password`.
- Berhasil: redirect ke dashboard sesuai role.
- Gagal: pesan `Login gagal, periksa kembali username dan password`, kembali ke halaman login. Pesan tidak membedakan username salah atau password salah.
- Rate limit login (mis. 5 percobaan/menit).

### PP-02 Dashboard berdasarkan peran
- Admin: ringkasan jumlah santri, total tunggakan, pembayaran terbaru.
- Guru: daftar kelas diampu, setoran hari ini.
- Pengampu: ringkasan hafalan/keaktifan.
- Wali: kartu ringkas anaknya.
- (MVP cukup kerangka + widget sederhana.)

### PP-03 Kelola data santri (Admin)
- Daftar santri (tabel, paginasi, pencarian nama/NIS).
- Tambah / Ubah / Hapus. Field: `nis`, `nama_lengkap`, `kelas`, alamat (`jalan`, `desa`, `kecamatan`, `kabupaten`), `status` (`AKTIF|NONAKTIF|LULUS`).
- Validasi: semua field wajib terisi, `nis` unik.
- Alur alternatif: ada field kosong → peringatan validasi, input sebelumnya dipertahankan, **tanpa mengulang pilihan aksi**.
- Sukses: pesan sukses + tabel diperbarui.
- Hapus: konfirmasi dulu. Bila santri punya riwayat setoran/pembayaran, ubah status menjadi `NONAKTIF` atau soft delete, bukan hapus permanen (lihat 9, poin 5).

### PP-05 Input setoran hafalan harian (Guru)
- Guru memilih santri dari kelas yang diampu.
- Input: `surah`, `ayat_mulai`, `ayat_selesai`, `nilai` (0-100), `jenis` (`ZIYADAH|MURAJAAH|TAKHTIM`), `catatan` (opsional). `tanggal` default hari ini. Tidak ada predikat nilai.
- Validasi: field wajib terisi, `ayat_selesai >= ayat_mulai`, `nilai` 0-100.
- Alur alternatif: data tidak lengkap → peringatan, guru melengkapi tanpa memilih ulang santri.
- Sukses: simpan `SetoranHafalan` **dan** perbarui `RekapHafalan` santri dalam **satu transaksi DB**, lalu tampilkan konfirmasi.

### PP-06 Absensi harian santri (Guru)
- Guru memilih santri dari kelas yang diampu, lalu menetapkan `tanggal` (default hari ini), `status` (`HADIR|IZIN|SAKIT|ALPA`), dan `catatan` (opsional).
- Validasi: santri wajib ada di kelas yang diampu, tanggal berformat `Y-m-d`, status salah satu enumeration.
- Satu santri hanya memiliki **satu catatan per hari**. Input ulang untuk pasangan santri+tanggal yang sama **memperbarui** status/catatan, bukan menambah baris (`unique(santri_id, tanggal)`).
- Riwayat dapat difilter berdasarkan tanggal dan status; ringkasan dan rekap per santri mengikuti filter aktif.
- Akses baca: semua peran, tetapi **guru** hanya melihat santri di kelasnya dan **wali** hanya melihat anaknya. Tulis hanya `guru` (admin/pengampu/wali bersifat read-only).

### PP-07 Monitoring keaktifan santri (Admin/Pengampu)
- Halaman read-only berisi rekap **setoran hafalan** dan **absensi** per santri: jumlah setoran, total ayat, rata-rata nilai, jumlah hadir/total absensi, persentase kehadiran, dan tanggal aktivitas terakhir.
- Filter: pencarian nama/NIS, kelas, dan bulan (`Y-m`). Ringkasan (jumlah santri, total setoran, rata-rata kehadiran, jumlah santri tanpa aktivitas) mengikuti filter aktif.
- Sumber query dipusatkan di `MonitoringKeaktifan::laporan()` agar ringkasan dan tabel berasal dari data yang sama.
- Akses hanya `admin` dan `pengampu`; `guru` dan `wali_santri` tidak bisa membuka halaman ini.

### PP-08 Pelanggaran dan tindak lanjut (Pengampu)
- Pengampu mencatat pelanggaran: `santri_id`, `tanggal`, `kategori` (bebas, dengan saran umum), `tingkat` (`RINGAN|SEDANG|BERAT`), dan `deskripsi`. Status awal selalu `DILAPORKAN`.
- Pengampu mengelola tindak lanjut: `status` (`DILAPORKAN|DITINDAKLANJUTI|SELESAI`) dan `tindak_lanjut` (opsional). Pengampu juga bisa menghapus catatan pelanggaran.
- Riwayat dapat difilter berdasarkan nama/NIS santri, tingkat, dan status tindak lanjut; ringkasan mengikuti filter aktif.
- Akses: `admin` dan `wali_santri` bersifat read-only; `wali_santri` hanya melihat pelanggaran anaknya. `guru` tidak memiliki akses ke halaman ini.
- Tidak ada surat peringatan PDF pada fase ini (lihat §9 poin 21).

### PP-09 Input pembayaran SPP dan cicilan (Admin)
- Cari santri dengan NIS atau nama → tampil data santri + rincian tagihan per bulan.
- Pilih bulan tagihan, isi nominal (`LUNAS` atau `CICILAN`).
- Validasi: `nominal > 0` dan `nominal <= sisa_tagihan`. Bila lebih → pesan kelebihan bayar, nominal **tidak** disesuaikan otomatis, admin memperbaiki.
- Sukses: dalam **satu transaksi** berurutan: (1) buat `Pembayaran`, (2) `DataSPP::updateTunggakan` (total_dibayar, status). Lalu pesan sukses.
- Status tagihan: `BELUM_BAYAR` → `CICILAN` (0 < dibayar < tagihan) → `LUNAS` (dibayar = tagihan).

### PP-10 Catat infak (Admin)
- Admin mencatat infak untuk satu santri: `santri_id`, `nominal`, `tanggal_infak`, `catatan` (opsional).
- Validasi: santri harus ada dan tidak terhapus, `nominal > 0`, tanggal wajib diisi. Tidak ada tagihan/sisa tagihan untuk infak.
- Sukses: `Infak::catat()` menyimpan `infak` dan audit log keuangan dalam **satu transaksi**, lalu pesan sukses menampilkan no. kuitansi.
- Riwayat infak bisa dicetak/diunduh memakai template kuitansi yang sama dengan SPP (PP-11).

### PP-11 Cetak kuitansi digital (Admin)
- Dari riwayat pembayaran santri, pilih transaksi → "Cetak Kuitansi" → PDF (pratinjau/unduh).
- Isi kuitansi: no. kuitansi, tanggal, nama + NIS santri, bulan tagihan, nominal, jenis, sisa tagihan, nama admin.
- Alternatif: perangkat tanpa printer → tetap tawarkan unduh PDF.
- Kuitansi untuk infak (PP-10) memakai template yang sama setelah Fase 2.

### PP-12 Laporan tunggakan (Admin/Pengampu)
- Rekap tagihan yang **belum lunas** (`total_dibayar < nominal_tagihan`), bukan seluruh tagihan.
- Filter: bulan tagihan (`Y-m`), kelas, dan status (`BELUM_BAYAR|CICILAN`).
- Ringkasan: jumlah tagihan, total tagihan, total dibayar, dan total sisa yang mengikuti filter aktif.
- Ekspor Excel memakai filter yang sama dengan halaman. Bersifat read-only; hanya `admin` dan `pengampu` yang boleh mengakses.

### PP-13 Rekap otomatis (Admin/Pengampu)
- Halaman read-only yang menghitung rekap per santri langsung dari data (tanpa tabel rekap baru): setoran hafalan, kehadiran, pelanggaran, dan sisa tagihan SPP.
- Filter: pencarian nama/NIS, kelas, dan bulan (`Y-m`). Bulan membatasi setoran/absensi/pelanggaran menurut `tanggal` dan tagihan menurut `bulan_tagihan`.
- Ringkasan (jumlah santri, total setoran, rata-rata kehadiran, total pelanggaran, total sisa tagihan) mengikuti filter aktif.
- Ekspor Excel memakai filter dan query yang sama dengan halaman. Hanya `admin` dan `pengampu`.

### PP-14 Portal wali (Wali santri)
- Satu halaman read-only `/portal-wali` berisi kartu untuk setiap anak milik wali tersebut.
- Tiap kartu menampilkan ringkasan hafalan (jumlah setoran, total ayat, rata-rata nilai, setoran terakhir), kehadiran (jumlah/ persentase hadir, absensi terakhir), pelanggaran (jumlah + catatan terakhir), dan status SPP (tagihan terbaru, nominal, dibayar, sisa, status).
- Dashboard untuk `wali_santri` dialihkan ke halaman portal ini. Wali tidak bisa mengubah data apa pun dan tidak bisa melihat santri wali lain.

## 5. Kebutuhan non-fungsional

| ID | Kebutuhan | Implementasi |
|---|---|---|
| NFR-01 Keamanan | Autentikasi, otorisasi per role, HTTPS | Breeze, Spatie Permission, Policy, hash bcrypt/argon, CSRF |
| NFR-02 Integritas data | Aturan bisnis di Model, penyimpanan satu pintu | `DB::transaction`, constraint FK/unique, validasi di FormRequest dan Model |
| NFR-03 Maintainability | Pemisahan View/Controller/Model, satu trio per use case | Struktur folder dan aturan AGENTS.md |
| NFR-04 Usability | Form sederhana, pesan jelas, **mobile-first** | Tailwind responsif, pesan error Indonesia |
| NFR-05 Kinerja | Daftar/cari santri responsif untuk ±satu asrama | Index pada `nis`, `nama_lengkap`; paginasi |
| NFR-06 Kemudahan deploy | Monolit satu server | Satu VPS Nginx + PHP-FPM + PostgreSQL |

## 6. Model data

Entity dan relasi (dari CD-01):

```
Kelas 1 ──< Santri 1 ── 1 Alamat            (Alamat: composition)
Guru  1 ──< Kelas   (guru mengampu 1..* kelas)
Santri 1 ──< SetoranHafalan
Santri 1 ── 1 RekapHafalan                  (composition)
RekapHafalan o──< SetoranHafalan            (merangkum, aggregation)
Santri 1 ──< DataSPP 1 ──< Pembayaran       (Pembayaran: composition)
```

### Tabel (PostgreSQL)

**users**: `id`, `username` (unique), `nama`, `password`, `no_telepon`, `nip` (nullable, untuk guru), timestamps. Role via tabel Spatie.

**kelas**: `id`, `kode_kelas` (unique), `nama_kelas`, `tahun_ajaran`, `guru_id` (FK users, nullable).

**santri**: `id`, `nis` (unique), `nama_lengkap`, `kelas_id` (FK), `status` (enum: AKTIF, NONAKTIF, LULUS), `wali_id` (FK users, nullable), `deleted_at`, timestamps.

**alamat**: `id`, `santri_id` (FK unique, cascade), `jalan`, `desa`, `kecamatan`, `kabupaten`.

**setoran_hafalan**: `id`, `santri_id` (FK), `guru_id` (FK users), `tanggal`, `surah`, `ayat_mulai`, `ayat_selesai`, `nilai` (smallint), `jenis` (enum: ZIYADAH, MURAJAAH, TAKHTIM), `catatan` (nullable), timestamps. Index: `(santri_id, tanggal)`.

**rekap_hafalan**: `id`, `santri_id` (FK unique), `total_setoran`, `total_ayat`, `rata_rata_nilai` (decimal 5,2), `tanggal_terakhir`, timestamps.

**data_spp**: `id`, `santri_id` (FK), `bulan_tagihan` (format `YYYY-MM`), `nominal_tagihan` (integer rupiah), `total_dibayar` (integer, default 0), `status` (enum: BELUM_BAYAR, CICILAN, LUNAS), timestamps. Unique: `(santri_id, bulan_tagihan)`.

**pembayaran**: `id`, `data_spp_id` (FK), `nominal_bayar` (integer), `tanggal_bayar`, `jenis` (enum: LUNAS, CICILAN), `admin_id` (FK users), `no_kuitansi` (unique), timestamps.

**infak**: `id`, `santri_id` (FK), `nominal` (integer), `tanggal_infak`, `catatan` (nullable), `admin_id` (FK users), `no_kuitansi` (unique, satu seri dengan `pembayaran`), timestamps. Index: `(santri_id, tanggal_infak)`.

**absensi**: `id`, `santri_id` (FK), `guru_id` (FK users), `tanggal`, `status` (enum: HADIR, IZIN, SAKIT, ALPA), `catatan` (nullable), timestamps. Unique: `(santri_id, tanggal)`. Index: `(tanggal, santri_id)`. Riwayat ikut melindungi santri dari penghapusan permanen.

**pelanggaran**: `id`, `santri_id` (FK), `pengampu_id` (FK users), `tanggal`, `kategori` (string 100), `tingkat` (enum: RINGAN, SEDANG, BERAT), `deskripsi`, `tindak_lanjut` (nullable), `status` (enum: DILAPORKAN, DITINDAKLANJUTI, SELESAI), timestamps. Index: `(tanggal, santri_id)`, `(status, tingkat)`. Riwayat ikut melindungi santri dari penghapusan permanen.

**audit_logs**: `id`, `user_id` (FK users, nullable), `aksi`, `entitas`, `entitas_id` (nullable), `deskripsi`, `metadata` (json), `created_at`. Hanya aktivitas keuangan.

Uang disimpan sebagai **integer rupiah**, bukan float.

### Kalkulasi
- `sisa_tagihan = nominal_tagihan - total_dibayar`.
- `rekap.total_setoran = count(setoran)`, `total_ayat = sum(ayat_selesai - ayat_mulai + 1)`, `rata_rata_nilai = avg(nilai)`, `tanggal_terakhir = max(tanggal)`.
- Tidak ada predikat nilai; `setoran_hafalan` hanya menyimpan `nilai` 0-100 (lihat §9 poin 9).

## 7. Struktur proyek

```
app/
  Enums/            AksiAudit, StatusSantri, StatusAbsensi, JenisSetoran, JenisPembayaran, StatusPembayaran,
                    TingkatPelanggaran, StatusTindakLanjut
  Http/Controllers/ AuthController, DashboardController, SantriController, SetoranHafalanController,
                    PembayaranSppController, InfakController, KuitansiController, AuditLogController,
                    LaporanTunggakanController, AbsensiController, MonitoringKeaktifanController,
                    PelanggaranController, RekapOtomatisController, PortalWaliController
  Http/Requests/    SantriRequest, SetoranHafalanRequest, PembayaranSppRequest, InfakRequest, AbsensiRequest,
                    PelanggaranRequest, TindakLanjutRequest
  Exports/          LaporanTunggakanExport, RekapOtomatisExport
  Models/           User, Kelas, Santri, Alamat, SetoranHafalan, RekapHafalan, DataSPP, Pembayaran,
                    Infak, Absensi, Pelanggaran, AuditLog
  Services/         MonitoringKeaktifan, RekapOtomatis, PortalWali
  Support/          NomorKuitansi, KuitansiData
  Policies/
resources/views/    auth/, dashboard/, santri/, hafalan/, absensi/, spp/, infak/, kuitansi/, audit-log/,
                    laporan/, monitoring/, pelanggaran/, rekap/, portal-wali/
database/           migrations/, seeders/, factories/
tests/Feature/      SantriTest, SetoranHafalanTest, PembayaranSppTest, InfakTest, KuitansiTest,
                    AuditLogTest, AbsensiTest, LaporanTunggakanTest, MonitoringKeaktifanTest,
                    PelanggaranTest, RekapOtomatisTest, PortalWaliTest, AuthorizationTest
```

## 8. Routing (ringkas)

| Method | URL | Role | Use case |
|---|---|---|---|
| GET/POST | `/login`, `/logout` | guest/auth | PP-01 |
| GET | `/dashboard` | semua | PP-02 |
| GET, POST | `/absensi` | baca: semua; tulis: guru | PP-06 |
| resource | `/santri` | admin | PP-03 |
| GET/POST | `/setoran-hafalan` | guru | PP-05 |
| GET | `/spp/cari`, `/spp/{santri}` | admin | PP-09 |
| POST | `/spp/{dataSpp}/pembayaran` | admin | PP-09 |
| GET | `/pembayaran/{pembayaran}/kuitansi` | admin | PP-11 |
| GET/POST | `/infak` | admin | PP-10 |
| GET | `/infak/{infak}/kuitansi` | admin | PP-10, PP-11 |
| GET | `/audit-log` | admin | Log audit keuangan |
| GET | `/monitoring/keaktifan` | admin, pengampu | PP-07 |
| GET | `/pelanggaran` | admin, pengampu, wali (baca) | PP-08 |
| GET, POST | `/pelanggaran/create`, `/pelanggaran` | pengampu | PP-08 |
| GET, PUT, DELETE | `/pelanggaran/{pelanggaran}/edit`, `/pelanggaran/{pelanggaran}` | pengampu | PP-08 |
| GET | `/rekap/otomatis` | admin, pengampu | PP-13 |
| GET | `/rekap/otomatis/export` | admin, pengampu | PP-13 (Excel) |
| GET | `/portal-wali` | wali_santri | PP-14 |
| GET | `/laporan/tunggakan` | admin, pengampu | PP-12 |
| GET | `/laporan/tunggakan/export` | admin, pengampu | PP-12 (Excel) |

## 9. Keputusan desain (menyelesaikan inkonsistensi dokumen UML)

1. **Penamaan SPP**: pakai `DataSPP` dan `Pembayaran` (CD-01). `TagihanSPP`/`TransaksiPembayaran` adalah alias lama.
2. **Penamaan santri**: `SantriController`/view `santri/*` di kode; di dokumen setara `KelolaDataSantriController`/`KelolaDataSantriView`.
3. **Operasi Santri**: gunakan satu nama `Santri::daftar()` di kode; `getDaftarSantri` dan `ambilDaftarSantri` pada UML dianggap sama.
4. **Alur overpayment PP-09**: nominal berlebih **ditolak** (AD-03), bukan disesuaikan otomatis (deskripsi use case lama perlu direvisi).
5. **Penghapusan santri**: composition Santri→Alamat dipertahankan; santri dengan riwayat tidak dihapus permanen (soft delete/NONAKTIF).
6. **Transaksi SD-02**: `par` pada diagram bersifat konseptual; implementasi tetap satu transaksi DB (kedua operasi sukses atau keduanya batal).
7. **Aktor login**: semua 4 role login (NFR-01 pada dokumen yang hanya menyebut Admin dan Guru perlu direvisi).
8. **Guru-Kelas**: satu guru mengampu 1..* kelas; satu kelas punya satu guru pengampu (`kelas.guru_id`).
9. **Predikat nilai**: pondok tidak memakai predikat; `setoran_hafalan` hanya menyimpan `nilai` (0-100), tanpa kolom/enum predikat.
10. **Input setoran**: hanya `guru` yang menginput; `pengampu` bersifat read-only.
11. **Tarif SPP**: seragam Rp300.000 untuk semua santri, dikonfigurasi di `config/spp.php` (`SPP_TARIF`). Tagihan bulanan dibuat otomatis saat santri ditambahkan dan oleh command `spp:generate-tagihan` (dijadwalkan tiap tanggal 1).
12. **No. kuitansi**: `KW/TAHUN/BULAN/HARI` (mis. `KW/2026/11/01`). Bila ada lebih dari satu transaksi dalam hari yang sama, diberi akhiran urutan `-02`, `-03`, dst.
13. **Wali-santri**: satu wali memiliki banyak anak melalui `santri.wali_id`; akun wali dibuat oleh admin.
14. **Log audit**: hanya aktivitas **keuangan** yang dicatat (`audit_logs`: pengguna, aksi, entitas, nominal/no. kuitansi, waktu). Tabel bersifat read-only; perubahan data santri/setoran tidak masuk audit. Dicatat dari `Pembayaran::catat()` di dalam transaksi yang sama, dengan halaman admin `/audit-log` hanya-baca.
15. **Backup database**: memakai `spatie/laravel-backup`, hanya connection `pgsql`, disimpan di disk `local` (`storage/app/private/<nama-backup>/`). Dijadwalkan `backup:run --only-db` pukul 01.00 dan `backup:clean` pukul 02.00 setiap hari. Retensi **30 hari** via `BACKUP_KEEP_DAYS`; path `pg_dump` bisa diatur lewat `PG_DUMP_PATH` bila belum ada di PATH server.
16. **Retensi data lulus**: data santri berstatus `LULUS` disimpan selamanya, tidak dianonimkan dan tidak dihapus.
17. **Infak (PP-10)**: dicatat per santri dengan nominal bebas (> 0) dan tanpa tagihan. Nomor kuitansi memakai **satu seri** dengan SPP melalui `App\Support\NomorKuitansi`, yang memeriksa kedua tabel agar tidak bentrok. Kuitansi infak memakai template `kuitansi.pdf` yang sama, dengan data dinormalisasi di `KuitansiData`. Infak ikut dihitung sebagai riwayat sehingga santri tidak dihapus permanen. Audit memakai aksi `INFAK_DICATAT`.
18. **Laporan tunggakan (PP-12)**: hanya menampilkan tagihan dengan sisa > 0; status LUNAS tidak muncul. Filter status dibatasi `BELUM_BAYAR`/`CICILAN`. Query dipusatkan di `DataSPP::laporanTunggakan()` agar halaman dan export Excel identik. Akses dibuka untuk `admin` dan `pengampu` secara read-only; `guru` dan `wali_santri` tetap tidak bisa melihat data keuangan.
19. **Absensi (PP-06)**: `Absensi::simpan()` memakai `updateOrCreate` pada `(santri_id, tanggal)` sehingga Input ulang memperbarui baris yang sama. Kolom `tanggal` memakai cast `date:Y-m-d` agar nilai tersimpan dan nilai lookup identik di PostgreSQL maupun SQLite. Tulis hanya untuk guru dan hanya santri di kelas yang diampu; pembacaan dibatasi menurut role (guru → kelasnya, wali → anaknya, admin/pengampu → semua). Absensi tidak masuk audit keuangan, tetapi ikut dihitung sebagai riwayat agar santri tidak dihapus permanen.
20. **Monitoring keaktifan (PP-07)**: agregasi setoran dan absensi dihitung di `MonitoringKeaktifan::laporan()` dengan relasi yang difilter menurut bulan aktif. Filter bulan memakai perbandingan rentang tanggal (`whereBetween`) yang setara di SQLite/PostgreSQL, bukan fungsi tanggal spesifik database. Daftar bulan diambil dari data setoran dan absensi lalu dinormalisasi di PHP. Paginasi dilakukan setelah agregasi dan pengurutan agar ringkasan mencakup seluruh hasil filter, bukan hanya halaman aktif. Halaman hanya untuk `admin` dan `pengampu`.
21. **Pelanggaran (PP-08)**: `pengampu` menjadi satu-satunya peran yang menulis dan menghapus pelanggaran serta mengelola tindak lanjut; `admin` dan `wali_santri` read-only (wali hanya anaknya), `guru` tidak diberi akses halaman. Kategori berupa teks bebas dengan saran umum, tingkat memakai enum `TingkatPelanggaran`, status tindak lanjut memakai enum `StatusTindakLanjut` dengan nilai awal `DILAPORKAN`. Surat peringatan PDF **tidak** dibuat pada fase ini. Pelanggaran ikut dihitung dalam `Santri::memilikiRiwayat()`. Tidak masuk audit keuangan.
22. **Rekap otomatis (PP-13)**: yang dimaksud "otomatis" adalah rekap dihitung langsung dari data setoran, absensi, pelanggaran, dan tagihan setiap kali halaman dibuka/export dibuat — bukan hasil scheduler yang disimpan ke tabel baru. Query dipusatkan di `RekapOtomatis::data()` sehingga halaman, ringkasan, dan Excel identik. Filter bulan membatasi tanggal kegiatan dan `bulan_tagihan` SPP. Akses hanya `admin` dan `pengampu`.
23. **Portal wali (PP-14)**: satu halaman `/portal-wali` merangkum seluruh anak milik wali (scope `Santri::milikWali()` di `PortalWali::ringkasan()`). Dashboard `wali_santri` dialihkan ke halaman ini; widget lama di `dashboard.index` untuk wali dihapus. Portal bersifat read-only dan tidak menampilkan data keuangan santri lain.

## 10. Kriteria penerimaan (contoh, jadi dasar test)

**PP-03**
- Given admin login, when submit form dengan `nama_lengkap` kosong, then muncul peringatan dan data tidak tersimpan.
- Given NIS sudah ada, when simpan, then ditolak dengan pesan NIS duplikat.
- Given data lengkap, when simpan, then santri + alamat tersimpan dan tabel menampilkan data baru.

**PP-04**
- Given admin login, when memilih kelas pada daftar santri, then hanya santri kelas tersebut yang tampil.
- Given status `AKTIF`/`NONAKTIF`/`LULUS`, when dipilih, then hanya santri dengan status itu yang tampil.
- Given pencarian dan filter digabung, then hasil memenuhi semua kondisi dan query tetap terbawa saat paginasi.

**PP-05**
- Given guru kelas A, when memilih santri kelas B, then 403/tidak tampil.
- Given setoran valid, when simpan, then `setoran_hafalan` bertambah 1 dan `rekap_hafalan` ter-update; bila update rekap gagal, setoran tidak tersimpan.
- Given `ayat_selesai < ayat_mulai`, then validasi gagal.

**PP-06**
- Given guru kelas A, when menyimpan absensi santri kelas A, then baris `absensi` bertambah dan pesan sukses tampil.
- Given santri dan tanggal yang sama diinput ulang, when status diubah, then jumlah baris tetap 1 dan status diperbarui.
- Given guru kelas A, when memilih santri kelas B atau status di luar enum, then ditolak (403/gagal validasi).
- Given filter tanggal/status, when diterapkan, then riwayat, ringkasan, dan rekap mengikuti filter tersebut.
- Given wali, when membuka halaman, then hanya absensi anaknya yang tampil; given admin/pengampu, then semua tampil; given non-guru, when POST, then 403.

**PP-07**
- Given admin/pengampu login, when membuka halaman monitoring, then rekap setoran dan kehadiran tampil untuk seluruh santri.
- Given filter kelas/bulan/pencarian, when diterapkan, then tabel dan ringkasan mengikuti filter yang sama.
- Given santri tanpa setoran maupun absensi, when dihitung, then masuk dalam jumlah "Tanpa Aktivitas".
- Given guru/wali, when membuka halaman monitoring, then 403.

**PP-09**
- Given sisa tagihan 100.000, when bayar 150.000, then ditolak dan tidak ada `pembayaran` baru.
- Given sisa 100.000, when bayar 40.000, then status `CICILAN`, sisa 60.000.
- Given sisa 60.000, when bayar 60.000, then status `LUNAS`.
- Given non-admin, when akses form SPP, then 403.

**PP-10**
- Given admin login, when mencatat infak dengan nominal valid, then data infak + audit log tersimpan dan no. kuitansi tampil di pesan sukses.
- Given nominal 0 atau santri tidak valid, when disimpan, then validasi gagal dan tidak ada baris `infak`/`audit_logs`.
- Given pembayaran SPP pada tanggal yang sama, when infak dicatat, then nomor kuitansi berurutan (`KW/…`, `KW/…-02`) tanpa duplikat.
- Given infak ada, when kuitansi dicetak, then PDF berisi nama santri, nominal, dan no. kuitansi yang benar.
- Given non-admin, when mengakses halaman/proses/kuitansi infak, then 403.

**PP-11**
- Given pembayaran ada, when cetak, then PDF ter-generate berisi nominal dan no. kuitansi yang benar.
- Given infak ada, when cetak, then template yang sama dipakai dengan judul "Kuitansi Infak".

**PP-12**
- Given tagihan dengan sisa > 0, when membuka laporan, then tagihan tampil beserta ringkasan total.
- Given tagihan LUNAS, when membuka laporan, then tagihan tersebut tidak tampil.
- Given filter kelas/bulan/status, when diterapkan, then tabel dan ringkasan serta export Excel mengikuti filter yang sama.
- Given pengampu, when membuka laporan, then 200; given guru/wali, then 403.

**PP-08**
- Given pengampu login, when mencatat pelanggaran lengkap, then data tersimpan dengan status `DILAPORKAN`.
- Given field wajib kosong atau tingkat/status di luar enum, then validasi gagal dan data tidak tersimpan.
- Given pengampu mengubah status menjadi `SELESAI`, when disimpan, then status dan catatan tindak lanjut diperbarui.
- Given admin/guru/wali, when POST/PUT/DELETE pelanggaran, then 403; given wali, when membuka halaman, then hanya pelanggaran anaknya yang tampil.
- Given santri punya pelanggaran, when dihapus admin, then santri tidak dihapus permanen.

**PP-13**
- Given admin/pengampu login, when membuka rekap, then data setoran, kehadiran, pelanggaran, dan sisa tagihan tampil.
- Given filter bulan/kelas/pencarian, when diterapkan, then tabel, ringkasan, dan Excel mengikuti filter yang sama.
- Given guru/wali, when membuka halaman atau export, then 403.

**PP-14**
- Given wali login, when membuka `/portal-wali`, then hanya kartu anaknya yang tampil lengkap dengan ringkasan hafalan, kehadiran, pelanggaran, dan SPP.
- Given wali membuka `/dashboard`, when berhasil login, then dialihkan ke `/portal-wali`.
- Given admin/pengampu/guru, when membuka portal, then 403.
- Given wali tanpa anak, then muncul pesan bahwa belum ada santri yang terhubung.

**Keamanan**
- Wali santri hanya bisa membuka data anaknya; akses ke santri lain mengembalikan 403/404.

## 11. Pertanyaan terbuka (tanyakan ke tim/pengelola pondok sebelum implementasi)

1. ~~Ambang nilai predikat (LANCAR, dst.) yang dipakai pondok?~~ **Selesai:** tidak ada predikat (lihat §9 poin 9).
2. ~~Nominal SPP: sama untuk semua santri atau berbeda per kelas/angkatan? Siapa yang membuat tagihan bulanan?~~ **Selesai:** tarif seragam Rp300.000, tagihan otomatis (lihat §9 poin 11).
3. ~~Bagaimana relasi wali-santri: satu wali banyak anak? Siapa yang membuat akun wali?~~ **Selesai:** satu wali banyak anak melalui `santri.wali_id`; akun wali dibuat admin (lihat §9 poin 13).
4. ~~Format penomoran kuitansi (mis. `KW/2026/11/0001`)?~~ **Selesai:** `KW/TAHUN/BULAN/HARI` (lihat §9 poin 12).
5. ~~Apakah `Pengampu` juga menginput setoran atau hanya memantau?~~ **Selesai:** hanya guru (lihat §9 poin 10).
6. ~~Apakah perlu log audit (siapa mengubah data keuangan)?~~ **Selesai:** keuangan saja (lihat §9 poin 14).
7. ~~Kebutuhan backup database dan retensi data santri lulus.~~ **Selesai:** backup harian retensi 30 hari; data lulus disimpan selamanya (lihat §9 poin 15-16).
8. ~~Cakupan PP-08: siapa yang menulis pelanggaran, ada surat SP PDF atau tidak?~~ **Selesai:** pengampu menulis dan mengelola tindak lanjut; tanpa surat PDF (lihat §9 poin 21).
9. ~~Arti "rekap otomatis" PP-13: hasil scheduler atau dihitung langsung?~~ **Selesai:** dihitung langsung dari data, tanpa tabel baru (lihat §9 poin 22).
10. ~~Cakupan portal wali PP-14: satu halaman ringkas atau halaman per anak?~~ **Selesai:** satu halaman ringkas `/portal-wali`, dashboard wali dialihkan ke sana (lihat §9 poin 23).

## 12. Definition of Done

- Kode mengikuti arsitektur dan penamaan di `AGENTS.md`.
- Test (utama + alternatif + otorisasi) hijau; Pint bersih.
- Migration dan seeder berjalan dari database kosong.
- Tampilan berfungsi di layar HP (≤ 390px) dan desktop.
- PR menyebut ID use case (PP-xx) dan FR terkait.
