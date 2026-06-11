@extends('layouts.public')

@section('title', 'Persikaba Menang Dramatis atas PSS Sleman B - Football of Sleman')
@section('description', 'Gol telat dari striker andalan mengamankan tiga poin krusial dalam derbi lokal Sleman.')

@section('content')
    <article class="fose-container max-w-4xl py-16 md:py-20">
        <a href="{{ route('news.index') }}" class="label-caps mb-6 inline-flex items-center gap-2 text-secondary hover:text-primary">
            <span class="material-symbols-outlined text-base">arrow_back</span>
            Kembali ke Berita
        </a>

        <header class="scroll-reveal mb-8 text-center">
            <div class="mb-4 flex items-center justify-center gap-2">
                <span class="label-caps rounded border border-outline-variant bg-surface-container-high px-3 py-1 text-secondary">Match Report</span>
                <span class="label-caps text-on-surface-variant">•</span>
                <time class="label-caps text-on-surface-variant" datetime="2024-05-15">15 Mei 2024</time>
            </div>
            <h1 class="display-title mx-auto mb-6 max-w-3xl text-on-surface">Persikaba Menang Dramatis atas PSS Sleman B di Menit Akhir</h1>
            <p class="mx-auto max-w-2xl text-lg leading-8 text-on-surface-variant">
                Gol telat dari striker andalan mengamankan tiga poin krusial dalam derbi lokal yang penuh dengan tensi tinggi dan drama di lapangan hijau.
            </p>
        </header>

        <figure class="fose-card scroll-reveal group relative mb-12 overflow-hidden rounded-lg">
            <img src="https://images.unsplash.com/photo-1526232761682-d26e03ac148e?auto=format&fit=crop&w=1400&q=85" alt="Pemain sepak bola merayakan gol" class="aspect-video w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
            <figcaption class="label-caps absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 pt-12 text-right text-on-primary">
                Foto: FOSE Media / Budi Santoso
            </figcaption>
        </figure>

        <div class="space-y-6 text-lg leading-8 text-on-surface">
            <p class="scroll-reveal">
                <span class="float-left mr-3 mt-[-10px] font-headline text-6xl font-extrabold leading-none text-primary">P</span>
                ertandingan sengit tersaji di Stadion Tridadi pada sore yang cerah. Derbi lokal antara Persikaba dan PSS Sleman B selalu menjanjikan tensi tinggi, dan laga kali ini tidak mengecewakan. Kedua tim bermain menyerang sejak menit pertama, namun pertahanan solid mendominasi paruh pertama.
            </p>
            <p class="scroll-reveal">
                Babak kedua dimulai dengan tempo yang lebih cepat. PSS Sleman B mengambil inisiatif serangan melalui sayap kanan, menciptakan beberapa peluang berbahaya. Namun, kiper Persikaba tampil gemilang dengan dua penyelamatan krusial di menit ke-60 dan 68.
            </p>
            <blockquote class="scroll-reveal border-l-4 border-primary bg-surface-container-low px-5 py-4 italic transition-all duration-300 hover:border-l-8 hover:bg-surface-variant">
                <p class="font-medium text-on-surface">"Kami tahu ini akan menjadi laga yang sulit. Mentalitas pemain untuk terus berjuang hingga peluit akhir adalah kunci kemenangan hari ini."</p>
                <footer class="label-caps mt-3 text-on-surface-variant">Pelatih Kepala Persikaba</footer>
            </blockquote>
            <p class="scroll-reveal">
                Drama sesungguhnya terjadi di masa <em>injury time</em>. Saat pertandingan sepertinya akan berakhir imbang, sebuah serangan balik cepat dari Persikaba memecah kebuntuan. Umpan silang terukur dari lini tengah berhasil dimanfaatkan dengan sundulan tajam oleh striker andalan mereka, merobek jala gawang lawan pada menit ke-90+2.
            </p>
            <p class="scroll-reveal">
                Kemenangan ini membawa Persikaba naik ke peringkat tiga klasemen sementara Liga Sleman Divisi Utama, menjaga asa mereka untuk promosi musim depan.
            </p>
        </div>

        <footer class="scroll-reveal mt-12 flex flex-col gap-4 border-t border-outline-variant pt-6 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-wrap gap-2">
                @foreach (['LigaSleman', 'Persikaba', 'Derbi'] as $tag)
                    <span class="label-caps rounded border border-outline-variant bg-surface-container-high px-3 py-1 text-on-surface-variant hover:border-primary hover:bg-primary hover:text-on-primary">#{{ $tag }}</span>
                @endforeach
            </div>
            <div class="flex items-center gap-3">
                <span class="label-caps text-on-surface-variant">Bagikan:</span>
                <button class="flex h-10 w-10 items-center justify-center rounded-full border border-outline-variant text-on-surface hover:border-primary hover:bg-primary hover:text-on-primary" type="button" aria-label="Salin tautan">
                    <span class="material-symbols-outlined">link</span>
                </button>
                <button class="flex h-10 w-10 items-center justify-center rounded-full border border-outline-variant text-on-surface hover:border-primary hover:bg-primary hover:text-on-primary" type="button" aria-label="Bagikan artikel">
                    <span class="material-symbols-outlined">share</span>
                </button>
            </div>
        </footer>
    </article>
@endsection
