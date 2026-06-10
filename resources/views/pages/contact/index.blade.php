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
                            @foreach (['IG', 'TW', 'FB', 'YT'] as $social)
                                <a href="#" class="label-caps flex h-10 w-10 items-center justify-center rounded bg-on-primary/10 hover:-translate-y-0.5 hover:bg-on-primary/20" aria-label="{{ $social }}">
                                    {{ $social }}
                                </a>
                            @endforeach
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

        <section class="scroll-reveal relative h-[400px] overflow-hidden border-y border-outline-variant bg-surface-container md:h-[500px]">
            <div class="absolute inset-0 bg-[linear-gradient(45deg,rgba(158,0,31,0.10)_25%,transparent_25%),linear-gradient(-45deg,rgba(67,91,159,0.10)_25%,transparent_25%),linear-gradient(45deg,transparent_75%,rgba(158,0,31,0.10)_75%),linear-gradient(-45deg,transparent_75%,rgba(67,91,159,0.10)_75%)] bg-[length:48px_48px] bg-[position:0_0,0_24px,24px_-24px,-24px_0]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,transparent_0%,#fcf9f8_80%)] opacity-80"></div>
            <div class="absolute left-1/2 top-1/2 z-10 flex -translate-x-1/2 -translate-y-1/2 flex-col items-center">
                <div class="relative mb-2 rounded bg-primary px-4 py-2 text-on-primary shadow-lg">
                    <span class="label-caps">Stadion Maguwoharjo</span>
                    <span class="absolute -bottom-2 left-1/2 h-0 w-0 -translate-x-1/2 border-l-[6px] border-r-[6px] border-t-[8px] border-l-transparent border-r-transparent border-t-primary"></span>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/20">
                    <div class="h-4 w-4 rounded-full bg-primary shadow-[0_0_0_8px_rgba(158,0,31,0.22)]"></div>
                </div>
            </div>
            <div class="absolute bottom-6 right-6 z-10 flex flex-col gap-2 md:right-10">
                <button class="flex h-10 w-10 items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface shadow-sm hover:bg-surface-container hover:text-primary" type="button">
                    <span class="material-symbols-outlined">add</span>
                </button>
                <button class="flex h-10 w-10 items-center justify-center rounded border border-outline-variant bg-surface-container-lowest text-on-surface shadow-sm hover:bg-surface-container hover:text-primary" type="button">
                    <span class="material-symbols-outlined">remove</span>
                </button>
            </div>
        </section>
    </main>
@endsection
