@extends('layouts.public')

@section('title', 'Stadion Tridadi Sleman - Football of Sleman')
@section('description', 'Detail fasilitas, jadwal operasional, kontak, dan klub pengguna Stadion Tridadi Sleman.')

@php
    $facilities = [
        'Rumput Sintetis Standar FIFA',
        'Tribun Penonton Kapasitas 5000',
        'Ruang Ganti Pemain VIP',
        'Lampu Sorot LED untuk Laga Malam',
        'Area Parkir Luas',
    ];

    $clubs = [
        [
            'name' => 'PSS Sleman',
            'slug' => 'ps-sleman-muda',
            'image' => 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?auto=format&fit=crop&w=500&q=80',
            'icon' => 'shield',
        ],
        [
            'name' => 'Sleman United',
            'slug' => 'godean-fc',
            'image' => 'https://images.unsplash.com/photo-1551958219-acbc608c6377?auto=format&fit=crop&w=500&q=80',
            'icon' => 'sports_soccer',
        ],
        [
            'name' => 'PS HW Sleman',
            'slug' => 'prambanan-city',
            'image' => null,
            'icon' => 'military_tech',
        ],
    ];

    $hours = [
        ['day' => 'Senin-Jumat', 'time' => '06:00 - 22:00'],
        ['day' => 'Sabtu', 'time' => '06:00 - 23:00'],
        ['day' => 'Minggu', 'time' => '06:00 - 18:00'],
    ];

    $gallery = [
        'https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?auto=format&fit=crop&w=1200&q=85',
        'https://images.unsplash.com/photo-1522778119026-d647f0596c20?auto=format&fit=crop&w=800&q=85',
        'https://images.unsplash.com/photo-1518091043644-c1d4457512c6?auto=format&fit=crop&w=800&q=85',
    ];
@endphp

@section('content')
    <main class="fose-container py-16 md:py-20">
        <section class="scroll-reveal mb-12">
            <a href="{{ route('fields.index') }}" class="label-caps mb-6 inline-flex items-center gap-2 text-secondary hover:text-primary">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                Kembali ke Direktori
            </a>

            <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_360px] lg:items-end">
                <div>
                    <p class="label-caps mb-4 text-secondary">Detail Lapangan</p>
                    <h1 class="display-title mb-4 text-primary">Stadion Tridadi Sleman</h1>
                    <p class="mb-5 flex items-center gap-2 text-lg text-on-surface-variant">
                        <span class="material-symbols-outlined text-secondary">location_on</span>
                        Kecamatan Sleman, Kabupaten Sleman
                    </p>
                    <p class="max-w-3xl text-lg leading-8 text-on-surface-variant">
                        Stadion Tridadi menjadi salah satu pusat aktivitas sepak bola komunitas di Sleman. Fasilitas ini mendukung latihan rutin, pertandingan persahabatan, turnamen lokal, dan kegiatan pembinaan usia muda.
                    </p>
                </div>

                <div class="fose-card rounded-lg bg-surface-container-low p-6">
                    <h2 class="headline mb-4 text-on-surface">Info Kontak</h2>
                    <div class="space-y-4 text-on-surface">
                        <p class="flex gap-3">
                            <span class="material-symbols-outlined text-secondary">pin_drop</span>
                            <span>Jl. Magelang Km 10, Tridadi, Sleman, DI Yogyakarta</span>
                        </p>
                        <p class="flex gap-3">
                            <span class="material-symbols-outlined text-secondary">person</span>
                            <span>Budi Santoso</span>
                        </p>
                        <p class="flex gap-3">
                            <span class="material-symbols-outlined text-secondary">call</span>
                            <span>0812-3456-7890</span>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="scroll-reveal mb-12 grid gap-4 md:grid-cols-3">
            @foreach ($gallery as $image)
                <div class="overflow-hidden rounded-lg bg-surface-container-high {{ $loop->first ? 'md:col-span-2 md:row-span-2' : '' }}">
                    <img src="{{ $image }}" alt="Galeri Stadion Tridadi Sleman {{ $loop->iteration }}" class="h-full min-h-56 w-full object-cover">
                </div>
            @endforeach
        </section>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(300px,1fr)]">
            <div class="space-y-6">
                <section class="fose-card scroll-reveal rounded-lg p-6">
                    <h2 class="headline mb-5 border-b border-outline-variant pb-3 text-primary">Fasilitas Lapangan</h2>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($facilities as $facility)
                            <div class="flex items-center gap-3 rounded bg-surface-container-high px-4 py-3 text-on-surface">
                                <span class="material-symbols-outlined text-secondary">check_circle</span>
                                <span>{{ $facility }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="fose-card scroll-reveal rounded-lg p-6">
                    <h2 class="headline mb-5 border-b border-outline-variant pb-3 text-primary">Klub Pengguna Homebase</h2>
                    <div class="grid gap-4 sm:grid-cols-3">
                        @foreach ($clubs as $club)
                            <a href="{{ route('clubs.show', $club['slug']) }}" class="group rounded-lg border border-outline-variant bg-surface-container-low p-4 hover:-translate-y-0.5 hover:border-primary hover:shadow-md">
                                <div class="mb-4 flex h-16 w-16 items-center justify-center overflow-hidden rounded-full border border-outline-variant bg-surface mx-auto sm:mx-0">
                                    @if ($club['image'])
                                        <img src="{{ $club['image'] }}" alt="{{ $club['name'] }} logo" class="h-full w-full object-cover">
                                    @else
                                        <span class="material-symbols-outlined text-3xl text-outline-variant transition-transform group-hover:scale-110 group-hover:text-primary">{{ $club['icon'] }}</span>
                                    @endif
                                </div>
                                <span class="block font-bold text-on-surface group-hover:text-primary">{{ $club['name'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>

                <section class="fose-card scroll-reveal rounded-lg p-6">
                    <h2 class="headline mb-5 border-b border-outline-variant pb-3 text-primary">Lokasi</h2>
                    <div
                        class="map-surface overflow-hidden rounded-lg border border-outline-variant"
                        data-map
                        data-map-lat="-7.718356"
                        data-map-lng="110.350295"
                        data-map-zoom="15"
                        data-map-title="Stadion Tridadi Sleman"
                        data-map-subtitle="Jl. Magelang Km 10, Tridadi, Sleman"
                    ></div>
                </section>
            </div>

            <aside class="space-y-6">
                <section class="fose-card scroll-reveal rounded-lg bg-surface-container-low p-6">
                    <h2 class="headline mb-5 text-on-surface">Jam Operasional</h2>
                    <div class="space-y-3">
                        @foreach ($hours as $hour)
                            <div class="flex items-center justify-between gap-4 border-b border-outline-variant pb-3 last:border-0 last:pb-0">
                                <span class="font-semibold text-on-surface">{{ $hour['day'] }}</span>
                                <span class="label-caps text-secondary">{{ $hour['time'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            </aside>
        </div>
    </main>
@endsection
