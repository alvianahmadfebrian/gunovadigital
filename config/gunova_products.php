<?php

return [
    'categories' => [
        [
            'slug' => 'aplikasi-website',
            'name' => 'Aplikasi Website',
            'summary' => 'Sistem operasional berbasis browser siap pakai untuk operasional kasir dan transaksi harian.',
        ],
        [
            'slug' => 'sistem-informasi',
            'name' => 'Sistem Informasi',
            'summary' => 'Pengelolaan inventaris, operasional cabang, klien, dan alur administrasi perusahaan.',
        ],
        [
            'slug' => 'website-template',
            'name' => 'Website Template',
            'summary' => 'Fondasi tampilan website perusahaan dengan struktur semantik dan responsif.',
        ],
        [
            'slug' => 'source-code',
            'name' => 'Source Code',
            'summary' => 'Basis kode modular siap dikembangkan tim teknis internal maupun agensi.',
        ],
        [
            'slug' => 'tools-bisnis',
            'name' => 'Tools Bisnis',
            'summary' => 'Perangkat bantu spesifik seperti penagihan, pencatatan faktur, dan utilitas operasional.',
        ],
    ],

    'products' => [
        [
            'slug' => 'kasirflow-pos',
            'name' => 'KasirFlow POS',
            'tagline' => 'Sistem Kasir & Manajemen Transaksi Ritel Berbasis Web',
            'category_slug' => 'aplikasi-website',
            'category_name' => 'Aplikasi Website',
            'price' => 1490000,
            'extended_price' => 2890000,
            'version' => 'v2.4.0',
            'updated_at' => 'Desember 2026',
            'sort_order' => 1,
            'is_featured_hero' => true,
            'is_featured_home' => true,
            'is_spotlight' => true,
            'has_demo' => true,
            'preview_type' => 'pos',
            'preview_images' => [
                [
                    'key' => 'register',
                    'title' => 'Antarmuka Kasir Utama',
                    'caption' => 'Tampilan layar transaksi cepat dengan pencarian SKU, kategori produk, dan ringkasan pembayaran.',
                    'image_path' => null,
                ],
                [
                    'key' => 'shift',
                    'title' => 'Laporan Shift & Tutup Kas',
                    'caption' => 'Rekap kas masuk, metode pembayaran tunai/non-tunai, serta selisih laci kasir per shift.',
                    'image_path' => null,
                ],
                [
                    'key' => 'receipt',
                    'title' => 'Pratinjau Struk Thermal 58mm/80mm',
                    'caption' => 'Format cetak struk yang ringkas dan dapat disesuaikan dengan identitas toko.',
                    'image_path' => null,
                ],
            ],
            'short_description' => 'Aplikasi kasir berbasis web untuk toko ritel, kafe, dan gerai usaha dengan pencatatan transaksi cepat, kontrol shift, dan sinkronisasi stok.',
            'full_description' => [
                'KasirFlow POS dirancang untuk usaha ritel, gerai makanan dan minuman, maupun toko serba ada yang membutuhkan pencatatan penjualan yang rapi tanpa bergantung pada perangkat keras khusus berbiaya tinggi.',
                'Seluruh alur kasir—mulai dari pemilihan produk, penerapan diskon, pembayaran terpisah, cetak struk thermal, hingga tutup shift harian—berjalan langsung di browser modern maupun tablet kasir.',
                'Setiap transaksi secara otomatis mengurangi jumlah persediaan barang dan mencatat riwayat pergerakan stok sehingga pemilik usaha dapat memantau kondisi penjualan dan stok secara sinkron.',
            ],
            'benefits' => [
                'Mengurangi kesalahan hitung manual dan selisih kas harian melalui rekap shift terstruktur.',
                'Dapat diakses dari laptop, komputer kasir, maupun tablet tanpa instalasi aplikasi desktop khusus.',
                'Sinkronisasi otomatis antara transaksi kasir dan saldo persediaan produk.',
                'Struktur kode bersih sehingga tim internal dapat menambahkan integrasi pembayaran tambahan.',
            ],
            'features' => [
                [
                    'title' => 'Layar Kasir Cepat & Dukungan Barcode',
                    'detail' => 'Pencarian produk instan berdasarkan nama atau kode SKU/barcode dengan pintasan keyboard.',
                ],
                [
                    'title' => 'Manajemen Shift & Rekonsiliasi Kas',
                    'detail' => 'Pencatatan modal awal kasir, pemasukan/pengeluaran kas kecil, dan laporan tutup shift.',
                ],
                [
                    'title' => 'Multi Metode Pembayaran',
                    'detail' => 'Mendukung pencatatan tunai, transfer bank, kartu debit, dan pembayaran QR statis/dinamis.',
                ],
                [
                    'title' => 'Pengaturan Pajak, Diskon, & Struk',
                    'detail' => 'Konfigurasi PPN opsional, diskon per item atau per transaksi, serta template struk 58mm/80mm.',
                ],
                [
                    'title' => 'Hak Akses Kasir, Supervisor, & Pemilik',
                    'detail' => 'Pembatasan otorisasi pembatalan transaksi (void) dan pengubahan harga.',
                ],
            ],
            'target_users' => [
                'Usaha ritel skala kecil hingga menengah',
                'Kafe, kedai kopi, dan restoran layanan cepat',
                'Toko kelontong modern dan minimarket mandiri',
                'Developer atau agensi yang mengerjakan sistem POS klien',
            ],
            'tech_stack' => ['Laravel 12/13', 'PHP 8.3+', 'MySQL / PostgreSQL', 'Tailwind CSS', 'Alpine / Vanilla JS'],
            'system_requirements' => [
                'PHP 8.3 atau lebih baru dengan ekstensi PDO, Mbstring, OpenSSL, GD/Imagick',
                'Database MySQL 8.0+ / MariaDB 10.6+ / PostgreSQL 15+',
                'Web server Nginx atau Apache pada VPS / Shared Hosting yang mendukung Composer',
                'Browser modern (Chrome, Edge, Safari, atau Firefox versi terbaru)',
            ],
            'included_files' => [
                'Paket source code lengkap aplikasi KasirFlow POS (terstruktur per modul)',
                'File skema migrasi database & data contoh awal (seeder)',
                'Panduan instalasi lokal dan deployment server produksi (PDF & Markdown)',
                'Template cetak struk 58mm dan 80mm siap pakai',
            ],
            'documentation_info' => 'Dilengkapi panduan instalasi langkah demi langkah dalam Bahasa Indonesia, konfigurasi environment (.env), setup printer thermal browser, dan struktur hak akses.',
            'license_info' => 'Tersedia dalam Lisensi Bisnis Tunggal (1 entitas usaha/domain) dan Lisensi Multi-Cabang/Agensi (hingga 5 cabang atau proyek klien). Tidak diperkenankan untuk dijual kembali sebagai produk template/POS generik.',
            'support_terms' => 'Dukungan teknis instalasi awal dan perbaikan bug kode sumber berlaku selama 6 bulan (Lisensi Tunggal) atau 12 bulan (Lisensi Multi-Cabang) melalui email resmi dukungan@gunovadigital.id pada jam kerja.',
            'faqs' => [
                [
                    'question' => 'Apakah KasirFlow POS membutuhkan perangkat kasir khusus?',
                    'answer' => 'Tidak. Aplikasi berjalan di browser modern pada komputer Windows/macOS, laptop, maupun tablet. Printer struk thermal USB/Bluetooth standar dapat digunakan melalui dialog cetak browser.',
                ],
                [
                    'question' => 'Apakah saya mendapatkan source code penuh?',
                    'answer' => 'Ya. Pembelian mencakup source code penuh tanpa enkripsi (ionCube/obfuscation) sehingga Anda dapat meng-hosting sendiri dan menyesuaikan modul sesuai kebutuhan usaha.',
                ],
                [
                    'question' => 'Apakah tersedia bantuan instalasi ke server?',
                    'answer' => 'Panduan instalasi lengkap disertakan dalam paket. Jika membutuhkan bantuan setup awal di VPS/hosting, tim dukungan kami membantu sesuai cakupan lisensi.',
                ],
            ],
        ],
        [
            'slug' => 'stoklogix-inventory',
            'name' => 'StokLogix Inventory',
            'tagline' => 'Sistem Manajemen Gudang, Mutasi Stok, & Pemasok',
            'category_slug' => 'sistem-informasi',
            'category_name' => 'Sistem Informasi',
            'price' => 1250000,
            'extended_price' => 2350000,
            'version' => 'v1.9.2',
            'updated_at' => 'November 2026',
            'sort_order' => 2,
            'is_featured_hero' => true,
            'is_featured_home' => true,
            'is_spotlight' => false,
            'has_demo' => true,
            'preview_type' => 'inventory',
            'preview_images' => [
                [
                    'key' => 'ledger',
                    'title' => 'Kartu Stok & Mutasi Barang',
                    'caption' => 'Pelacakan detail stok masuk, keluar, penyesuaian opname, serta sisa saldo per gudang.',
                    'image_path' => null,
                ],
                [
                    'key' => 'alerts',
                    'title' => 'Pemantauan Stok Minimum',
                    'caption' => 'Daftar prioritas barang mendekati batas minimum agar pengadaan dapat dijadwalkan tepat waktu.',
                    'image_path' => null,
                ],
            ],
            'short_description' => 'Sistem informasi manajemen gudang untuk mencatat penerimaan barang, pengeluaran stok, stok opname, dan histori supplier secara akurat.',
            'full_description' => [
                'StokLogix Inventory membantu perusahaan distribusi, toko grosir, dan unit operasional gudang menggantikan pencatatan spreadsheet yang rentan duplikasi maupun selisih data.',
                'Setiap perpindahan barang tercatat melalui dokumen penerimaan (inbound), pengeluaran (outbound), transfer antar gudang, serta penyesuaian stok opname dengan jejak audit pengguna yang jelas.',
            ],
            'benefits' => [
                'Mencegah kekosongan stok mendadak melalui indikator ambang batas minimum per SKU.',
                'Mempercepat proses stok opname berkala dengan lembar kerja terstruktur.',
                'Riwayat transaksi barang tersimpan rapi berdasarkan tanggal, dokumen referensi, dan penanggung jawab.',
            ],
            'features' => [
                [
                    'title' => 'Pencatatan Multi-Gudang & Lokasi Rak',
                    'detail' => 'Pemisahan stok per lokasi gudang lengkap dengan perpindahan antar lokasi.',
                ],
                [
                    'title' => 'Peringatan Stok Minimum Otomatis',
                    'detail' => 'Penandaan visual dan ringkasan barang yang perlu dipesan ulang ke pemasok.',
                ],
                [
                    'title' => 'Modul Pembelian & Data Pemasok',
                    'detail' => 'Pencatatan Purchase Order, penerimaan parsial, dan riwayat harga beli.',
                ],
                [
                    'title' => 'Ekspor Kartu Stok CSV/Excel & PDF',
                    'detail' => 'Laporan mutasi stok periodik siap unduh untuk keperluan audit internal.',
                ],
            ],
            'target_users' => [
                'Perusahaan distribusi dan perdagangan grosir',
                'Gudang bahan baku manufaktur ringan',
                'Bisnis ritel dengan lebih dari satu lokasi penyimpanan',
            ],
            'tech_stack' => ['Laravel 12/13', 'PHP 8.3+', 'MySQL / PostgreSQL', 'Tailwind CSS'],
            'system_requirements' => [
                'PHP 8.3+ dengan ekstensi standar Laravel',
                'Database MySQL 8.0+ atau PostgreSQL 15+',
                'Hosting VPS/Cloud atau shared hosting dengan akses PHP CLI',
            ],
            'included_files' => [
                'Source code lengkap StokLogix Inventory',
                'Migrasi database & contoh data SKU awal',
                'Dokumentasi teknis instalasi dan panduan operasional gudang',
            ],
            'documentation_info' => 'Tersedia panduan struktur tabel, alur pencatatan stok opname, dan konfigurasi peran admin gudang.',
            'license_info' => 'Mendukung Lisensi Bisnis Tunggal dan Lisensi Multi-Cabang/Agensi.',
            'support_terms' => 'Dukungan instalasi awal dan pembaruan bug selama 6 bulan untuk lisensi tunggal dan 12 bulan untuk lisensi multi-cabang.',
            'faqs' => [
                [
                    'question' => 'Apakah mendukung satuan beli dan satuan jual yang berbeda?',
                    'answer' => 'Ya, setiap produk dapat dikonfigurasi dengan konversi satuan dasar (misalnya dus ke pcs) agar pencatatan masuk dan keluar tetap konsisten.',
                ],
                [
                    'question' => 'Apakah histori stok opname dapat diaudit?',
                    'answer' => 'Setiap penyesuaian stok menyimpan selisih sistem vs fisik, alasan penyesuaian, waktu, dan akun operator yang mengesahkan.',
                ],
            ],
        ],
        [
            'slug' => 'bizcore-erp',
            'name' => 'BizCore ERP Ringkas',
            'tagline' => 'Sistem Informasi Operasional Klien, Penawaran, & Proyek',
            'category_slug' => 'sistem-informasi',
            'category_name' => 'Sistem Informasi',
            'price' => 1850000,
            'extended_price' => 3400000,
            'version' => 'v2.1.0',
            'updated_at' => 'Desember 2026',
            'sort_order' => 3,
            'is_featured_hero' => false,
            'is_featured_home' => true,
            'is_spotlight' => false,
            'has_demo' => true,
            'preview_type' => 'erp',
            'preview_images' => [
                [
                    'key' => 'overview',
                    'title' => 'Ringkasan Operasional & Penagihan',
                    'caption' => 'Pantau status proyek berjalan, nilai penawaran disetujui, dan jadwal tagihan klien.',
                    'image_path' => null,
                ],
                [
                    'key' => 'projects',
                    'title' => 'Papan Milestone Proyek & Klien',
                    'caption' => 'Pembagian tahap pekerjaan, tenggat, dan arsip dokumen kontrak per klien.',
                    'image_path' => null,
                ],
            ],
            'short_description' => 'Platform terpadu untuk perusahaan jasa, konsultan, dan agensi dalam mengelola data klien, penawaran harga, progres proyek, dan invoice.',
            'full_description' => [
                'BizCore ERP Ringkas dirancang khusus untuk perusahaan berbasis proyek dan layanan B2B yang sering kali terbebani oleh sistem ERP kompleks dengan fitur yang jarang terpakai.',
                'Fokus utama sistem ini adalah menyatukan alur komersial dari tahap prospek, penerbitan quotation, eksekusi milestone proyek, hingga penagihan bertahap dan pencatatan arus kas masuk.',
            ],
            'benefits' => [
                'Menyatukan alur penawaran, pengerjaan proyek, dan penagihan dalam satu basis data.',
                'Mengurangi keterlambatan penagihan termin melalui jadwal invoice yang terpantau.',
                'Memudahkan pimpinan memantau beban kerja tim dan status proyek aktif.',
            ],
            'features' => [
                [
                    'title' => 'Direktori Klien & Riwayat Komunikasi',
                    'detail' => 'Penyimpanan profil perusahaan klien, kontak PIC, dan seluruh dokumen terkait.',
                ],
                [
                    'title' => 'Generator Quotation ke Invoice',
                    'detail' => 'Konversi penawaran yang disetujui menjadi invoice termin secara otomatis tanpa input ulang.',
                ],
                [
                    'title' => 'Pelacakan Tahap Proyek & Tugas',
                    'detail' => 'Struktur milestone terukur beserta daftar tugas dan penanggung jawab.',
                ],
                [
                    'title' => 'Rekap Kas Masuk & Pengeluaran Proyek',
                    'detail' => 'Pencatatan biaya operasional per proyek untuk mengevaluasi margin aktual.',
                ],
            ],
            'target_users' => [
                'Studio kreatif, konsultan IT, dan agensi digital',
                'Perusahaan jasa kontraktor dan vendor korporasi',
                'Usaha kecil-menengah yang mengelola proyek klien berjangka',
            ],
            'tech_stack' => ['Laravel 12/13', 'PHP 8.3+', 'MySQL / PostgreSQL', 'Tailwind CSS', 'DomPDF'],
            'system_requirements' => [
                'PHP 8.3+ dengan ekstensi DOM, GD, Mbstring, dan PDO',
                'MySQL 8.0+ atau PostgreSQL 15+',
                'Memori PHP minimal 256MB untuk pembuatan dokumen PDF berlampiran',
            ],
            'included_files' => [
                'Source code lengkap BizCore ERP Ringkas',
                'Template PDF penawaran harga dan invoice profesional',
                'Panduan instalasi, konfigurasi SMTP email, dan dokumentasi peran pengguna',
            ],
            'documentation_info' => 'Dokumentasi lengkap mencakup skema database, penyesuaian kop surat PDF, serta panduan manajemen peran.',
            'license_info' => 'Tersedia Lisensi Bisnis Tunggal dan Lisensi Multi-Entitas.',
            'support_terms' => 'Termasuk dukungan instalasi awal dan perbaikan bug kode selama masa garansi lisensi.',
            'faqs' => [
                [
                    'question' => 'Apakah template PDF penawaran dan invoice bisa disesuaikan logonya?',
                    'answer' => 'Ya, pengaturan nama perusahaan, logo, alamat, nomor rekening, dan catatan pajak tersedia langsung di halaman pengaturan aplikasi.',
                ],
            ],
        ],
        [
            'slug' => 'gunova-admin-kit',
            'name' => 'Gunova Admin Kit',
            'tagline' => 'Source Code Dashboard Administrasi & RBAC Laravel',
            'category_slug' => 'source-code',
            'category_name' => 'Source Code',
            'price' => 690000,
            'extended_price' => 1390000,
            'version' => 'v1.6.0',
            'updated_at' => 'Desember 2026',
            'sort_order' => 4,
            'is_featured_hero' => false,
            'is_featured_home' => true,
            'is_spotlight' => false,
            'has_demo' => true,
            'preview_type' => 'admin-kit',
            'preview_images' => [
                [
                    'key' => 'dashboard',
                    'title' => 'Kerangka Dashboard & Navigasi Sidebar',
                    'caption' => 'Tata letak admin responsif dengan sidebar terstruktur, breadcrumb, dan ringkasan metrik.',
                    'image_path' => null,
                ],
                [
                    'key' => 'rbac',
                    'title' => 'Manajemen Peran & Log Aktivitas',
                    'caption' => 'Matriks izin akses pengguna serta pencatatan audit aktivitas sistem.',
                    'image_path' => null,
                ],
            ],
            'short_description' => 'Starter kit source code dashboard administrasi berbasis Laravel & Tailwind CSS dengan autentikasi, kontrol akses peran (RBAC), dan tabel data.',
            'full_description' => [
                'Gunova Admin Kit ditujukan bagi developer dan tim engineering yang ingin mempercepat tahap fondasi saat membangun sistem internal perusahaan maupun aplikasi SaaS.',
                'Alih-alih mengulang penulisan modul login, manajemen user, peran & izin akses, log aktivitas, dan komponen form standar, tim Anda dapat langsung berfokus pada logika inti bisnis.',
            ],
            'benefits' => [
                'Memangkas waktu inisiasi proyek aplikasi web hingga beberapa minggu kerja.',
                'Struktur Blade component dan controller mengikuti konvensi standar Laravel.',
                'Bebas dependensi UI berat sehingga mudah dipelihara jangka panjang.',
            ],
            'features' => [
                [
                    'title' => 'Autentikasi & Proteksi Keamanan Dasar',
                    'detail' => 'Halaman masuk, lupa kata sandi, pembaruan profil, serta proteksi rate-limiting.',
                ],
                [
                    'title' => 'Role-Based Access Control (RBAC)',
                    'detail' => 'Pengelolaan grup peran dan matriks permission per modul secara terstruktur.',
                ],
                [
                    'title' => 'Komponen Tabel Data & Filter',
                    'detail' => 'Pencarian, pengurutan kolom, paginasi server-side, dan ekspor CSV.',
                ],
                [
                    'title' => 'Audit Trail Aktivitas Sistem',
                    'detail' => 'Pencatatan perubahan data penting beserta alamat IP dan stempel waktu.',
                ],
            ],
            'target_users' => [
                'Fullstack developer Laravel dan tim engineering internal',
                'Software house dan agensi pengembang aplikasi kustom',
                'Startup yang membangun panel admin operasional tahap awal',
            ],
            'tech_stack' => ['Laravel 12/13', 'PHP 8.3+', 'Tailwind CSS v4', 'Vite', 'PHPUnit'],
            'system_requirements' => [
                'PHP 8.3+, Composer 2.x, Node.js 20+',
                'MySQL, PostgreSQL, atau SQLite untuk pengembangan lokal',
            ],
            'included_files' => [
                'Repositori source code lengkap beserta riwayat struktur folder bersih',
                'Test suite PHPUnit dasar untuk autentikasi dan RBAC',
                'Dokumentasi komponen UI dan panduan konvensi kode',
            ],
            'documentation_info' => 'Berisi panduan setup lokal, penambahan modul CRUD baru, dan pemanfaatan komponen Blade.',
            'license_info' => 'Lisensi Pengembang Tunggal atau Lisensi Tim/Agensi untuk proyek klien tidak terbatas pada satu brand template.',
            'support_terms' => 'Pembaruan kompatibilitas versi Laravel minor dan perbaikan bug selama 6 bulan.',
            'faqs' => [
                [
                    'question' => 'Apakah menggunakan Tailwind CSS versi terbaru?',
                    'answer' => 'Ya, Gunova Admin Kit telah dikonfigurasi menggunakan Tailwind CSS v4 dengan token CSS terpusat dan Vite.',
                ],
            ],
        ],
        [
            'slug' => 'corporategrid-template',
            'name' => 'CorporateGrid Web Template',
            'tagline' => 'Template Website Perusahaan Teknologi & B2B Geometris',
            'category_slug' => 'website-template',
            'category_name' => 'Website Template',
            'price' => 390000,
            'extended_price' => 790000,
            'version' => 'v1.4.0',
            'updated_at' => 'November 2026',
            'sort_order' => 5,
            'is_featured_hero' => false,
            'is_featured_home' => false,
            'is_spotlight' => false,
            'has_demo' => true,
            'preview_type' => 'corporate-template',
            'preview_images' => [
                [
                    'key' => 'landing',
                    'title' => 'Halaman Utama & Katalog Layanan',
                    'caption' => 'Grid editorial yang terstruktur dengan fokus pada kejelasan layanan dan kredibilitas B2B.',
                    'image_path' => null,
                ],
                [
                    'key' => 'detail',
                    'title' => 'Halaman Studi Kasus & Kontak',
                    'caption' => 'Susunan halaman studi kasus, profil perusahaan, dan formulir permintaan proposal.',
                    'image_path' => null,
                ],
            ],
            'short_description' => 'Template website profil perusahaan teknologi dan B2B dengan arsitektur HTML semantik, komponen modular, dan kecepatan muat optimal.',
            'full_description' => [
                'CorporateGrid Web Template disusun untuk perusahaan teknologi, konsultan teknik, dan penyedia layanan B2B yang membutuhkan tampilan web berwibawa tanpa ornamen berlebihan.',
                'Tersedia dalam dua format sekaligus: HTML/Tailwind statis dan paket view Laravel Blade sehingga mudah disesuaikan baik untuk situs statis maupun CMS.',
            ],
            'benefits' => [
                'Tata letak bersih dengan hierarki tipografi yang mudah dibaca di seluruh ukuran layar.',
                'Struktur heading dan metadata siap untuk optimasi mesin pencari (SEO).',
                'Ringan tanpa ketergantungan framework JavaScript yang kompleks.',
            ],
            'features' => [
                [
                    'title' => '7 Template Halaman Siap Pakai',
                    'detail' => 'Beranda, Layanan, Detail Layanan, Portofolio/Studi Kasus, Tentang Kami, Kontak, dan Legal.',
                ],
                [
                    'title' => 'Design Tokens Terpusat',
                    'detail' => 'Penggantian warna utama dan tipografi cukup dari satu blok variabel CSS.',
                ],
                [
                    'title' => 'Aksesibilitas & Navigasi Keyboard',
                    'detail' => 'Struktur landmark semantik, kontras teks terjaga, dan focus state yang jelas.',
                ],
            ],
            'target_users' => [
                'Perusahaan teknologi, konsultan, dan penyedia jasa B2B',
                'Web designer dan developer yang membangun profil perusahaan klien',
            ],
            'tech_stack' => ['HTML5 Semantik', 'Laravel Blade', 'Tailwind CSS v4', 'Vanilla JS'],
            'system_requirements' => [
                'Node.js 20+ untuk kompilasi aset CSS (atau gunakan berkas CSS terkompilasi yang disertakan)',
                'Dapat di-hosting di static hosting, shared hosting, maupun server Laravel',
            ],
            'included_files' => [
                'Paket template HTML statis + aset CSS terkompilasi',
                'Paket komponen & views Laravel Blade',
                'Panduan penyesuaian warna, font, dan deployment',
            ],
            'documentation_info' => 'Panduan singkat pengaturan warna brand, penggantian logo, dan publikasi ke server.',
            'license_info' => 'Lisensi Penggunaan Tunggal (1 domain) atau Lisensi Agensi (hingga 5 situs klien).',
            'support_terms' => 'Dukungan terkait struktur HTML/CSS dan perbaikan bug tampilan selama 6 bulan.',
            'faqs' => [
                [
                    'question' => 'Apakah bisa digunakan tanpa Laravel?',
                    'answer' => 'Ya. Paket unduhan menyertakan versi HTML statis siap unggah sekaligus versi Laravel Blade.',
                ],
            ],
        ],
        [
            'slug' => 'invoicemate-billing',
            'name' => 'InvoiceMate Billing',
            'tagline' => 'Aplikasi Penagihan, Faktur PDF, & Pantauan Piutang',
            'category_slug' => 'tools-bisnis',
            'category_name' => 'Tools Bisnis',
            'price' => 550000,
            'extended_price' => 1100000,
            'version' => 'v1.5.1',
            'updated_at' => 'November 2026',
            'sort_order' => 6,
            'is_featured_hero' => false,
            'is_featured_home' => false,
            'is_spotlight' => false,
            'has_demo' => true,
            'preview_type' => 'billing',
            'preview_images' => [
                [
                    'key' => 'invoices',
                    'title' => 'Daftar Faktur & Status Pembayaran',
                    'caption' => 'Pemantauan faktur lunas, menunggu pembayaran, dan melewati jatuh tempo dalam satu layar.',
                    'image_path' => null,
                ],
            ],
            'short_description' => 'Perangkat bantu bisnis berbasis web untuk menerbitkan faktur komersial, mencatat termin pembayaran, dan memantau piutang jatuh tempo.',
            'full_description' => [
                'InvoiceMate Billing membantu pelaku usaha kecil, vendor jasa, dan tim keuangan operasional mengelola proses penagihan secara lebih tertib dibanding membuat dokumen manual satu per satu.',
                'Sistem menghitung subtotal, pajak, potongan, serta sisa pembayaran parsial secara otomatis dan menghasilkan berkas PDF siap kirim kepada klien.',
            ],
            'benefits' => [
                'Penomoran faktur berurutan otomatis sesuai format tahun dan bulan perusahaan.',
                'Memudahkan pemantauan tagihan yang mendekati atau melewati tanggal jatuh tempo.',
                'Riwayat pembayaran cicilan/termin tersimpan rapi per nomor faktur.',
            ],
            'features' => [
                [
                    'title' => 'Pembuatan Faktur & Pembayaran Parsial',
                    'detail' => 'Catat uang muka (DP) dan pelunasan bertahap hingga status otomatis lunas.',
                ],
                [
                    'title' => 'Ekspor PDF & Tautan Pratinjau Klien',
                    'detail' => 'Hasilkan dokumen PDF bersih dengan rincian rekening transfer perusahaan.',
                ],
                [
                    'title' => 'Ringkasan Piutang Bulanan',
                    'detail' => 'Rekap total nilai tertagih, terbayar, dan tunggakan per periode.',
                ],
            ],
            'target_users' => [
                'Usaha jasa profesional dan konsultan independen',
                'Vendor pengadaan barang dan jasa B2B',
                'Tim keuangan usaha skala kecil hingga menengah',
            ],
            'tech_stack' => ['Laravel 12/13', 'PHP 8.3+', 'Tailwind CSS', 'DomPDF'],
            'system_requirements' => [
                'PHP 8.3+ dengan ekstensi DOM, GD, dan PDO',
                'MySQL / MariaDB / SQLite',
            ],
            'included_files' => [
                'Source code penuh InvoiceMate Billing',
                'Skema migrasi & template PDF faktur',
                'Panduan instalasi dan konfigurasi pajak/rekening',
            ],
            'documentation_info' => 'Panduan konfigurasi format penomoran faktur dan penyesuaian template PDF.',
            'license_info' => 'Tersedia dalam Lisensi Bisnis Tunggal dan Lisensi Multi-Cabang/Agensi.',
            'support_terms' => 'Dukungan instalasi awal dan perbaikan bug kode selama 6 bulan.',
            'faqs' => [
                [
                    'question' => 'Apakah mendukung pencatatan PPN atau potongan pajak?',
                    'answer' => 'Ya, persentase pajak dapat diatur per faktur atau dimatikan sepenuhnya untuk usaha non-PKP.',
                ],
            ],
        ],
    ],
];
