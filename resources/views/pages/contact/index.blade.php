@extends('layouts.public')

@section('title', 'Kontak - Football of Sleman')
@section('description', 'Hubungi tim Football of Sleman untuk pertanyaan, saran, kemitraan, liputan, dan informasi komunitas.')

@section('content')
    <main class="flex-grow">
        <section class="relative overflow-hidden border-b border-outline-variant bg-surface-container-high py-16 md:py-20">
            <div class="fose-container relative z-10">
                <div class="scroll-reveal max-w-2xl">
                    <p class="label-caps mb-4 text-secondary">Kontak FOSE</p>
                    <h1 class="display-title mb-4 text-on-surface">Hubungi Kami</h1>
                    <p class="text-lg leading-8 text-on-surface-variant">
                        Punya pertanyaan, saran, atau ingin berkolaborasi? Tim Football of Sleman selalu siap mendengarkan.
                    </p>
                </div>
            </div>
            <div class="absolute right-0 top-0 hidden h-full w-1/3 bg-primary/10 [clip-path:polygon(100%_0,0_100%,100%_100%)] md:block"></div>
        </section>

        <section class="fose-container py-16 md:py-20">
            <div class="grid gap-6 lg:grid-cols-12">
                <aside class="space-y-4 lg:col-span-4">
                    <article class="fose-card scroll-reveal rounded-lg p-6 hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded bg-surface-container text-primary">
                                <span class="material-symbols-outlined">support_agent</span>
                            </div>
                            <h2 class="headline text-on-surface">Kontak Langsung</h2>
                        </div>
                        <div class="space-y-5">
                            <div>
                                <span class="label-caps mb-1 block text-on-surface-variant">Telepon / WhatsApp</span>
                                <a class="text-lg text-secondary hover:text-primary" href="tel:+6281234567890">+62 812 3456 7890</a>
                            </div>
                            <div>
                                <span class="label-caps mb-1 block text-on-surface-variant">Email Resmi</span>
                                <a class="text-lg text-secondary hover:text-primary" href="mailto:info@fose.id">info@fose.id</a>
                            </div>
                        </div>
                    </article>

                    <article class="fose-card scroll-reveal rounded-lg p-6 hover:-translate-y-1 hover:shadow-lg">
                        <div class="mb-6 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded bg-surface-container text-primary">
                                <span class="material-symbols-outlined">location_on</span>
                            </div>
                            <h2 class="headline text-on-surface">Kantor Pusat</h2>
                        </div>
                        <address class="not-italic leading-7 text-on-surface-variant">
                            <strong class="text-on-surface">Football of Sleman HQ</strong><br>
                            Jl. Stadion Maguwoharjo No. 1<br>
                            Maguwoharjo, Depok, Sleman<br>
                            Daerah Istimewa Yogyakarta 55282
                        </address>
                        <div class="mt-5 border-t border-outline-variant pt-4">
                            <span class="label-caps mb-2 block text-on-surface-variant">Jam Operasional</span>
                            <div class="flex justify-between gap-4 text-on-surface"><span>Senin - Jumat</span><span>08:00 - 17:00</span></div>
                            <div class="mt-1 flex justify-between gap-4 text-on-surface"><span>Sabtu - Minggu</span><span>Tutup</span></div>
                        </div>
                    </article>

                    <article class="scroll-reveal relative overflow-hidden rounded-lg bg-primary p-6 text-on-primary">
                        <h2 class="headline mb-2">Ikuti Kami</h2>
                        <p class="mb-6 text-on-primary/80">Dapatkan update terbaru seputar sepak bola Sleman.</p>
                        <div class="relative z-10 flex gap-3">
                            <a href="#" class="flex h-10 w-10 items-center justify-center rounded bg-on-primary/10 hover:-translate-y-0.5 hover:bg-on-primary/20" aria-label="Instagram FOSE">
                                <svg viewBox="0 0 24 24" aria-hidden="true" class="h-4 w-4 fill-current">
                                    <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95Zm8.95 1.35a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2ZM12 6.6A5.4 5.4 0 1 1 6.6 12 5.4 5.4 0 0 1 12 6.6Zm0 1.8A3.6 3.6 0 1 0 15.6 12 3.6 3.6 0 0 0 12 8.4Z"/>
                                </svg>
                            </a>
                            <a href="#" class="flex h-10 w-10 items-center justify-center rounded bg-on-primary/10 hover:-translate-y-0.5 hover:bg-on-primary/20" aria-label="X FOSE">
                                <svg viewBox="0 0 24 24" aria-hidden="true" class="h-4 w-4 fill-current">
                                    <path d="M18.9 2H22l-6.77 7.74L23.2 22h-6.24l-4.89-7.4L5.63 22H2.5l7.24-8.28L1.2 2h6.4l4.43 6.8L18.9 2Zm-1.1 18.1h1.72L6.7 3.8H4.86Z"/>
                                </svg>
                            </a>
                            <a href="#" class="flex h-10 w-10 items-center justify-center rounded bg-on-primary/10 hover:-translate-y-0.5 hover:bg-on-primary/20" aria-label="Facebook FOSE">
                                <svg viewBox="0 0 24 24" aria-hidden="true" class="h-4 w-4 fill-current">
                                    <path d="M13.45 22v-8.18h2.77l.41-3.2h-3.18V8.58c0-.93.26-1.55 1.6-1.55h1.71V4.16A23.5 23.5 0 0 0 14.28 4c-2.46 0-4.14 1.5-4.14 4.26v2.36H7.36v3.2h2.78V22Z"/>
                                </svg>
                            </a>
                            <a href="#" class="flex h-10 w-10 items-center justify-center rounded bg-on-primary/10 hover:-translate-y-0.5 hover:bg-on-primary/20" aria-label="YouTube FOSE">
                                <svg viewBox="0 0 24 24" aria-hidden="true" class="h-4 w-4 fill-current">
                                    <path d="M21.58 7.19a2.98 2.98 0 0 0-2.1-2.11C17.62 4.6 12 4.6 12 4.6s-5.63 0-7.48.48a2.98 2.98 0 0 0-2.1 2.11A31.6 31.6 0 0 0 2 12a31.6 31.6 0 0 0 .42 4.81 2.98 2.98 0 0 0 2.1 2.11c1.85.48 7.48.48 7.48.48s5.62 0 7.48-.48a2.98 2.98 0 0 0 2.1-2.11A31.6 31.6 0 0 0 22 12a31.6 31.6 0 0 0-.42-4.81ZM10.2 15.1V8.9L15.65 12Z"/>
                                </svg>
                            </a>
                        </div>
                        <span class="material-symbols-outlined pointer-events-none absolute -bottom-5 -right-5 text-[120px] opacity-10">sports_soccer</span>
                    </article>
                </aside>

                <section class="lg:col-span-8">
                    <div class="fose-card scroll-reveal h-full rounded-lg p-6 md:p-8">
                        <div class="mb-8 border-b border-outline-variant pb-6">
                            <h2 class="headline mb-2 text-on-surface">Kirim Pesan</h2>
                            <p class="text-on-surface-variant">Isi form di bawah ini dan kami akan membalas secepatnya.</p>
                        </div>

                        <form class="space-y-6">
                            <div class="grid gap-6 md:grid-cols-2">
                                <div>
                                    <label class="label-caps mb-2 block text-on-surface" for="name">Nama Lengkap</label>
                                    <input id="name" type="text" placeholder="Masukkan nama Anda" class="w-full rounded border border-outline-variant bg-surface px-4 py-3 text-on-surface outline-none hover:border-primary/60 focus:border-primary focus:ring-2 focus:ring-primary/20">
                                </div>
                                <div>
                                    <label class="label-caps mb-2 block text-on-surface" for="email">Email</label>
                                    <input id="email" type="email" placeholder="contoh@email.com" class="w-full rounded border border-outline-variant bg-surface px-4 py-3 text-on-surface outline-none hover:border-primary/60 focus:border-primary focus:ring-2 focus:ring-primary/20">
                                </div>
                            </div>

                            <div class="grid gap-6 md:grid-cols-2">
                                <div>
                                    <label class="label-caps mb-2 block text-on-surface" for="phone">Nomor Telepon</label>
                                    <input id="phone" type="tel" placeholder="08xx xxxx xxxx" class="w-full rounded border border-outline-variant bg-surface px-4 py-3 text-on-surface outline-none hover:border-primary/60 focus:border-primary focus:ring-2 focus:ring-primary/20">
                                </div>
                                <div>
                                    <label class="label-caps mb-2 block text-on-surface" for="category">Kategori Pesan</label>
                                    <select id="category" class="w-full rounded border border-outline-variant bg-surface px-4 py-3 text-on-surface outline-none hover:border-primary/60 focus:border-primary focus:ring-2 focus:ring-primary/20">
                                        <option selected disabled>Pilih Kategori</option>
                                        <option>Pertanyaan Umum</option>
                                        <option>Kemitraan & Sponsor</option>
                                        <option>Permintaan Liputan</option>
                                        <option>Kritik & Saran</option>
                                        <option>Lainnya</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="label-caps mb-2 block text-on-surface" for="subject">Subjek</label>
                                <input id="subject" type="text" placeholder="Topik pesan Anda" class="w-full rounded border border-outline-variant bg-surface px-4 py-3 text-on-surface outline-none hover:border-primary/60 focus:border-primary focus:ring-2 focus:ring-primary/20">
                            </div>

                            <div>
                                <label class="label-caps mb-2 block text-on-surface" for="message">Pesan</label>
                                <textarea id="message" rows="5" placeholder="Tuliskan pesan Anda secara detail di sini..." class="w-full resize-y rounded border border-outline-variant bg-surface px-4 py-3 text-on-surface outline-none hover:border-primary/60 focus:border-primary focus:ring-2 focus:ring-primary/20"></textarea>
                            </div>

                            <div class="flex justify-end pt-2">
                                <button class="label-caps flex items-center gap-2 rounded bg-primary px-8 py-4 text-on-primary hover:-translate-y-0.5 hover:bg-primary-container hover:shadow-lg" type="button">
                                    Kirim Pesan
                                    <span class="material-symbols-outlined text-base">send</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </section>

        <section class="fose-container pb-16 md:pb-20">
            <div class="fose-card scroll-reveal rounded-lg p-6 md:p-8">
                <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                    <div>
                        <p class="label-caps mb-2 text-secondary">Lokasi Kantor</p>
                        <h2 class="headline text-on-surface">Temukan FOSE</h2>
                    </div>
                    <p class="max-w-md text-sm leading-6 text-on-surface-variant">
                        Kantor pusat FOSE berada di kawasan Maguwoharjo untuk memudahkan koordinasi komunitas, liputan, dan kolaborasi lokal.
                    </p>
                </div>

                <div
                    class="map-surface min-h-[340px] overflow-hidden rounded-lg border border-outline-variant"
                    data-map
                    data-map-lat="-7.750614"
                    data-map-lng="110.418727"
                    data-map-zoom="14"
                    data-map-title="Football of Sleman HQ"
                    data-map-subtitle="Jl. Stadion Maguwoharjo No. 1, Maguwoharjo, Depok, Sleman"
                ></div>
            </div>
        </section>
    </main>
@endsection
