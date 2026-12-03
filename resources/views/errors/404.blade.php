@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan — GUNOVA DIGITAL')

@section('content')
    <section class="bg-white py-20 sm:py-28">
        <div class="max-w-xl mx-auto px-4 sm:px-6 text-center space-y-5">
            <span class="inline-block font-mono text-xs font-semibold uppercase tracking-widest text-blue-electric">
                Kesalahan 404
            </span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-navy">
                Halaman Tidak Ditemukan
            </h1>
            <p class="text-sm sm:text-base text-slate-dark leading-relaxed">
                Tautan yang Anda buka mungkin telah berpindah atau produk yang dicari sudah tidak tersedia. Silakan kembali ke beranda atau telusuri katalog kami.
            </p>
            <div class="pt-3 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-navy hover:bg-blue-deep rounded-xs">
                    Kembali ke Beranda
                </a>
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 text-sm font-semibold text-navy border border-border-strong hover:border-navy rounded-xs">
                    Lihat Katalog Produk
                </a>
            </div>
        </div>
    </section>
@endsection
