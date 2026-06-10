@extends('layouts.public')

@section('title', 'Lapangan - Football of Sleman')
@section('description', 'Direktori lapangan sepak bola Kabupaten Sleman lengkap dengan fasilitas dan lokasi.')

@php
    $fields = [
        [
            'slug' => 'stadion-maguwoharjo',
            'name' => 'Stadion Maguwoharjo',
            'district' => 'Depok, Sleman',
            'type' => 'Premium',
            'surface' => 'Rumput Alami',
            'facility' => 'Tribun Utama',
            'image' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'slug' => 'stadion-tridadi-sleman',
            'name' => 'Lapangan Tridadi',
            'district' => 'Sleman, Sleman',
            'type' => 'Komunitas',
            'surface' => 'Rumput Alami',
            'facility' => 'Pencahayaan',
            'image' => 'https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'slug' => 'lapangan-raden-ronggo',
            'name' => 'Lapangan Raden Ronggo',
            'district' => 'Kalasan, Sleman',
            'type' => 'Latihan',
            'surface' => 'Sintetis',
            'facility' => 'Jogging Track',
            'image' => 'https://images.unsplash.com/photo-1518604666860-9ed391f76460?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'slug' => 'lapangan-pancasila-ugm',
            'name' => 'Lapangan Pancasila UGM',
            'district' => 'Depok, Sleman',
            'type' => 'Kampus',
            'surface' => 'Rumput Alami',
            'facility' => 'Fasilitas Kampus',
            'image' => 'https://images.unsplash.com/photo-1551958219-acbc608c6377?auto=format&fit=crop&w=900&q=85',
        ],
        [
            'slug' => 'lapangan-denggung',
            'name' => 'Lapangan Denggung',
            'district' => 'Sleman, Sleman',
            'type' => 'Ruang Publik',
            'surface' => 'Multi-fungsi',
            'facility' => 'Area Terbuka',
            'image' => null,
        ],
        [
            'slug' => 'minisoccer-condongcatur',
            'name' => 'Minisoccer Condongcatur',
            'district' => 'Depok, Sleman',
            'type' => 'Minisoccer',
            'surface' => 'Sintetis',
            'facility' => 'Kafe',
            'image' => null,
        ],
    ];
@endphp

@section('content')
    <section class="fose-container min-h-screen py-16 md:py-20">
        <div class="scroll-reveal mb-12 grid gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(320px,420px)] lg:items-end">
            <div>
                <p class="label-caps mb-4 text-secondary">Direktori FOSE</p>
                <h1 class="display-title mb-3 text-on-surface">Direktori Lapangan</h1>
                <p class="max-w-2xl text-lg leading-8 text-on-surface-variant">
                    Temukan lapangan sepak bola di Kabupaten Sleman berdasarkan wilayah, jenis rumput, dan fasilitas pendukung untuk latihan, turnamen, atau laga komunitas.
                </p>
            </div>

            <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_180px]">
                <label class="relative block">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input type="text" placeholder="Cari nama lapangan atau kecamatan..." class="w-full rounded border border-outline-variant bg-surface-container-lowest py-3 pl-10 pr-4 text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                </label>
                <select class="rounded border border-outline-variant bg-surface-container-lowest px-4 py-3 text-on-surface outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    @foreach (['Semua Kecamatan', 'Depok', 'Gamping', 'Mlati', 'Ngaglik', 'Prambanan'] as $district)
                        <option>{{ $district }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-8 flex flex-wrap gap-3">
            @foreach (['Semua', 'Rumput Alami', 'Sintetis', 'Pencahayaan', 'Tribun'] as $index => $filter)
                <button class="label-caps rounded {{ $index === 0 ? 'bg-primary text-on-primary' : 'border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary' }} px-4 py-2" type="button">
                    {{ $filter }}
                </button>
            @endforeach
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($fields as $field)
                <a href="{{ route('fields.show', $field['slug']) }}" class="fose-card scroll-reveal group block overflow-hidden rounded-lg hover:-translate-y-1 hover:border-primary hover:shadow-lg">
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
                            {{ $field['district'] }}
                        </p>
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <span class="rounded bg-surface-container-high px-3 py-2 text-on-surface-variant">{{ $field['surface'] }}</span>
                            <span class="rounded bg-surface-container-high px-3 py-2 text-on-surface-variant">{{ $field['facility'] }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <nav class="scroll-reveal mt-12 flex items-center justify-center gap-2" aria-label="Pagination">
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
