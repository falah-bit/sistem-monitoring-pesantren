# Sistem Manajemen Monitoring Pondok Pesantren

Aplikasi web monolitik Laravel (MVC) untuk manajemen dan monitoring **Pondok Pesantren Hamalatul Quran Asrama Dauroh Takhtim**, mencakup pengelolaan data santri, setoran hafalan Al-Qur'an, absensi harian, pelanggaran & tindak lanjut, monitoring keaktifan, pembayaran SPP & infak, kuitansi PDF, serta portal/dashboard wali santri.

---

## Tech Stack

- **PHP 8.2+** (direkomendasikan PHP 8.3+) & **Laravel 12**
- **PostgreSQL**
- **Blade + Tailwind CSS + Alpine.js** (Vite)
- **Laravel Breeze** (autentikasi) & **Spatie Laravel Permission** (role-based access)
- **Barryvdh Laravel DomPDF** (cetak kuitansi & rekap PDF) & **Maatwebsite Excel** (ekspor Excel)

---

## File & Folder yang Di-ignore (`.gitignore`)

Saat mengunggah project ini ke GitHub, file dan folder berikut sudah diatur di `.gitignore` agar tidak ikut ter-upload (demi keamanan kredensial dan ukuran repository):

- `.env`, `.env.backup`, `.env.production` *(berisi password database & `APP_KEY`)*
- `/vendor` *(dependensi PHP dari Composer — diinstall ulang via `composer install`)*
- `/node_modules` *(dependensi JS dari npm — diinstall ulang via `npm install`)*
- `/public/build`, `/public/hot`, `/public/storage` *(hasil build Vite & symlink storage)*
- `/storage/*.key`, `/storage/pail`, `/storage/app/backups`, `/storage/app/backup-temp`, `/storage/app/private/*`, `storage/logs/*`, `storage/framework/*` *(log, cache runtime, dan arsip backup database)*
- `database/*.sqlite*` *(database uji lokal SQLite bila ada)*
- `.phpunit.cache`, `.phpunit.result.cache`, `*.log`, `npm-debug.log`, `yarn-error.log`
- Konfigurasi editor/OS: `.vscode`, `.idea`, `.fleet`, `.nova`, `.zed`, `.phpactor.json`, `.DS_Store`, `Thumbs.db`

> **Catatan keamanan:** Jangan pernah menghapus `.env` dari `.gitignore` atau melakukan commit file `.env` ke GitHub. Gunakan `.env.example` sebagai template konfigurasi.

---

## Langkah Menjalankan di Device Baru Setelah `git clone`

### 1. Prasyarat
Pastikan di perangkat baru sudah terpasang:
- **Git**
- **PHP >= 8.2** dengan ekstensi: `pdo_pgsql`, `pgsql`, `intl`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`
- **Composer**
- **Node.js & npm**
- **PostgreSQL**

### 2. Clone Repository
```bash
git clone <URL-REPOSITORY-GITHUB-ANDA>
cd sistem-monitoring-pesantren
```

### 3. Install Dependensi Backend & Frontend
```bash
composer install
npm install
```

### 4. Siapkan File Environment (`.env`)
Salin `.env.example` menjadi `.env`:
- **Windows (PowerShell):**
  ```powershell
  Copy-Item .env.example .env
  ```
- **Linux / macOS / Git Bash:**
  ```bash
  cp .env.example .env
  ```

Lalu generate application key:
```bash
php artisan key:generate
```

### 5. Buat Database PostgreSQL & Atur `.env`
Buat user dan database baru di PostgreSQL (lewat `psql` atau pgAdmin):
```sql
CREATE USER smp_user WITH PASSWORD 'password_kuat_anda';
CREATE DATABASE sistem_monitoring_pesantren OWNER smp_user;
```

Buka file `.env` lalu pastikan konfigurasi database (terutama `DB_PASSWORD`) sudah sesuai dengan user PostgreSQL yang baru dibuat:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sistem_monitoring_pesantren
DB_USERNAME=smp_user
DB_PASSWORD=password_kuat_anda
```
*(Opsional: jika ingin menggunakan fitur backup database, isi `PG_DUMP_PATH` di `.env` ke direktori `bin` PostgreSQL apabila `pg_dump` belum terdaftar di PATH sistem.)*

### 6. Jalankan Migrasi & Seeder Data Demo
```bash
php artisan migrate --seed
```
Perintah ini akan membuat seluruh tabel database beserta role dan akun demo.

### 7. Build Asset Frontend
- Untuk langsung menjalankan tanpa dev server terpisah:
  ```bash
  npm run build
  ```
- Atau jika sedang pengembangan aktif, jalankan di terminal terpisah:
  ```bash
  npm run dev
  ```

### 8. Jalankan Server Aplikasi
```bash
php artisan serve
```
Buka browser dan akses `http://127.0.0.1:8000`.

---

## Akun Demo (Hasil Seeder)

Seluruh akun demo bawaan `DemoUserSeeder` menggunakan password: **`123`**

| Peran | Username | Nama |
|---|---|---|
| Admin | `admin` | Abdul Hakim |
| Pengampu | `pengampu` | Ridwan Abdullah |
| Pengampu | `pengampu2` | Nurul Hidayah |
| Guru | `guru1` | Ahmad Fauzi |
| Guru | `guru2` | Siti Aminah |
| Guru | `guru3` | Muhammad Rizky |
| Wali Santri | `wali1` | Siti Aisyah |
| Wali Santri | `wali2` | Muhammad Yunus |

---

## Pengujian & Format Kode

- Jalankan automated test:
  ```bash
  php artisan test
  ```
- Format kode PHP dengan Laravel Pint:
  ```bash
  ./vendor/bin/pint
  ```
