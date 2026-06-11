@extends('layouts.public')

@section('title', 'PS Sleman Muda - Football of Sleman')
@section('description', 'Profil klub PS Sleman Muda di direktori Football of Sleman.')

@section('content')
    <main class="fose-container py-16 md:py-20">
        <a href="{{ route('clubs.index') }}" class="label-caps mb-6 inline-flex items-center gap-2 text-secondary hover:text-primary">
            <span class="material-symbols-outlined text-base">arrow_back</span>
            Kembali ke Klub
        </a>

        <section class="fose-card scroll-reveal mb-16 flex flex-col gap-8 rounded-lg bg-surface-container-low p-6 md:flex-row md:items-center">
            <div class="flex h-36 w-36 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-outline-variant bg-surface md:h-48 md:w-48">
                <img src="https://images.unsplash.com/photo-1551958219-acbc608c6377?auto=format&fit=crop&w=500&q=80" alt="Logo PS Sleman Muda" class="h-full w-full object-cover">
            </div>
            <div>
                <p class="label-caps mb-3 text-secondary">Profil Klub</p>
                <h1 class="display-title mb-3 text-primary">PS Sleman Muda</h1>
                <p class="mb-4 flex items-center gap-2 text-lg text-on-surface-variant">
                    <span class="material-symbols-outlined text-secondary">location_on</span>
                    Kecamatan Depok, Sleman
                </p>
                <div class="flex flex-wrap gap-2">
                    <span class="label-caps rounded bg-surface-variant px-3 py-1 text-on-surface-variant">Est. 1990</span>
                    <span class="label-caps rounded bg-primary px-3 py-1 text-on-primary">Divisi Utama</span>
                </div>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-12">
            <section class="fose-card scroll-reveal rounded-lg p-6 lg:col-span-8">
                <h2 class="headline mb-4 border-b border-outline-variant pb-2 text-primary">Tentang Klub</h2>
                <div class="space-y-4 leading-8 text-on-surface">
                    <p>PS Sleman Muda adalah salah satu klub sepak bola amatir terkemuka di wilayah Sleman, Yogyakarta. Didirikan dengan tujuan membina talenta lokal dan mempromosikan gaya hidup sehat melalui olahraga, klub ini telah menjadi pilar penting dalam komunitas sepak bola akar rumput.</p>
                    <p>Kami fokus pada pengembangan pemain muda dengan metode pelatihan modern dan terstruktur. Filosofi permainan kami menekankan penguasaan bola, serangan cepat, dan disiplin taktis tinggi yang mencerminkan semangat juang masyarakat Sleman.</p>
                </div>
            </section>

            <section class="fose-card scroll-reveal flex flex-col justify-between rounded-lg bg-surface-container-low p-6 lg:col-span-4">
                <div>
                    <h2 class="headline mb-4 border-b border-outline-variant pb-2 text-primary">Kontak</h2>
                    <ul class="space-y-4 text-on-surface">
                        <li class="flex items-center gap-3">
                            <span class="material-symbols-outlined rounded-full border border-outline-variant bg-surface p-2 text-secondary">call</span>
                            <span>+62 812-3456-7890</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="material-symbols-outlined rounded-full border border-outline-variant bg-surface p-2 text-secondary">mail</span>
                            <span>info@psslemanmuda.fc</span>
                        </li>
                    </ul>
                </div>
                <div class="mt-8">
                    <h3 class="label-caps mb-3 text-on-surface-variant">Sosial Media</h3>
                    <div class="flex gap-2">
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded border border-outline-variant bg-surface hover:border-primary hover:text-primary" aria-label="Website klub">
                            <span class="material-symbols-outlined">public</span>
                        </a>
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded border border-outline-variant bg-surface hover:border-primary hover:text-primary" aria-label="Instagram klub">
                            <span class="material-symbols-outlined">photo_camera</span>
                        </a>
                    </div>
                </div>
            </section>

            <section class="fose-card scroll-reveal rounded-lg p-6 lg:col-span-6">
                <h2 class="headline mb-4 flex items-center gap-2 border-b border-outline-variant pb-2 text-primary">
                    <span class="material-symbols-outlined">calendar_month</span>
                    Jadwal Latihan
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="label-caps border-b border-outline-variant text-on-surface-variant">
                                <th class="px-2 py-3 font-normal">Hari</th>
                                <th class="px-2 py-3 font-normal">Waktu</th>
                                <th class="px-2 py-3 font-normal">Kategori</th>
                            </tr>
                        </thead>
                        <tbody class="text-on-surface">
                            @foreach ([['Selasa', '15:30 - 17:30', 'Tim Utama'], ['Kamis', '15:30 - 17:30', 'Tim Utama'], ['Sabtu', '07:00 - 09:30', 'Akademi U-17']] as $schedule)
                                <tr class="border-b border-surface-variant last:border-0 hover:bg-surface-container">
                                    <td class="px-2 py-3">{{ $schedule[0] }}</td>
                                    <td class="px-2 py-3">{{ $schedule[1] }}</td>
                                    <td class="px-2 py-3">
                                        <span class="label-caps rounded bg-secondary-container px-2 py-1 text-on-surface">{{ $schedule[2] }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="fose-card scroll-reveal flex flex-col rounded-lg p-6 lg:col-span-6">
                <h2 class="headline mb-4 flex items-center gap-2 border-b border-outline-variant pb-2 text-primary">
                    <span class="material-symbols-outlined">stadium</span>
                    Homebase
                </h2>
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-on-surface">Stadion Tridadi</h3>
                    <p class="text-on-surface-variant">Jl. Magelang Km 10, Tridadi, Sleman</p>
                </div>
                <div
                    class="map-surface min-h-48 flex-1 overflow-hidden rounded-lg border border-outline-variant"
                    data-map
                    data-map-lat="-7.718356"
                    data-map-lng="110.350295"
                    data-map-zoom="15"
                    data-map-title="Stadion Tridadi"
                    data-map-subtitle="Homebase PS Sleman Muda"
                ></div>
            </section>
        </div>
    </main>
@endsection
