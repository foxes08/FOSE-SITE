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

<div data-mobile-nav-root>
    <header data-site-nav class="site-nav fixed inset-x-0 top-0 z-50 border-b border-outline-variant bg-surface/95 backdrop-blur">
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

            <button class="text-on-surface hover:text-primary md:hidden" type="button" aria-label="Buka menu navigasi" data-mobile-nav-toggle aria-expanded="false" aria-controls="mobile-nav-panel">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </header>

    <div class="mobile-nav-overlay fixed inset-0 z-[60] hidden md:hidden" data-mobile-nav-overlay>
        <button class="absolute inset-0 bg-[#20060c]/55 backdrop-blur-sm" type="button" aria-label="Tutup menu navigasi" data-mobile-nav-close></button>

        <div id="mobile-nav-panel" class="mobile-nav-panel relative ml-auto flex h-full min-h-0 w-[min(100%,28rem)] flex-col overflow-hidden border-l border-primary/20 bg-primary text-on-primary shadow-[0_24px_80px_rgba(0,0,0,0.28)]">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(255,255,255,0.15),transparent_32%),linear-gradient(180deg,rgba(255,255,255,0.08),transparent_40%)]"></div>
            <div class="relative flex shrink-0 items-center justify-between border-b border-on-primary/15 px-6 py-5">
                <div>
                    <p class="label-caps text-on-primary/70">Football of Sleman</p>
                    <p class="headline mt-1 text-on-primary">Menu</p>
                </div>
                <button class="flex h-11 w-11 items-center justify-center rounded border border-on-primary/20 bg-on-primary/10 text-on-primary hover:bg-on-primary/15" type="button" aria-label="Tutup menu" data-mobile-nav-close>
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <div class="mobile-nav-scroll relative flex min-h-0 flex-1 flex-col overflow-y-auto px-6 pb-6 pt-8">
                <p class="mb-6 max-w-xs text-sm leading-6 text-on-primary/78">
                    Akses cepat ke berita, klub, lapangan, testimoni, dan kanal informasi FOSE langsung dari mobile.
                </p>

                <nav class="space-y-2">
                    @foreach ($links as $link)
                        <a href="{{ $link['href'] }}" class="mobile-nav-link group flex items-center justify-between rounded-lg border border-on-primary/10 bg-on-primary/[0.04] px-4 py-4 {{ $link['active'] ? 'border-on-primary/35 bg-on-primary/14' : 'hover:border-on-primary/20 hover:bg-on-primary/[0.08]' }}">
                            <span class="text-[1.75rem] font-extrabold leading-none tracking-tight {{ $link['active'] ? 'text-on-primary' : 'text-on-primary/92' }}">
                                {{ $link['label'] }}
                            </span>
                            <span class="material-symbols-outlined text-on-primary/70 transition-transform group-hover:translate-x-1">arrow_forward</span>
                        </a>
                    @endforeach
                </nav>

                <div class="mt-auto grid gap-3 pt-8">
                    <a href="{{ route('login') }}" class="label-caps flex items-center justify-center rounded border border-on-primary/22 bg-on-primary/8 px-4 py-3 text-on-primary hover:bg-on-primary/14">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="label-caps flex items-center justify-center rounded bg-surface px-4 py-3 text-primary hover:-translate-y-0.5 hover:shadow-lg">
                        Register
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
