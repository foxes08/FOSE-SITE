@extends('layouts.public')

@section('title', 'Football of Sleman (FOSE)')
@section('description', 'Platform informasi sepak bola Kabupaten Sleman untuk berita, klub, lapangan, dan komunitas lokal.')

@php
    $news = [
        [
            'category' => 'Match Report',
            'time' => '2 Jam Lalu',
            'title' => 'Derby Sleman Berakhir Imbang 1-1 dalam Laga Sengit',
            'excerpt' => 'Pertandingan yang ditunggu-tunggu antara dua rival sekota berakhir tanpa pemenang setelah drama 90 menit.',
            'image' => 'https://images.unsplash.com/photo-1518091043644-c1d4457512c6?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'category' => 'Transfer',
            'time' => '5 Jam Lalu',
            'title' => 'Bursa Transfer Lokal Mulai Memanas Menjelang Putaran Kedua',
            'excerpt' => 'Beberapa klub elit mulai melakukan pergerakan strategis untuk memperkuat skuad mereka.',
            'image' => 'https://images.unsplash.com/photo-1526232761682-d26e03ac148e?auto=format&fit=crop&w=900&q=80',
        ],
        [
            'category' => 'Fasilitas',
            'time' => '1 Hari Lalu',
            'title' => 'Renovasi Lapangan Utama Selesai Sesuai Target',
            'excerpt' => 'Fasilitas baru siap digunakan untuk menyambut turnamen besar bulan depan dengan standar yang ditingkatkan.',
            'image' => 'https://images.unsplash.com/photo-1522778119026-d647f0596c20?auto=format&fit=crop&w=900&q=80',
        ],
    ];

    $clubs = [
        ['name' => 'Sleman United', 'district' => 'Depok', 'icon' => 'sports_soccer'],
        ['name' => 'Godean FC', 'district' => 'Godean', 'icon' => 'shield'],
        ['name' => 'Mlati Putra', 'district' => 'Mlati', 'icon' => 'groups'],
        ['name' => 'Kalasan City', 'district' => 'Kalasan', 'icon' => 'military_tech'],
    ];

    $fields = [
        ['slug' => 'stadion-mini-seyegan', 'name' => 'Stadion Mini Seyegan', 'district' => 'Seyegan, Sleman'],
        ['slug' => 'stadion-tridadi-sleman', 'name' => 'Lapangan Tridadi', 'district' => 'Sleman, Sleman'],
        ['slug' => 'lapangan-gayam', 'name' => 'Lapangan Gayam', 'district' => 'Gamping, Sleman'],
    ];

    $testimonials = [
        ['name' => 'Andi Wijaya', 'role' => 'Pelatih Sleman United', 'initial' => 'A', 'quote' => 'FOSE sangat membantu kami dalam mencari lawan tanding dan memantau perkembangan liga lokal.'],
        ['name' => 'Budi Santoso', 'role' => 'Pemain Amatir', 'initial' => 'B', 'quote' => 'Informasi lapangan sangat akurat. Booking jadi jauh lebih mudah lewat platform ini.'],
        ['name' => 'Citra Lestari', 'role' => 'Penggemar Sepak Bola', 'initial' => 'C', 'quote' => 'Berita sepak bola Sleman jadi lebih terpusat. Sangat informatif untuk penggemar lokal.'],
    ];
@endphp

