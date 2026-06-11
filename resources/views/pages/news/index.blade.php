@extends('layouts.public')

@section('title', 'Berita - Football of Sleman')
@section('description', 'Kabar terbaru dari sepak bola Kabupaten Sleman.')

@php
    $articles = [
        [
            'slug' => 'kemenangan-dramatis-fose-di-menit-akhir',
            'title' => 'Kemenangan Dramatis FOSE di Menit Akhir Bawa Tim Puncaki Klasemen',
            'excerpt' => 'Gol tendangan bebas di masa injury time memastikan tiga poin krusial dalam derbi lokal akhir pekan ini.',
            'category' => 'Pertandingan',
            'date' => '24 Okt 2024',
            'image' => 'https://images.unsplash.com/photo-1518091043644-c1d4457512c6?auto=format&fit=crop&w=1100&q=85',
            'featured' => true,
        ],
        [
            'slug' => 'pendaftaran-akademi-remaja-dibuka-bulan-depan',
            'title' => 'Pendaftaran Akademi Remaja Dibuka Bulan Depan',
            'excerpt' => 'FOSE membuka kesempatan bagi talenta muda untuk mengikuti program pembinaan berjenjang.',
            'category' => 'Lokal',
            'date' => '23 Okt 2024',
            'image' => 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?auto=format&fit=crop&w=900&q=85',
            'featured' => false,
        ],
        [
            'slug' => 'renovasi-lapangan-utama-memasuki-tahap-akhir',
            'title' => 'Renovasi Lapangan Utama Memasuki Tahap Akhir',
            'excerpt' => 'Fasilitas utama komunitas segera kembali dibuka dengan kualitas rumput dan pencahayaan yang lebih baik.',
            'category' => 'Fasilitas',
            'date' => '22 Okt 2024',
            'image' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?auto=format&fit=crop&w=900&q=85',
            'featured' => false,
        ],
        [
            'slug' => 'striker-baru-mulai-berlatih-bersama-skuad-utama',
            'title' => 'Striker Baru Mulai Berlatih Bersama Skuad Utama',
            'excerpt' => 'Pemain rekrutan anyar langsung bergabung dalam sesi latihan intensif jelang pertandingan tandang.',
            'category' => 'Transfer',
            'date' => '21 Okt 2024',
            'image' => 'https://images.unsplash.com/photo-1606925797300-0b35e9d1794e?auto=format&fit=crop&w=900&q=85',
            'featured' => false,
        ],
        [
            'slug' => 'bedah-taktik-formasi-baru-jelang-laga-tandang',
            'title' => 'Bedah Taktik: Formasi Baru Jelang Laga Tandang',
            'excerpt' => 'Tim pelatih menyiapkan variasi formasi untuk menekan lawan sejak fase build-up pertama.',
            'category' => 'Analisis',
            'date' => '20 Okt 2024',
            'image' => 'https://images.unsplash.com/photo-1518604666860-9ed391f76460?auto=format&fit=crop&w=900&q=85',
            'featured' => false,
        ],
    ];

    $popular = [
        ['title' => 'Jadwal Lengkap Turnamen Musim Panas 2024', 'reads' => '15 Ribu Pembaca'],
        ['title' => 'Wawancara Eksklusif: Visi Pelatih Kepala untuk Tim Utama', 'reads' => '12 Ribu Pembaca'],
        ['title' => '5 Pemain Muda yang Bersinar di Laga Terakhir', 'reads' => '9.5 Ribu Pembaca'],
        ['title' => 'Panduan Pembelian Tiket Musim Depan', 'reads' => '8 Ribu Pembaca'],
    ];
@endphp

