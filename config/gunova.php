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
        'email' => 'gunovadigital@gmail.com',
        'support_email' => 'gunovadigital@gmail.com',
        'whatsapp_number' => '6288907128113',
        'whatsapp_display' => '+62 889-0712-8113',
        'location' => 'Indonesia (Operasional Daring Nasional)',
        'hours' => 'Senin – Jumat, 09.00 – 17.00 WIB',
        'response_sla' => 'Balasan pertanyaan produk maksimal 1 hari kerja',
    ],

    'social' => [
        [
            'name' => 'Instagram',
            'handle' => '@gunovadigital',
            'url' => 'https://www.instagram.com/gunovadigital?bqrl=aXphZ2hwaDdyZTUw',
        ],
        [
            'name' => 'Facebook',
            'handle' => 'GUNOVA DIGITAL',
            'url' => 'https://www.facebook.com/share/1bGCotmzDe/',
        ],
        [
            'name' => 'TikTok',
            'handle' => '@gunovadigital',
            'url' => 'https://www.tiktok.com/@gunovadigital',
        ],
    ],

    'licenses' => [
        'standard' => [
            'label' => 'Lisensi Bisnis Tunggal',
            'code' => 'standard',
            'summary' => 'Untuk penggunaan pada 1 entitas bisnis atau 1 domain produksi milik klien.',
            'includes' => [
                'Source code lengkap atau paket instalasi sesuai ruang lingkup produk',
                'Dokumentasi instalasi & panduan pengguna (Bahasa Indonesia)',
                'Pembaruan minor & perbaikan bug selama 6 bulan',
                'Dukungan teknis instalasi awal via email/WhatsApp resmi',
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

    'splash' => [
        'enabled' => true,
        'once_per_session' => true,
        'session_key' => 'gunova_splash_seen',
    ],
];
