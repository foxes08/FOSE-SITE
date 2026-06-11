@extends('layouts.public')

@section('title', 'Lapangan - Football of Sleman')
@section('description', 'Direktori lapangan sepak bola Kabupaten Sleman lengkap dengan fasilitas dan lokasi.')

@php
    $fields = [
        [
            'slug' => 'stadion-maguwoharjo',
            'name' => 'Stadion Maguwoharjo',
            'district' => 'Depok',
            'type' => 'Premium',
            'surface' => 'Rumput Alami',
            'facility' => 'Tribun Utama',
            'image' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'slug' => 'stadion-tridadi-sleman',
            'name' => 'Lapangan Tridadi',
            'district' => 'Sleman',
            'type' => 'Komunitas',
            'surface' => 'Rumput Alami',
            'facility' => 'Pencahayaan',
            'image' => 'https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'slug' => 'lapangan-raden-ronggo',
            'name' => 'Lapangan Raden Ronggo',
            'district' => 'Kalasan',
            'type' => 'Latihan',
            'surface' => 'Sintetis',
            'facility' => 'Jogging Track',
            'image' => 'https://images.unsplash.com/photo-1518604666860-9ed391f76460?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'slug' => 'lapangan-pancasila-ugm',
            'name' => 'Lapangan Pancasila UGM',
            'district' => 'Depok',
            'type' => 'Kampus',
            'surface' => 'Rumput Alami',
            'facility' => 'Fasilitas Kampus',
            'image' => 'https://images.unsplash.com/photo-1551958219-acbc608c6377?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'slug' => 'lapangan-denggung',
            'name' => 'Lapangan Denggung',
            'district' => 'Sleman',
            'type' => 'Ruang Publik',
            'surface' => 'Multi-fungsi',
            'facility' => 'Area Terbuka',
            'image' => null,
        ],
        [
            'slug' => 'minisoccer-condongcatur',
            'name' => 'Minisoccer Condongcatur',
            'district' => 'Depok',
            'type' => 'Minisoccer',
            'surface' => 'Sintetis',
            'facility' => 'Kafe',
            'image' => null,
        ],
    ];

    $districts = collect($fields)->pluck('district')->unique()->sort()->values();
@endphp