@section('content')
    <section class="relative flex min-h-[600px] items-center overflow-hidden bg-surface-container-highest">
        <div class="absolute inset-0 bg-cover bg-center transition-transform duration-[10000ms] hover:scale-105" style="background-image: url('https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?auto=format&fit=crop&w=1800&q=85')"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-background via-background/85 to-background/35"></div>

        <div class="fose-container relative z-10 py-20">
            <div class="max-w-2xl">
                <p class="page-intro label-caps mb-4 text-secondary" style="--intro-delay: 60ms;">Football of Sleman</p>
                <h1 class="page-intro display-title mb-6 text-primary" style="--intro-delay: 140ms;">Bangkitkan Semangat Sepak Bola Sleman</h1>
                <p class="page-intro mb-8 text-lg leading-8 text-on-surface-variant" style="--intro-delay: 220ms;">
                    Platform informasi untuk berita, statistik, direktori klub, fasilitas lapangan, dan komunitas sepak bola Kabupaten Sleman.
                </p>
                <div class="page-intro flex flex-col gap-4 sm:flex-row" style="--intro-delay: 300ms;">
                    <a href="#berita" class="label-caps rounded bg-primary px-8 py-3 text-center text-on-primary hover:-translate-y-0.5 hover:bg-primary-container hover:shadow-lg">
                        Jelajahi Sekarang
                    </a>
                    <a href="{{ route('fields.index') }}" class="label-caps rounded border border-secondary bg-surface/70 px-8 py-3 text-center text-secondary backdrop-blur hover:-translate-y-0.5 hover:bg-secondary hover:text-on-primary hover:shadow-lg">
                        Lihat Lapangan
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="berita" class="fose-container py-16 md:py-20">
        <div class="scroll-reveal mb-8 flex items-end justify-between gap-6">
            <div>
                <h2 class="headline mb-2 text-on-surface">Berita Terbaru</h2>
                <p class="text-on-surface-variant">Update terkini dari lapangan Sleman.</p>
            </div>
            <a href="{{ route('news.index') }}" class="label-caps hidden items-center gap-1 text-secondary hover:text-primary md:flex">
                Lihat Semua <span class="material-symbols-outlined text-base">arrow_forward</span>
            </a>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @foreach ($news as $item)
                    <a href="{{ route('news.show', 'persikaba-menang-dramatis-atas-pss-sleman-b') }}" class="fose-card scroll-reveal group block overflow-hidden rounded-lg">
                    <div class="h-48 overflow-hidden bg-surface-container-high">
                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    <div class="p-6">
                        <div class="mb-3 flex items-center gap-2">
                            <span class="label-caps rounded bg-primary px-2 py-1 text-[10px] text-on-primary">{{ $item['category'] }}</span>
                            <span class="label-caps text-[10px] text-on-surface-variant">{{ $item['time'] }}</span>
                        </div>
                        <h3 class="mb-2 text-lg font-semibold leading-7 text-on-surface group-hover:text-primary">{{ $item['title'] }}</h3>
                        <p class="line-clamp-2 text-on-surface-variant">{{ $item['excerpt'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section id="klub" class="bg-surface-container-low py-16 md:py-20">
        <div class="fose-container">
            <div class="scroll-reveal mb-8 flex items-end justify-between gap-6">
                <div>
                    <h2 class="headline mb-2 text-on-surface">Klub Terbaru</h2>
                    <p class="text-on-surface-variant">Klub-klub yang baru bergabung di ekosistem FOSE.</p>
                </div>
                <a href="{{ route('clubs.index') }}" class="label-caps hidden items-center gap-1 text-secondary hover:text-primary md:flex">
                    Lihat Semua <span class="material-symbols-outlined text-base">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-2 gap-6 md:grid-cols-4">
                @foreach ($clubs as $club)
                    <a href="{{ route('clubs.show', 'ps-sleman-muda') }}" class="fose-card scroll-reveal group block rounded-lg p-6 text-center hover:border-primary">
                        <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-surface-container-high text-primary group-hover:bg-primary/10">
                            <span class="material-symbols-outlined text-4xl transition-transform group-hover:scale-110">{{ $club['icon'] }}</span>
                        </div>
                        <h3 class="font-bold text-on-surface group-hover:text-primary">{{ $club['name'] }}</h3>
                        <p class="text-sm text-on-surface-variant">{{ $club['district'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section id="lapangan" class="fose-container py-16 md:py-20">
        <div class="scroll-reveal mb-8 flex items-end justify-between gap-6">
            <div>
                <h2 class="headline mb-2 text-on-surface">Lapangan Terbaru</h2>
                <p class="text-on-surface-variant">Fasilitas olahraga terbaik di sekitar Anda.</p>
            </div>
            <a href="{{ route('fields.index') }}" class="label-caps hidden items-center gap-1 text-secondary hover:text-primary md:flex">
                Lihat Semua <span class="material-symbols-outlined text-base">arrow_forward</span>
            </a>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @foreach ($fields as $field)
                <article class="fose-card scroll-reveal group overflow-hidden rounded-lg">
                    <div class="flex h-48 items-center justify-center bg-surface-container-high text-on-surface-variant/30">
                        <span class="material-symbols-outlined text-6xl transition-transform duration-500 group-hover:scale-110">image</span>
                    </div>
                    <div class="p-6">
                        <h3 class="mb-1 font-bold text-on-surface group-hover:text-primary">{{ $field['name'] }}</h3>
                        <p class="mb-4 text-sm text-on-surface-variant">{{ $field['district'] }}</p>
                        <a href="{{ route('fields.show', $field['slug']) }}" class="label-caps block rounded border border-primary py-2 text-center text-primary hover:bg-primary hover:text-on-primary">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section id="testimoni" class="bg-surface-container-highest py-16 md:py-20">
        <div class="fose-container">
            <h2 class="headline scroll-reveal mb-8 text-center text-on-surface">Apa Kata Komunitas</h2>
            <div class="grid gap-6 md:grid-cols-3">
                @foreach ($testimonials as $testimonial)
                <article class="fose-card scroll-reveal rounded-lg p-6">
                        <div class="mb-4 flex text-primary">
                            @for ($i = 0; $i < 5; $i++)
                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1">star</span>
                            @endfor
                        </div>
                        <p class="mb-6 italic text-on-surface-variant">"{{ $testimonial['quote'] }}"</p>
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 font-bold text-primary">{{ $testimonial['initial'] }}</div>
                            <div>
                                <p class="font-bold text-on-surface">{{ $testimonial['name'] }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $testimonial['role'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="kontak" class="fose-container py-16 md:py-20">
        <div class="grid gap-8 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:items-start">
            <div class="scroll-reveal max-w-xl">
                <p class="label-caps mb-3 text-secondary">Hubungi FOSE</p>
                <h2 class="headline mb-4 text-on-surface">Kontak Cepat</h2>
                <p class="text-on-surface-variant">
                    Punya informasi pertandingan, data klub, atau saran untuk pengembangan FOSE? Kirimkan pesan Anda dan tim kami akan menindaklanjuti.
                </p>
                <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                    <a href="mailto:info@fose.id" class="flex items-center gap-3 rounded border border-outline-variant bg-surface-container-lowest p-4 text-on-surface hover:border-primary hover:text-primary">
                        <span class="material-symbols-outlined text-secondary">mail</span>
                        <span>
                            <span class="label-caps block text-on-surface-variant">Email</span>
                            <span class="font-semibold">info@fose.id</span>
                        </span>
                    </a>
                    <a href="{{ route('contact.index') }}" class="flex items-center gap-3 rounded border border-outline-variant bg-surface-container-lowest p-4 text-on-surface hover:border-primary hover:text-primary">
                        <span class="material-symbols-outlined text-secondary">arrow_forward</span>
                        <span>
                            <span class="label-caps block text-on-surface-variant">Halaman Kontak</span>
                            <span class="font-semibold">Form lengkap</span>
                        </span>
                    </a>
                </div>
            </div>
            <form class="fose-card scroll-reveal w-full rounded-lg p-6 md:p-8">
                <div class="mb-4">
                    <label class="label-caps mb-1 block text-on-surface-variant" for="name">Nama Lengkap</label>
                    <input id="name" type="text" placeholder="Masukkan nama Anda" class="w-full rounded border border-outline-variant bg-surface-container-lowest p-3 text-on-surface outline-none focus:border-primary focus:ring-4 focus:ring-primary/20">
                </div>
                <div class="mb-4">
                    <label class="label-caps mb-1 block text-on-surface-variant" for="message">Pesan</label>
                    <textarea id="message" rows="5" placeholder="Apa yang bisa kami bantu?" class="w-full resize-y rounded border border-outline-variant bg-surface-container-lowest p-3 text-on-surface outline-none focus:border-primary focus:ring-4 focus:ring-primary/20"></textarea>
                </div>
                <button class="label-caps w-full rounded bg-primary py-3 text-on-primary hover:-translate-y-0.5 hover:bg-primary-container hover:shadow-lg" type="button">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </section>
@endsection
