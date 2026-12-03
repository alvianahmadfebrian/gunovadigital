@extends('layouts.app')

@section('title', $title.' — GUNOVA DIGITAL')
@section('meta_description', $subtitle)

@section('content')
    <section class="bg-surface-soft border-b border-border-hairline">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <span class="text-xs font-semibold uppercase tracking-wider text-blue-deep">Dokumen Resmi</span>
            <h1 class="font-display text-3xl font-bold text-navy mt-1.5">{{ $title }}</h1>
            <p class="mt-2 text-sm sm:text-base text-slate-dark leading-relaxed">{{ $subtitle }}</p>
            <p class="mt-3 text-xs font-mono text-slate">Pembaruan terakhir: {{ $updatedAt }}</p>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @foreach ($sections as $section)
                <div class="space-y-3 pb-6 border-b border-border-hairline last:border-b-0">
                    <h2 class="font-display text-lg font-bold text-navy">{{ $section['heading'] }}</h2>
                    @foreach ($section['paragraphs'] as $paragraph)
                        <p class="text-sm sm:text-base text-slate-dark leading-relaxed">{{ $paragraph }}</p>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
@endsection
