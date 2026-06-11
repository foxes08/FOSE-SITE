<footer class="mt-section border-t border-outline-variant bg-surface-container-highest">
    <div class="fose-container grid gap-8 py-10 md:grid-cols-4 md:py-16">
            <div class="md:col-span-2">
                <a href="{{ route('home') }}" class="headline mb-3 inline-block text-primary hover:opacity-80">FOSE</a>
                <p class="max-w-md text-on-surface-variant">
                    Football of Sleman - Mengawal semangat dan prestasi sepak bola di Bumi Sembada. Media independen untuk komunitas lokal.
                </p>
                <div class="mt-5 flex gap-4 text-on-surface-variant">
                    <a href="#" aria-label="Website" class="hover:-translate-y-0.5 hover:text-primary">
                        <span class="material-symbols-outlined">language</span>
                    </a>
                    <a href="#" aria-label="Bagikan" class="hover:-translate-y-0.5 hover:text-primary">
                        <span class="material-symbols-outlined">share</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-8 md:col-span-2 md:grid-cols-2">
                <div>
                    <h2 class="label-caps mb-4 text-on-surface">Navigasi</h2>
                    <ul class="space-y-2.5 text-on-surface-variant">
                        <li><a class="hover:text-primary" href="{{ route('home') }}">Home</a></li>
                        <li><a class="hover:text-primary" href="{{ route('news.index') }}">Berita</a></li>
                        <li><a class="hover:text-primary" href="{{ route('clubs.index') }}">Klub</a></li>
                        <li><a class="hover:text-primary" href="{{ route('fields.index') }}">Lapangan</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="label-caps mb-4 text-on-surface">Informasi</h2>
                    <ul class="space-y-2.5 text-on-surface-variant">
                        <li><a class="hover:text-primary" href="{{ route('testimonials.index') }}">Testimoni</a></li>
                        <li><a class="hover:text-primary" href="{{ route('contact.index') }}">Kontak</a></li>
                    </ul>
                </div>
            </div>
    </div>

    <div class="border-t border-outline-variant/60 py-6">
        <div class="fose-container flex flex-col gap-3 text-sm text-on-surface-variant md:flex-row md:items-center md:justify-between">
            <p>© {{ date('Y') }} Football of Sleman (FOSE). All rights reserved.</p>
            <div class="flex flex-wrap gap-x-4 gap-y-2">
                <a class="hover:text-primary" href="#">Privacy Policy</a>
                <a class="hover:text-primary" href="#">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
