# Panduan Instalasi & Menjalankan Proyek GUNOVA DIGITAL

Dokumen ini menjelaskan langkah instalasi lokal, konfigurasi lingkungan, proses *build* aset frontend, hingga pengujian untuk repositori website **GUNOVA DIGITAL** (`Laravel + Inertia React + Tailwind CSS v4 + Vite`).

---

## 1. Kebutuhan Sistem (*Prerequisites*)

Pastikan perangkat Anda telah terpasang komponen berikut sebelum memulai:

- **PHP** `^8.3` (proyek ini dikembangkan dan diuji pada **PHP 8.5**) beserta ekstensi standar Laravel (`pdo_sqlite` atau `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`).
- **Composer** (v2 terbaru).
- **Node.js** & **npm** (untuk *build* Vite, React 19, Tailwind CSS v4, dan TypeScript).
- **Git** (untuk kloning repositori).
- *(Opsional — Windows)* **Laragon**, **Laravel Herd**, atau web server lokal serupa apabila ingin mengakses melalui virtual host seperti `http://gunova.test`, atau gunakan server bawaan `php artisan serve`.

---

## 2. Kloning Repositori

```powershell
git clone https://github.com/balBalle/GUNOVA.git gunova
cd gunova
```

---

## 3. Instalasi Cepat (*Automated Setup*)

Repositori menyediakan skrip `setup` di `composer.json`. Jika memakai **SQLite** (konfigurasi bawaan `.env.example`), buat berkas database kosong terlebih dahulu lalu jalankan skrip setup:

**Windows PowerShell:**
```powershell
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File -Path database\database.sqlite | Out-Null }
composer run setup
```

**macOS / Linux / Git Bash:**
```bash
touch database/database.sqlite
composer run setup
```

Skrip `composer run setup` akan menjalankan secara berurutan:
1. `composer install`
2. Menyalin `.env.example` menjadi `.env` (jika belum ada)
3. `php artisan key:generate`
4. `php artisan migrate --force`
5. `npm install --ignore-scripts` *(selaras dengan konfigurasi `.npmrc`)*
6. `npm run build`

---

## 4. Instalasi Manual (Langkah per Langkah)

Apabila Anda ingin mengatur langkah instalasi secara manual atau menggunakan database MySQL/MariaDB:

### A. Instalasi Dependensi PHP & Node.js
```powershell
composer install
npm install
```

> **Catatan:** Berkas `.npmrc` pada root proyek menetapkan `ignore-scripts=true`, sehingga skrip pasca-instalasi npm otomatis dinonaktifkan secara default demi keamanan.

### B. Konfigurasi `.env` & Kunci Aplikasi
Salin `.env.example` menjadi `.env`:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Sesuaikan nilai pada `.env` sesuai lingkungan Anda:

- **`APP_URL`**: Gunakan `http://localhost:8000` (jika memakai `php artisan serve`) atau `http://gunova.test` (jika memakai Laragon virtual host).
- **Database SQLite (bawaan `.env.example`):**
  ```env
  DB_CONNECTION=sqlite
  ```
  Pastikan berkas `database/database.sqlite` sudah dibuat:
  ```powershell
  New-Item -ItemType File -Path database\database.sqlite -Force | Out-Null
  ```
- **Database MySQL / MariaDB (opsional, misalnya pada Laragon):**
  ```env
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=gunova
  DB_USERNAME=root
  DB_PASSWORD=
  ```

### C. Migrasi Database
Jalankan migrasi untuk menyiapkan tabel bawaan Laravel (`users`, `cache`, `jobs`) serta tabel khusus aplikasi (`contact_inquiries`, `order_requests`):

```powershell
php artisan migrate
```

### D. Kompilasi Aset Frontend (*Vite*)
Untuk mem-*build* aset produksi (`Space Grotesk`, `Plus Jakarta Sans`, Tailwind CSS v4, dan bundel React/Inertia) ke `public/build/`:

```powershell
npm run build
```

---

## 5. Menjalankan Aplikasi Secara Lokal

### Opsi 1: Mode Development (*Hot Reload* Lengkap)
Jalankan skrip dev bawaan Laravel (`composer run dev` memanggil `php artisan dev`), atau jalankan dua terminal terpisah:

**Terminal 1 — Server Laravel** (tidak diperlukan jika memakai virtual host Laragon `http://gunova.test`):
```powershell
php artisan serve
```

**Terminal 2 — Vite Dev Server:**
```powershell
npm run dev
```

### Opsi 2: Menggunakan Build Produksi + Laragon / `php artisan serve`
Apabila Anda tidak menjalankan `npm run dev`, pastikan telah menjalankan `npm run build` sebelum membuka halaman agar Vite *manifest* (`public/build/manifest.json`) tersedia.

### Rute Halaman yang Tersedia
- **Beranda (`/`):** Landing page Inertia React (`Hero`, `Kategori Solusi`, `Project Portfolio`, `Why Choose Us`, `Development Process`, `Technology Stack`, `Service Plans`, `Call to Action`, `Footer`).
- **Kontak & Konsultasi (`/kontak`):** Formulir konsultasi dan informasi saluran komunikasi resmi.
- **Halaman Legal:** `/kebijakan-privasi`, `/syarat-ketentuan`, `/informasi-lisensi`.

---

## 6. Penyesuaian Data Brand & Katalog Produk

Informasi non-database aplikasi dikelola terpusat pada direktori `config/`:
- **`config/gunova.php`:** Pengaturan nama brand, deskripsi, email, nomor WhatsApp resmi, lokasi, jam operasional, akun media sosial, dan konfigurasi *splash screen*.
- **`config/gunova_products.php`:** Pengaturan 10 kategori produk digital dan daftar item etalase portofolio.

---

## 7. Pemeriksaan Kualitas & Pengujian

Sebelum melakukan *commit* atau *deployment*, jalankan pemeriksaan berikut:

```powershell
# 1. Pemeriksaan tipe TypeScript
npx tsc --noEmit

# 2. Build aset produksi Vite
npm run build

# 3. Code formatter PHP (Laravel Pint)
php vendor/bin/pint --format agent

# 4. Pengujian fitur & integrasi Laravel (PHPUnit)
php artisan test --compact
```

---

## 8. Pemecahan Masalah Umum (*Troubleshooting*)

- **Error `Unable to locate file in Vite manifest`:**
  Jalankan `npm run build` di root proyek, atau pastikan `npm run dev` sedang berjalan saat membuka halaman web.
- **Error migrasi SQLite (`Database file at path [...] does not exist`):**
  Pastikan berkas `database/database.sqlite` sudah dibuat di folder `database/`, atau ubah `DB_CONNECTION` di `.env` ke MySQL dan buat databasenya terlebih dahulu.
- **Perubahan tampilan React / CSS tidak muncul:**
  Hentikan dan jalankan ulang `npm run dev`, atau jalankan `npm run build` jika mengakses lewat build statis Laragon tanpa Vite dev server.
