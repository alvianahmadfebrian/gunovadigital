<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function privacy(): View
    {
        return view('pages.legal', [
            'title' => 'Kebijakan Privasi',
            'subtitle' => 'Ketentuan pengelolaan data formulir konsultasi, kontak, dan informasi komunikasi resmi di situs GUNOVA DIGITAL.',
            'updatedAt' => 'Desember 2026',
            'sections' => [
                [
                    'heading' => '1. Data yang Dikumpulkan',
                    'paragraphs' => [
                        'Saat Anda mengisi formulir konsultasi atau kontak di situs GUNOVA DIGITAL, kami hanya mencatat informasi yang Anda kirimkan secara langsung, yaitu nama, alamat email, nomor WhatsApp, nama usaha atau instansi (jika diisi), serta rincian kebutuhan proyek atau produk yang ditanyakan.',
                    ],
                ],
                [
                    'heading' => '2. Tujuan Penggunaan Data',
                    'paragraphs' => [
                        'Informasi yang Anda kirimkan digunakan semata-mata untuk menanggapi pertanyaan produk, mendiskusikan ruang lingkup pengembangan sistem, menyusun proposal penawaran, serta memberikan dukungan implementasi.',
                        'GUNOVA DIGITAL tidak menjual, menyewakan, atau membagikan data kontak Anda kepada pihak ketiga di luar keperluan komunikasi dan pelaksanaan layanan terkait.',
                    ],
                ],
                [
                    'heading' => '3. Penyimpanan & Permintaan Penghapusan',
                    'paragraphs' => [
                        'Data permintaan konsultasi disimpan pada basis data internal selama diperlukan untuk keperluan tindak lanjut dan komunikasi proyek. Anda dapat meminta pembaruan atau penghapusan data kapan saja melalui email resmi '.config('gunova.contact.email').'.',
                    ],
                ],
            ],
        ]);
    }

    public function terms(): View
    {
        return view('pages.legal', [
            'title' => 'Syarat dan Ketentuan',
            'subtitle' => 'Ketentuan umum penggunaan situs company profile, katalog solusi, portofolio proyek, serta pengajuan konsultasi GUNOVA DIGITAL.',
            'updatedAt' => 'Desember 2026',
            'sections' => [
                [
                    'heading' => '1. Ruang Lingkup Situs & Katalog Solusi',
                    'paragraphs' => [
                        'Situs GUNOVA DIGITAL berfungsi sebagai media profil perusahaan, portofolio proyek, dan katalog informasi solusi digital. Spesifikasi fitur, teknologi yang digunakan, serta status ketersediaan masing-masing produk ditampilkan secara informatif pada halaman detail.',
                    ],
                ],
                [
                    'heading' => '2. Konsultasi & Pemesanan Proyek',
                    'paragraphs' => [
                        'Seluruh diskusi pengadaan lisensi produk maupun pengembangan sistem kustom dilakukan melalui jalur komunikasi langsung (formulir kontak website, email resmi, atau WhatsApp bisnis) sebelum kesepakatan ruang lingkup, estimasi biaya, dan jadwal kerja ditetapkan bersama klien.',
                    ],
                ],
                [
                    'heading' => '3. Cakupan Implementasi & Dukungan Teknis',
                    'paragraphs' => [
                        'Ketentuan implementasi, panduan instalasi, garansi perbaikan bug, serta ruang lingkup penyesuaian sistem diatur dalam perjanjian atau rincian paket implementasi yang disepakati bersama tim GUNOVA DIGITAL.',
                    ],
                ],
            ],
        ]);
    }

    public function license(): View
    {
        return view('pages.legal', [
            'title' => 'Informasi Lisensi Produk',
            'subtitle' => 'Penjelasan cakupan hak penggunaan, modifikasi, serta batasan distribusi ulang solusi digital GUNOVA DIGITAL.',
            'updatedAt' => 'Desember 2026',
            'sections' => [
                [
                    'heading' => '1. Lisensi Bisnis Tunggal (Standard)',
                    'paragraphs' => [
                        'Memberikan hak penggunaan untuk satu (1) entitas usaha atau satu (1) domain produksi milik klien. Klien berhak menyesuaikan kode sumber untuk kebutuhan alur kerja internal usahanya sendiri sesuai paket yang disepakati.',
                    ],
                ],
                [
                    'heading' => '2. Lisensi Multi-Cabang / Agensi (Extended)',
                    'paragraphs' => [
                        'Memberikan hak instalasi hingga lima (5) cabang operasional milik klien atau hingga lima (5) proyek implementasi klien oleh agensi/pengembang tanpa biaya lisensi tambahan per proyek dalam batas kuota tersebut.',
                    ],
                ],
                [
                    'heading' => '3. Batasan yang Tidak Diperkenankan',
                    'paragraphs' => [
                        'Tidak diperkenankan menjual ulang, membagikan secara gratis, mengunggah ke repositori publik, atau mendistribusikan ulang kode sumber asli GUNOVA DIGITAL sebagai produk template, starter kit, atau marketplace digital sejenis.',
                    ],
                ],
            ],
        ]);
    }
}
