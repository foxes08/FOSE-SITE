@extends('layouts.public')

@section('title', 'Klub - Football of Sleman')
@section('description', 'Direktori klub dan SSB sepak bola Kabupaten Sleman.')

@php
    $clubs = [
        ['slug' => 'ps-sleman-muda', 'name' => 'Sleman United', 'district' => 'Depok', 'icon' => 'sports_soccer', 'image' => 'https://images.unsplash.com/photo-1551958219-acbc608c6377?auto=format&fit=crop&w=500&q=80'],
        ['slug' => 'godean-fc', 'name' => 'Godean FC', 'district' => 'Godean', 'icon' => 'shield', 'image' => 'https://images.unsplash.com/photo-1553778263-73a83bab9b0c?auto=format&fit=crop&w=500&q=80'],
        ['slug' => 'putra-merapi', 'name' => 'Putra Merapi', 'district' => 'Pakem', 'icon' => 'sports_soccer', 'image' => 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?auto=format&fit=crop&w=500&q=80'],
        ['slug' => 'gamping-raya', 'name' => 'Gamping Raya', 'district' => 'Gamping', 'icon' => 'shield', 'image' => 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?auto=format&fit=crop&w=500&q=80'],
        ['slug' => 'kalasan-muda', 'name' => 'Kalasan Muda', 'district' => 'Kalasan', 'icon' => 'sports_soccer', 'image' => null],
        ['slug' => 'ngaglik-fc', 'name' => 'Ngaglik FC', 'district' => 'Ngaglik', 'icon' => 'shield', 'image' => null],
        ['slug' => 'seyegan-boys', 'name' => 'Seyegan Boys', 'district' => 'Seyegan', 'icon' => 'groups', 'image' => null],
        ['slug' => 'prambanan-city', 'name' => 'Prambanan City', 'district' => 'Prambanan', 'icon' => 'military_tech', 'image' => null],
    ];

    $districts = collect($clubs)->pluck('district')->unique()->sort()->values();
@endphp

@section('content')
    <section class="fose-container min-h-screen py-16 md:py-20" data-club-directory>
        <div class="scroll-reveal mb-12 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="label-caps mb-4 text-secondary">Direktori FOSE</p>
                <h1 class="display-title mb-3 text-on-surface">Klub Anggota</h1>
                <p class="max-w-2xl text-lg leading-8 text-on-surface-variant">
                    Jelajahi direktori resmi klub-klub sepak bola yang bernaung di bawah Football of Sleman. Temukan tim berdasarkan wilayah kecamatan.
                </p>
            </div>
            <div class="relative w-full md:w-80">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input type="search" data-club-search placeholder="Cari nama klub atau kecamatan..." class="w-full rounded border border-outline-variant bg-surface-container-lowest py-3 pl-10 pr-4 text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
            </div>
        </div>

        <div class="mb-8 grid gap-4 md:grid-cols-[220px_minmax(0,1fr)] md:items-end">
            <div>
                <p class="label-caps mb-3 block text-on-surface-variant">Filter Kecamatan</p>
                <div class="relative" data-club-filter>
                    <button type="button" data-club-filter-trigger aria-haspopup="listbox" aria-expanded="false" class="club-filter-trigger group flex w-full items-center justify-between rounded border border-outline-variant bg-surface-container-lowest px-4 py-3 text-left text-on-surface shadow-sm outline-none hover:border-primary focus:border-primary focus:ring-2 focus:ring-primary/20">
                        <span>
                            <span class="label-caps mb-1 block text-on-surface-variant">Kecamatan</span>
                            <span data-club-filter-label class="block text-lg font-medium leading-6">Semua Kecamatan</span>
                        </span>
                        <span class="material-symbols-outlined club-filter-chevron text-on-surface-variant">expand_more</span>
                    </button>

                    <div class="club-filter-menu absolute left-0 top-[calc(100%+0.5rem)] z-20 hidden w-full overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest shadow-[0_18px_45px_rgba(0,35,102,0.12)]" data-club-filter-menu>
                        <div class="max-h-80 overflow-y-auto py-2">
                            <button type="button" role="option" data-club-filter-option data-value="all" aria-selected="true" class="club-filter-option is-active flex w-full items-center justify-between px-4 py-3 text-left text-on-surface">
                                <span>Semua Kecamatan</span>
                                <span class="material-symbols-outlined text-base">check</span>
                            </button>
                            @foreach ($districts as $district)
                                <button type="button" role="option" data-club-filter-option data-value="{{ $district }}" aria-selected="false" class="club-filter-option flex w-full items-center justify-between px-4 py-3 text-left text-on-surface">
                                    <span>{{ $district }}</span>
                                    <span class="material-symbols-outlined text-base">check</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <p class="label-caps text-on-surface-variant md:text-right" data-club-filter-summary>
                Semua kecamatan
            </p>
        </div>

        <p class="label-caps mb-4 text-on-surface-variant" data-club-result-count>
            Menampilkan {{ count($clubs) }} klub
        </p>

        <div class="min-h-[420px]" data-club-results-area>
            <div class="grid grid-cols-2 gap-6 md:grid-cols-3 lg:grid-cols-4" data-club-grid>
                @foreach ($clubs as $club)
                    <a href="{{ route('clubs.show', $club['slug']) }}" data-club-card data-name="{{ Str::lower($club['name']) }}" data-district="{{ $club['district'] }}" class="fose-card scroll-reveal group flex flex-col items-center rounded-lg p-6 text-center hover:-translate-y-1 hover:border-primary hover:shadow-lg">
                        <div class="mb-4 flex h-24 w-24 items-center justify-center overflow-hidden rounded-full border border-outline-variant bg-surface-container">
                            @if ($club['image'])
                                <img src="{{ $club['image'] }}" alt="{{ $club['name'] }} logo" class="h-full w-full object-cover">
                            @else
                                <span class="material-symbols-outlined text-4xl text-outline-variant transition-transform group-hover:scale-110 group-hover:text-primary">{{ $club['icon'] }}</span>
                            @endif
                        </div>
                        <h2 class="font-bold text-on-surface group-hover:text-primary">{{ $club['name'] }}</h2>
                        <p class="label-caps mt-2 text-on-surface-variant">Kec. {{ $club['district'] }}</p>
                    </a>
                @endforeach
            </div>

            <div class="fose-card mt-8 hidden rounded-lg p-8 text-center" data-club-empty>
                <span class="material-symbols-outlined mb-3 text-5xl text-outline-variant">search_off</span>
                <h2 class="headline mb-2 text-on-surface">Klub tidak ditemukan</h2>
                <p class="text-on-surface-variant">Coba pilih kecamatan lain atau gunakan kata kunci pencarian yang berbeda.</p>
            </div>
        </div>

        <noscript>
            <div class="mt-10 space-y-8">
                @foreach ($districts as $district)
                    <section>
                        <h2 class="headline mb-4 text-primary">Kecamatan {{ $district }}</h2>
                        <div class="grid grid-cols-2 gap-6 md:grid-cols-3 lg:grid-cols-4">
                            @foreach (collect($clubs)->where('district', $district) as $club)
                                <a href="{{ route('clubs.show', $club['slug']) }}" class="fose-card flex flex-col items-center rounded-lg p-6 text-center">
                                    <span class="material-symbols-outlined mb-3 text-4xl text-primary">{{ $club['icon'] }}</span>
                                    <span class="font-bold text-on-surface">{{ $club['name'] }}</span>
                                    <span class="label-caps mt-2 text-on-surface-variant">Kec. {{ $club['district'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        </noscript>

        <nav class="mt-12 hidden items-center justify-center gap-2" aria-label="Pagination" data-club-pagination>
            <button class="flex h-10 w-10 items-center justify-center rounded border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary" type="button">
                <span class="material-symbols-outlined">chevron_left</span>
            </button>
            @foreach ([1, 2, 3] as $page)
                <button class="label-caps flex h-10 w-10 items-center justify-center rounded {{ $page === 1 ? 'bg-primary text-on-primary' : 'border border-outline-variant text-on-surface hover:border-primary hover:text-primary' }}" type="button">{{ $page }}</button>
            @endforeach
            <button class="flex h-10 w-10 items-center justify-center rounded border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary" type="button">
                <span class="material-symbols-outlined">chevron_right</span>
            </button>
        </nav>
    </section>
@endsection
