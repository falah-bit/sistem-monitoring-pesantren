# Sistem Manajemen Monitoring Pondok Pesantren

Aplikasi web monolitik Laravel (MVC) untuk manajemen dan monitoring **Pondok Pesantren Hamalatul Quran Asrama Dauroh Takhtim**, mencakup pengelolaan data santri, setoran hafalan Al-Qur'an, absensi harian, pelanggaran & tindak lanjut, monitoring keaktifan, pembayaran SPP & infak, kuitansi PDF, serta portal/dashboard wali santri.

## Link Aplikasi Online

- **Web App (Railway):** [https://sistem-monitoring-pesantren-production.up.railway.app](https://sistem-monitoring-pesantren-production.up.railway.app)
- Gunakan salah satu akun pada bagian [Akun Demo](#akun-demo-hasil-seeder) di bawah untuk mencoba login.

---

## Kelompok Bismillah

| Nama Anggota | NIM |
|---|---|
| Muhammad Bintang Adhipura | 202451165 |
| Akhmad Turaikhan | 202451131 |
| Nur Qurrotu Ain | 202451158 |
| Farisa Farda Laviani | 202451192 |
| Labibah Rohmah | 202451182 |
| Muhammad Najmul Falah | 202451043 |

**Dosen Pengampu:** Tri Listyorini, S.Kom., M.Kom.

---

## Tech Stack

- **PHP 8.2+** (direkomendasikan PHP 8.3+) & **Laravel 12**
- **PostgreSQL**
- **Blade + Tailwind CSS + Alpine.js** (Vite)
- **Laravel Breeze** (autentikasi) & **Spatie Laravel Permission** (role-based access)
- **Barryvdh Laravel DomPDF** (cetak kuitansi & rekap PDF) & **Maatwebsite Excel** (ekspor Excel)

---

## Langkah Menjalankan di Device Baru Setelah `git clone`

### Cara 1: Menggunakan Docker *(Direkomendasikan)*

Tidak perlu install PHP, Composer, Node.js, maupun PostgreSQL secara manual.

#### 1. Prasyarat
- **Git**
- **Docker Desktop** (Windows/macOS) atau **Docker Engine + Docker Compose** (Linux)

#### 2. Clone Repository
```bash
git clone https://github.com/falah-bit/sistem-monitoring-pesantren.git
cd sistem-monitoring-pesantren
```

#### 3. Siapkan File `.env`
- **Windows (PowerShell):**
  ```powershell
  Copy-Item .env.example .env
  ```
- **Linux / macOS / Git Bash:**
  ```bash
  cp .env.example .env
  ```
Buka `.env` dan isi `DB_PASSWORD` (misalnya `DB_PASSWORD=password_kuat_anda`). Nilai `DB_HOST=db` dan `APP_KEY` otomatis diatur oleh container saat pertama kali berjalan.

#### 4. Build & Jalankan Container
```bash
docker compose up -d --build
```

#### 5. Jalankan Migrasi & Seeder Data Demo *(Sekali di Awal)*
```bash
docker compose exec app php artisan migrate --seed
```

#### 6. Akses Aplikasi
Buka browser ke `http://localhost:8000`.

#### Perintah Harian Docker
- Matikan aplikasi (data database tetap tersimpan di volume `pgdata`):
  ```bash
  docker compose down
  ```
- Nyalakan kembali nanti:
  ```bash
  docker compose up -d
  ```
- Jalankan automated test di dalam container:
  ```bash
  docker compose exec -e APP_ENV=testing app php artisan test
  ```

---

### Cara 2: Instalasi Manual (Tanpa Docker)

#### 1. Prasyarat
Pastikan di perangkat baru sudah terpasang:
- **Git**
- **PHP >= 8.2** dengan ekstensi: `pdo_pgsql`, `pgsql`, `intl`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`
- **Composer**
- **Node.js & npm**
- **PostgreSQL**

#### 2. Clone Repository
```bash
git clone https://github.com/falah-bit/sistem-monitoring-pesantren.git
cd sistem-monitoring-pesantren
```

#### 3. Install Dependensi Backend & Frontend
```bash
composer install
npm install
```

#### 4. Siapkan File Environment (`.env`)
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

#### 5. Buat Database PostgreSQL & Atur `.env`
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

#### 6. Jalankan Migrasi & Seeder Data Demo
```bash
php artisan migrate --seed
```
Perintah ini akan membuat seluruh tabel database beserta role dan akun demo.

#### 7. Build Asset Frontend
- Untuk langsung menjalankan tanpa dev server terpisah:
  ```bash
  npm run build
  ```
- Atau jika sedang pengembangan aktif, jalankan di terminal terpisah:
  ```bash
  npm run dev
  ```

#### 8. Jalankan Server Aplikasi
```bash
php artisan serve
```
Buka browser dan akses `http://127.0.0.1:8000`.

---

## Deploy ke Cloud (Railway / Docker PaaS)

`Dockerfile` dan `docker/entrypoint.sh` sudah mendukung deploy ke platform seperti **Railway** atau **Render**:

- Otomatis mendengarkan env `PORT` dari platform (default `80` untuk lokal).
- Mendukung koneksi PostgreSQL lewat `DB_URL` (atau `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, serta `DB_SSLMODE=require` bila dibutuhkan).
- Variabel opsional saat startup container:
  - `RUN_MIGRATIONS=true` — menjalankan `php artisan migrate --force` otomatis saat start.
  - `RUN_SEED_ROLES=true` — mengisi role bawaan (`RoleSeeder`) tanpa akun demo.
  - `RUN_SEED_DEMO=true` — mengisi role dan seluruh akun/data demo (ubah ke `false` setelah deploy awal selesai).
- Di produksi, gunakan `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, dan `SESSION_DRIVER=database`.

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
