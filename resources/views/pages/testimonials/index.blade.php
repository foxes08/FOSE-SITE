@extends('layouts.public')

@section('title', 'Testimoni - Football of Sleman')
@section('description', 'Suara pemain, pelatih, manajer tim, dan penggemar sepak bola Sleman tentang FOSE.')

@php
    $testimonials = [
        [
            'rating' => 5,
            'time' => '2 Hari yang lalu',
            'title' => 'Platform yang Sangat Membantu',
            'quote' => 'FOSE membuat saya mudah menemukan lapangan yang kosong di sekitar Sleman. Sistem bookingnya cepat dan informasi klub lokal sangat lengkap. Sangat direkomendasikan untuk komunitas bola amatir.',
            'name' => 'Andi Saputra',
            'role' => 'Pemain Amatir',
            'initial' => 'A',
            'tone' => 'bg-secondary-container text-on-surface',
        ],
        [
            'rating' => 4,
            'time' => '1 Minggu yang lalu',
            'title' => 'Manajemen Tim Lebih Mudah',
            'quote' => 'Sebagai pelatih, fitur manajemen klub di FOSE sangat berguna untuk mengatur jadwal latihan dan memantau kehadiran pemain. Tampilan UI-nya bersih dan mudah dimengerti.',
            'name' => 'Budi Wibowo',
            'role' => 'Pelatih SSB',
            'initial' => 'B',
            'tone' => 'bg-surface-variant text-on-surface-variant',
        ],
        [
            'rating' => 5,
            'time' => '2 Minggu yang lalu',
            'title' => 'Informasi Turnamen Terkini',
            'quote' => 'Saya selalu pantau FOSE untuk info turnamen tarkam terbaru di area Sleman. Beritanya update dan sangat membantu tim kami untuk ikut kompetisi lokal.',
            'name' => 'Dimas Anggara',
            'role' => 'Manajer Tim',
            'initial' => 'D',
            'tone' => 'bg-primary text-on-primary',
        ],
        [
            'rating' => 4,
            'time' => '1 Bulan yang lalu',
            'title' => 'Aplikasi Solid',
            'quote' => 'Overall aplikasinya bagus. Mungkin bisa ditambah fitur statistik pemain untuk setiap turnamen agar lebih seru. Tapi untuk cari lapangan, ini juara.',
            'name' => 'Reza Pahlevi',
            'role' => 'Pengguna Aktif',
            'initial' => 'R',
            'tone' => 'bg-surface-container-high text-on-surface-variant',
        ],
    ];
@endphp

@section('content')
    <main class="fose-container py-16 md:py-20">
        <header class="scroll-reveal mx-auto mb-16 max-w-2xl text-center">
            <p class="label-caps mb-4 text-secondary">Testimoni FOSE</p>
            <h1 class="display-title mb-4 text-on-surface">Suara Komunitas</h1>
            <p class="mb-8 text-lg leading-8 text-on-surface-variant">
                Apa kata para pemain, pelatih, dan penggemar sepak bola di Sleman tentang pengalaman mereka bersama FOSE.
            </p>

            <div class="fose-card rounded-lg bg-surface-container-low p-6">
                <p class="mb-4 italic text-on-surface-variant">"Wajib login/register untuk memberikan testimoni."</p>
                <a href="{{ route('login') }}" class="label-caps inline-flex items-center gap-2 rounded bg-primary px-6 py-3 text-on-primary hover:-translate-y-0.5 hover:bg-primary-container hover:shadow-md">
                    <span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' 1">edit_square</span>
                    Tulis Testimoni
                </a>
            </div>
        </header>

        <section class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($testimonials as $testimonial)
                <article class="fose-card scroll-reveal group flex min-h-[360px] flex-col rounded-lg p-6 hover:-translate-y-1 hover:border-primary hover:shadow-lg">
                    <div class="mb-4 flex items-start justify-between gap-4">
                        <div class="flex text-primary">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' {{ $i <= $testimonial['rating'] ? 1 : 0 }}">star</span>
                            @endfor
                        </div>
                        <span class="label-caps text-right text-on-surface-variant">{{ $testimonial['time'] }}</span>
                    </div>

                    <h2 class="headline mb-3 text-on-surface group-hover:text-primary">{{ $testimonial['title'] }}</h2>
                    <p class="mb-6 flex-1 leading-7 text-on-surface-variant">"{{ $testimonial['quote'] }}"</p>

                    <div class="flex items-center gap-3 border-t border-surface-variant pt-4">
                        <div class="{{ $testimonial['tone'] }} flex h-10 w-10 items-center justify-center rounded-full font-bold transition-transform group-hover:scale-110">
                            {{ $testimonial['initial'] }}
                        </div>
                        <div>
                            <p class="font-bold text-on-surface">{{ $testimonial['name'] }}</p>
                            <p class="label-caps text-on-surface-variant">{{ $testimonial['role'] }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <nav class="scroll-reveal mt-12 flex items-center justify-center gap-2" aria-label="Pagination">
            <button class="flex h-9 w-9 items-center justify-center rounded border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary" type="button">
                <span class="material-symbols-outlined text-sm">chevron_left</span>
            </button>
            @foreach ([1, 2, 3] as $page)
                <button class="label-caps flex h-9 w-9 items-center justify-center rounded {{ $page === 1 ? 'bg-primary text-on-primary' : 'border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary' }}" type="button">{{ $page }}</button>
            @endforeach
            <button class="flex h-9 w-9 items-center justify-center rounded border border-outline-variant text-on-surface-variant hover:border-primary hover:text-primary" type="button">
                <span class="material-symbols-outlined text-sm">chevron_right</span>
            </button>
        </nav>
    </main>
@endsection
