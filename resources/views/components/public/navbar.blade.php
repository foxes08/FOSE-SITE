@php
    $links = [
        ['label' => 'Home', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Berita', 'href' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Klub', 'href' => route('clubs.index'), 'active' => request()->routeIs('clubs.*')],
        ['label' => 'Lapangan', 'href' => route('fields.index'), 'active' => request()->routeIs('fields.*')],
        ['label' => 'Testimoni', 'href' => route('testimonials.index'), 'active' => request()->routeIs('testimonials.*')],
        ['label' => 'Kontak', 'href' => route('contact.index'), 'active' => request()->routeIs('contact.*')],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-outline-variant bg-surface/95 backdrop-blur">
    <div class="fose-container flex h-20 items-center justify-between">
        <a href="{{ route('home') }}" class="headline text-primary hover:opacity-80">FOSE</a>

        <nav class="hidden items-center gap-6 md:flex">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" class="nav-link label-caps {{ $link['active'] ? 'active text-primary' : 'text-on-surface-variant hover:text-primary' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-3 md:flex">
            <a href="{{ route('login') }}" class="label-caps rounded border border-secondary px-4 py-2 text-secondary hover:bg-secondary hover:text-on-primary">
                Login
            </a>
            <a href="{{ route('register') }}" class="label-caps rounded bg-primary px-4 py-2 text-on-primary hover:-translate-y-0.5 hover:bg-primary-container hover:shadow-md">
                Register
            </a>
        </div>

        <button class="text-on-surface hover:text-primary md:hidden" type="button" aria-label="Buka menu navigasi">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </div>
</header>