@section('content')
    <section class="fose-container min-h-screen py-16 md:py-20" data-field-directory>
        <div class="page-intro mb-12 flex flex-col gap-6 md:flex-row md:items-end md:justify-between" style="--intro-delay: 40ms;">
            <div>
                <p class="label-caps mb-4 text-secondary">Direktori FOSE</p>
                <h1 class="display-title mb-3 text-on-surface">Direktori Lapangan</h1>
                <p class="max-w-2xl text-lg leading-8 text-on-surface-variant">
                    Temukan lapangan sepak bola di Kabupaten Sleman berdasarkan wilayah dan fasilitas pendukung untuk latihan, turnamen, atau laga komunitas.
                </p>
            </div>

            <label class="relative w-full md:w-80">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input type="search" data-field-search placeholder="Cari nama lapangan atau kecamatan..." class="w-full rounded border border-outline-variant bg-surface-container-lowest py-3 pl-10 pr-4 text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
            </label>
        </div>

        <div class="scroll-reveal mb-8 grid gap-4 md:grid-cols-[220px_minmax(0,1fr)] md:items-end" style="--reveal-delay: 80ms;">
            <div>
                <p class="label-caps mb-3 block text-on-surface-variant">Filter Kecamatan</p>
                <div class="relative" data-field-filter>
                    <button type="button" data-field-filter-trigger aria-haspopup="listbox" aria-expanded="false" class="club-filter-trigger group flex w-full items-center justify-between rounded border border-outline-variant bg-surface-container-lowest px-4 py-3 text-left text-on-surface shadow-sm outline-none hover:border-primary focus:border-primary focus:ring-2 focus:ring-primary/20">
                        <span data-field-filter-label class="club-filter-value block">Semua Kecamatan</span>
                        <span class="material-symbols-outlined club-filter-chevron text-on-surface-variant">expand_more</span>
                    </button>

                    <div class="club-filter-menu absolute left-0 top-[calc(100%+0.5rem)] z-20 hidden w-full overflow-hidden rounded-lg border border-outline-variant bg-surface-container-lowest shadow-[0_18px_45px_rgba(0,35,102,0.12)]" data-field-filter-menu>
                        <div class="max-h-80 overflow-y-auto py-2">
                            <button type="button" role="option" data-field-filter-option data-value="all" aria-selected="true" class="club-filter-option is-active flex w-full items-center justify-between px-4 py-3 text-left text-on-surface">
                                <span>Semua Kecamatan</span>
                                <span class="material-symbols-outlined text-base">check</span>
                            </button>
                            @foreach ($districts as $district)
                                <button type="button" role="option" data-field-filter-option data-value="{{ $district }}" aria-selected="false" class="club-filter-option flex w-full items-center justify-between px-4 py-3 text-left text-on-surface">
                                    <span>{{ $district }}</span>
                                    <span class="material-symbols-outlined text-base">check</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <p class="label-caps text-on-surface-variant md:text-right" data-field-filter-summary>
                Semua kecamatan
            </p>
        </div>

        <p class="label-caps mb-4 text-on-surface-variant" data-field-result-count>
            Menampilkan {{ count($fields) }} lapangan
        </p>

        <div class="min-h-[420px]" data-field-results-area>
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3" data-field-grid>
                @foreach ($fields as $field)
                    <a href="{{ route('fields.show', $field['slug']) }}" data-field-card data-name="{{ Str::lower($field['name']) }}" data-district="{{ $field['district'] }}" class="fose-card scroll-reveal group block overflow-hidden rounded-lg hover:border-primary" style="--reveal-delay: {{ min($loop->index * 90, 360) }}ms;">
                        <div class="relative h-56 overflow-hidden bg-surface-container-high">
                            @if ($field['image'])
                                <img src="{{ $field['image'] }}" alt="{{ $field['name'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-on-surface-variant/35">
                                    <span class="material-symbols-outlined text-7xl transition-transform duration-500 group-hover:scale-110">stadium</span>
                                </div>
                            @endif
                            <span class="label-caps absolute left-4 top-4 rounded bg-primary px-2 py-1 text-[10px] text-on-primary shadow-md">{{ $field['type'] }}</span>
                        </div>
                        <div class="p-6">
                            <h2 class="mb-2 text-xl font-bold leading-7 text-on-surface group-hover:text-primary">{{ $field['name'] }}</h2>
                            <p class="mb-5 flex items-center gap-2 text-sm text-on-surface-variant">
                                <span class="material-symbols-outlined text-base text-secondary">location_on</span>
                                {{ $field['district'] }}, Sleman
                            </p>
                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <span class="rounded bg-surface-container-high px-3 py-2 text-on-surface-variant">{{ $field['surface'] }}</span>
                                <span class="rounded bg-surface-container-high px-3 py-2 text-on-surface-variant">{{ $field['facility'] }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="fose-card mt-8 hidden rounded-lg p-8 text-center" data-field-empty>
                <span class="material-symbols-outlined mb-3 text-5xl text-outline-variant">search_off</span>
                <h2 class="headline mb-2 text-on-surface">Lapangan tidak ditemukan</h2>
                <p class="text-on-surface-variant">Coba pilih kecamatan lain atau gunakan kata kunci pencarian yang berbeda.</p>
            </div>
        </div>

        <nav class="scroll-reveal mt-12 hidden items-center justify-center gap-2" aria-label="Pagination" data-field-pagination style="--reveal-delay: 180ms;">
            <button class="flex h-10 w-10 items-center justify-center rounded border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary" type="button">
                <span class="material-symbols-outlined text-sm">chevron_left</span>
            </button>
            @foreach ([1, 2, 3] as $page)
                <button class="label-caps flex h-10 w-10 items-center justify-center rounded {{ $page === 1 ? 'bg-primary text-on-primary shadow-sm' : 'border border-outline-variant text-on-surface hover:border-primary hover:text-primary' }}" type="button">{{ $page }}</button>
            @endforeach
            <button class="flex h-10 w-10 items-center justify-center rounded border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary" type="button">
                <span class="material-symbols-outlined text-sm">chevron_right</span>
            </button>
        </nav>
    </section>
@endsection
