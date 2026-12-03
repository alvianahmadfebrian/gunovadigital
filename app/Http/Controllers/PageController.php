<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about');
    }

    public function privacy(): View
    {
        return view('pages.legal', [
            'title' => 'Kebijakan Privasi',
            'subtitle' => 'Ketentuan pengelolaan data formulir kontak, simulasi pemesanan, dan informasi komunikasi di platform GUNOVA DIGITAL.',
            'updatedAt' => 'Desember 2026',
            'sections' => [
                [
                    'heading' => '1. Data yang Dikumpulkan',
                    'paragraphs' => [
                        'Saat Anda mengisi formulir konsultasi, kontak, atau simulasi pemesanan di situs GUNOVA DIGITAL, kami hanya mencatat data yang Anda kirimkan secara langsung, yaitu nama, alamat email, nomor WhatsApp, nama usaha (jika diisi), serta rincian kebutuhan atau produk yang dipilih.',
                    ],
                ],
                [
                    'heading' => '2. Tujuan Penggunaan Data',
                    'paragraphs' => [
                        'Informasi yang Anda kirimkan digunakan semata-mata untuk menanggapi pertanyaan produk, menyiapkan dokumen penawaran, mengirimkan paket lisensi atau dokumentasi produk yang dipesan, serta memberikan dukungan teknis instalasi sesuai ketentuan lisensi.',
                        'GUNOVA DIGITAL tidak menjual, menyewakan, atau membagikan data kontak Anda kepada pihak ketiga di luar keperluan pengiriman layanan terkait.',
                    ],
                ],
                [
                    'heading' => '3. Penyimpanan & Permintaan Penghapusan',
                    'paragraphs' => [
                        'Data permintaan konsultasi disimpan pada basis data internal selama diperlukan untuk keperluan komunikasi dan riwayat dukungan pelanggan. Anda dapat meminta pembaruan atau penghapusan data kapan saja melalui email resmi halo@gunovadigital.id.',
                    ],
                ],
            ],
        ]);
    }

    public function terms(): View
    {
        return view('pages.legal', [
            'title' => 'Syarat dan Ketentuan',
            'subtitle' => 'Ketentuan umum penggunaan situs, akses pratinjau demo, pemesanan produk digital, serta batasan tanggung jawab.',
            'updatedAt' => 'Desember 2026',
            'sections' => [
                [
                    'heading' => '1. Ruang Lingkup Produk Digital',
                    'paragraphs' => [
                        'Produk yang ditampilkan pada situs GUNOVA DIGITAL mencakup aplikasi web, sistem informasi, dashboard administrasi, website template, dan source code siap pakai. Spesifikasi teknis, teknologi yang digunakan, dan persyaratan server tercantum pada masing-masing halaman detail produk.',
                    ],
                ],
                [
                    'heading' => '2. Simulasi Demo & Pemesanan',
                    'paragraphs' => [
                        'Mode demo interaktif disediakan untuk memberi gambaran alur kerja antarmuka dan fitur utama sebelum pembelian. Saat ini alur checkout bekerja dalam mode pencatatan pesanan untuk dikonfirmasi bersama tim kami sebelum pengiriman berkas dan lisensi final.',
                    ],
                ],
                [
                    'heading' => '3. Sifat Produk Digital & Dukungan Teknis',
                    'paragraphs' => [
                        'Karena produk digital dikirimkan dalam bentuk source code atau berkas sistem yang dapat diunduh penuh, pembeli diharapkan meninjau demo, spesifikasi, dan persyaratan sistem terlebih dahulu sebelum melakukan transaksi. Dukungan teknis mencakup bantuan instalasi awal dan perbaikan bug sesuai masa berlaku lisensi yang tertera.',
                    ],
                ],
            ],
        ]);
    }

    public function license(): View
    {
        return view('pages.legal', [
            'title' => 'Informasi Lisensi Produk',
            'subtitle' => 'Penjelasan cakupan hak penggunaan, modifikasi, serta batasan distribusi ulang produk GUNOVA DIGITAL.',
            'updatedAt' => 'Desember 2026',
            'sections' => [
                [
                    'heading' => '1. Lisensi Bisnis Tunggal (Standard)',
                    'paragraphs' => [
                        'Memberikan hak penggunaan untuk satu (1) entitas usaha atau satu (1) domain produksi milik pembeli. Pembeli berhak memodifikasi source code untuk menyesuaikan alur kerja internal usahanya sendiri.',
                    ],
                ],
                [
                    'heading' => '2. Lisensi Multi-Cabang / Agensi (Extended)',
                    'paragraphs' => [
                        'Memberikan hak instalasi hingga lima (5) cabang operasional milik pembeli atau hingga lima (5) proyek implementasi klien oleh agensi/pengembang tanpa biaya lisensi tambahan per proyek dalam batas kuota tersebut.',
                    ],
                ],
                [
                    'heading' => '3. Batasan yang Tidak Diperkenankan',
                    'paragraphs' => [
                        'Pembeli tidak diperkenankan menjual ulang, membagikan secara gratis, mengunggah ke repositori publik, atau mendistribusikan ulang source code asli GUNOVA DIGITAL sebagai produk template, starter kit, atau marketplace digital sejenis.',
                    ],
                ],
            ],
        ]);
    }
}