@section('content')
    <section class="fose-container py-16 md:py-20" data-news-directory>
        <div class="page-intro mb-12" style="--intro-delay: 40ms;">
            <p class="label-caps mb-4 text-secondary">Football of Sleman</p>
            <h1 class="display-title mb-4 text-on-surface">Berita Terkini</h1>
            <p class="max-w-2xl text-lg leading-8 text-on-surface-variant">
                Kabar terbaru dari dunia sepak bola Sleman. Temukan update pertandingan, transfer pemain, dan liputan eksklusif klub lokal.
            </p>
        </div>

        <div class="grid gap-10 lg:grid-cols-[minmax(0,2fr)_minmax(300px,1fr)]">
            <div>
                <div class="scroll-reveal mb-6 flex flex-wrap gap-2 border-b border-outline-variant pb-4" style="--reveal-delay: 60ms;">
                    @foreach (['Semua', 'Pertandingan', 'Transfer', 'Lokal'] as $index => $filter)
                        <button class="label-caps rounded {{ $index === 0 ? 'bg-primary text-on-primary' : 'border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary' }} px-4 py-2" type="button">
                            {{ $filter }}
                        </button>
                    @endforeach
                </div>

                <p class="label-caps mb-4 text-on-surface-variant" data-news-result-count>
                    Menampilkan {{ count($articles) }} berita
                </p>

                <div class="min-h-[520px]" data-news-results-area>
                    <div class="grid gap-6 md:grid-cols-2" data-news-grid>
                        @foreach ($articles as $article)
                            <a href="{{ route('news.show', $article['slug']) }}" data-news-card class="fose-card scroll-reveal group block overflow-hidden rounded-lg hover:border-primary {{ $article['featured'] ? 'md:col-span-2' : '' }}" style="--reveal-delay: {{ min($loop->index * 90, 360) }}ms;">
                                <div class="relative overflow-hidden bg-surface-container-high {{ $article['featured'] ? 'h-72 md:h-80' : 'h-48' }}">
                                    <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                                    @if ($article['featured'])
                                        <span class="label-caps absolute left-4 top-4 rounded bg-primary px-2 py-1 text-[10px] text-on-primary shadow-md">Hot News</span>
                                    @endif
                                </div>
                                <div class="p-6">
                                    <div class="label-caps mb-2 flex items-center gap-2 text-on-surface-variant">
                                        <span>{{ $article['date'] }}</span>
                                        <span>•</span>
                                        <span class="text-primary">{{ $article['category'] }}</span>
                                    </div>
                                    <h2 class="{{ $article['featured'] ? 'headline' : 'text-lg font-bold leading-7' }} mb-2 text-on-surface group-hover:text-primary">{{ $article['title'] }}</h2>
                                    <p class="line-clamp-2 text-on-surface-variant">{{ $article['excerpt'] }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="fose-card mt-8 hidden rounded-lg p-8 text-center" data-news-empty>
                        <span class="material-symbols-outlined mb-3 text-5xl text-outline-variant">newsmode</span>
                        <h2 class="headline mb-2 text-on-surface">Belum ada berita</h2>
                        <p class="text-on-surface-variant">Filter yang dipilih belum memiliki artikel. Coba kategori lain untuk melihat berita terbaru.</p>
                    </div>
                </div>

                <nav class="scroll-reveal mt-12 hidden items-center justify-center gap-2" aria-label="Pagination" data-news-pagination style="--reveal-delay: 180ms;">
                    <button class="flex h-10 w-10 items-center justify-center rounded border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary" type="button">
                        <span class="material-symbols-outlined text-sm">chevron_left</span>
                    </button>
                    @foreach ([1, 2, 3] as $page)
                        <button class="label-caps flex h-10 w-10 items-center justify-center rounded {{ $page === 1 ? 'bg-primary text-on-primary shadow-sm' : 'border border-outline-variant text-on-surface hover:border-primary hover:text-primary' }}" type="button">
                            {{ $page }}
                        </button>
                    @endforeach
                    <span class="px-1 text-on-surface-variant">...</span>
                    <button class="label-caps flex h-10 w-10 items-center justify-center rounded border border-outline-variant text-on-surface hover:border-primary hover:text-primary" type="button">8</button>
                    <button class="flex h-10 w-10 items-center justify-center rounded border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary" type="button">
                        <span class="material-symbols-outlined text-sm">chevron_right</span>
                    </button>
                </nav>
            </div>

            <aside>
                <div class="scroll-reveal sticky top-28 rounded-lg bg-surface-container-high p-6" style="--reveal-delay: 120ms;">
                    <h2 class="headline mb-6 border-b border-primary pb-2 text-on-surface">Populer</h2>
                    <div class="space-y-5">
                        @foreach ($popular as $item)
                            <a href="{{ route('news.show', 'persikaba-menang-dramatis-atas-pss-sleman-b') }}" class="group -mx-2 flex gap-4 rounded-lg p-2 hover:bg-surface-container" style="transition-delay: {{ min($loop->index * 70, 210) }}ms;">
                                <span class="news-rank display-title leading-none group-hover:-translate-y-1 group-hover:text-primary">{{ $loop->iteration }}</span>
                                <span>
                                    <span class="block font-bold leading-6 text-on-surface group-hover:text-primary">{{ $item['title'] }}</span>
                                    <span class="label-caps mt-1 block text-on-surface-variant">{{ $item['reads'] }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
