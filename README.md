# GUNOVA DIGITAL

Website resmi **Company Portfolio**, **Digital Product Showcase**, **Company Profile**, dan **Lead Generation** untuk **GUNOVA DIGITAL** — studio pengembang aplikasi web, sistem informasi, otomatisasi, aset digital, serta layanan konsultasi pengembangan perangkat lunak kustom.

## Batasan Ruang Lingkup & Konsep Bisnis

Situs ini hanya berfungsi sebagai media pengenalan brand, promosi produk dan layanan digital, etalase portofolio proyek, dan saluran konsultasi calon klien menuju formulir kontak (`/kontak`) maupun WhatsApp resmi.

- **Bukan marketplace / e-commerce transaksi online:** Dilarang menambahkan shopping cart, checkout, payment gateway, pembelian otomatis, atau portal unduhan pasca-bayar tanpa instruksi eksplisit.
- **Bukan platform aplikasi demo multi-produk:** Dilarang mengimplementasikan aplikasi demo produk, dashboard simulasi, atau sistem operasional ERP/CRM/POS/HRIS/LMS di dalam repositori ini. Implementasi produk utuh berada pada repositori masing-masing secara terpisah.
- **Representasi faktual tanpa data fiktif:** Solusi dipresentasikan lewat deskripsi, fitur, manfaat, target pengguna, status pengembangan jujur, dan CTA konsultasi—tanpa proyek atau pelanggan fiktif.

## Struktur Halaman Utama

- **Beranda (`/`)**: Splash screen, Hero *Isometric Core* (Inertia + React), 10 Kategori Solusi Digital, section Portofolio Proyek & Konsep Solusi dengan filter kategori (*Proyek Selesai*, *Tersedia*, *Dalam Pengembangan*, *Konsep Produk*, *Pengembangan Sesuai Permintaan*), Keunggulan Pengembangan (*Why Choose Us*), Profil Singkat, dan ajakan konsultasi.
- **Kontak (`/kontak`)**: Formulir konsultasi bisnis dan informasi jalur komunikasi resmi.

## Pengembangan & Pengujian

```powershell
node node_modules/typescript/bin/tsc --noEmit
node node_modules/vite/bin/vite.js build
php vendor/bin/pint --format agent
php artisan test --compact
```
