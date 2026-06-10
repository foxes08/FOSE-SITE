<footer class="mt-section border-t border-outline-variant bg-surface-container-highest">
    <div class="fose-container grid gap-8 py-16 md:grid-cols-4">
        <div class="md:col-span-2">
            <a href="{{ route('home') }}" class="headline mb-4 inline-block text-primary hover:opacity-80">FOSE</a>
            <p class="max-w-md text-on-surface-variant">
                Football of Sleman - Mengawal semangat dan prestasi sepak bola di Bumi Sembada. Media independen untuk komunitas lokal.
            </p>
            <div class="mt-6 flex gap-4 text-on-surface-variant">
                <a href="#" aria-label="Website" class="hover:-translate-y-0.5 hover:text-primary">
                    <span class="material-symbols-outlined">language</span>
                </a>
                <a href="#" aria-label="Bagikan" class="hover:-translate-y-0.5 hover:text-primary">
                    <span class="material-symbols-outlined">share</span>
                </a>
            </div>
        </div>

        <div>
            <h2 class="label-caps mb-4 text-on-surface">Navigasi</h2>
            <ul class="space-y-3 text-on-surface-variant">
                <li><a class="hover:text-primary" href="{{ route('home') }}">Home</a></li>
                <li><a class="hover:text-primary" href="{{ route('news.index') }}">Berita</a></li>
                <li><a class="hover:text-primary" href="{{ route('clubs.index') }}">Klub</a></li>
                <li><a class="hover:text-primary" href="{{ route('fields.index') }}">Lapangan</a></li>
            </ul>
        </div>

        <div>
            <h2 class="label-caps mb-4 text-on-surface">Informasi</h2>
            <ul class="space-y-3 text-on-surface-variant">
                <li><a class="hover:text-primary" href="{{ route('testimonials.index') }}">Testimoni</a></li>
                <li><a class="hover:text-primary" href="{{ route('contact.index') }}">Kontak</a></li>
                <li><a class="hover:text-primary" href="#">Privacy Policy</a></li>
                <li><a class="hover:text-primary" href="#">Terms of Service</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-outline-variant/60 py-6">
        <p class="fose-container text-sm text-on-surface-variant">© {{ date('Y') }} Football of Sleman (FOSE). All rights reserved.</p>
    </div>
</footer>
