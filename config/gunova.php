<?php

return [
    'brand' => [
        'name' => 'GUNOVA DIGITAL',
        'short_name' => 'GUNOVA',
        'tagline' => 'Studio Pengembang Produk & Solusi Digital Bisnis',
        'description' => 'GUNOVA DIGITAL merancang dan mengembangkan aplikasi bisnis, sistem informasi, dashboard administrasi, website template, dan source code siap pakai untuk mendukung operasional usaha yang terstruktur.',
        'logo' => '/images/gunova-logo.png',
        'mark' => '/images/gunova-mark.png',
        'year' => '2026',
    ],

    'contact' => [
        'email' => 'halo@gunovadigital.id',
        'support_email' => 'dukungan@gunovadigital.id',
        'whatsapp_number' => '6281234567890',
        'whatsapp_display' => '+62 812-3456-7890',
        'location' => 'Indonesia (Operasional Daring Nasional)',
        'hours' => 'Senin – Jumat, 09.00 – 17.00 WIB',
        'response_sla' => 'Balasan pertanyaan produk maksimal 1 hari kerja',
    ],

    'social' => [
        [
            'name' => 'GitHub',
            'handle' => '@gunovadigital',
            'url' => 'https://github.com/gunovadigital',
        ],
        [
            'name' => 'LinkedIn',
            'handle' => 'GUNOVA DIGITAL',
            'url' => 'https://linkedin.com/company/gunova-digital',
        ],
        [
            'name' => 'Instagram',
            'handle' => '@gunovadigital.id',
            'url' => 'https://instagram.com/gunovadigital.id',
        ],
    ],

    'licenses' => [
        'standard' => [
            'label' => 'Lisensi Bisnis Tunggal',
            'code' => 'standard',
            'summary' => 'Untuk penggunaan pada 1 entitas bisnis atau 1 domain produksi milik pembeli.',
            'includes' => [
                'Source code lengkap atau paket instalasi sesuai produk',
                'Dokumentasi instalasi & panduan pengguna (Bahasa Indonesia)',
                'Pembaruan minor & perbaikan bug selama 6 bulan',
                'Dukungan teknis instalasi awal via email/tiket',
            ],
        ],
        'extended' => [
            'label' => 'Lisensi Multi-Cabang / Agensi',
            'code' => 'extended',
            'summary' => 'Untuk implementasi multi-cabang atau pengembangan proyek klien internal tanpa dijual ulang sebagai produk sejenis.',
            'includes' => [
                'Seluruh cakupan Lisensi Bisnis Tunggal',
                'Hak instalasi hingga 5 cabang atau 5 proyek klien aktif',
                'Pembaruan fitur minor & keamanan selama 12 bulan',
                'Prioritas konsultasi penyesuaian alur & konfigurasi server',
            ],
        ],
    ],

    'simulation_notice' => 'Platform ini menampilkan alur pemesanan dan demo interaktif dalam mode simulasi. Integrasi payment gateway otomatis dan portal unduhan pelanggan dapat disambungkan pada tahap produksi.',

    'splash' => [
        'enabled' => true,
        'once_per_session' => true,
        'session_key' => 'gunova_splash_seen',
    ],
];
