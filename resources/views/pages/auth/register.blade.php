@extends('layouts.auth')

@section('title', 'Register - Football of Sleman')
@section('description', 'Daftar akun publik Football of Sleman.')

@section('content')
    <main class="flex min-h-screen">
        <section class="relative hidden overflow-hidden bg-surface-container-high lg:block lg:w-1/2">
            <img src="https://images.unsplash.com/photo-1522778034537-20a2486be803?auto=format&fit=crop&w=1400&q=85" alt="Football stadium at sunset" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-inverse-surface/40 mix-blend-multiply"></div>
            <div class="absolute inset-0 flex flex-col justify-end p-10 text-on-primary">
                <div class="max-w-md">
                    <a href="{{ route('home') }}" class="display-title mb-6 block">Bergabunglah dengan Masa Depan Sepakbola.</a>
                    <p class="text-lg leading-8 text-on-primary/90">
                        Football of Sleman memberikan akses ke berita, komunitas, dan direktori sepak bola lokal Kabupaten Sleman.
                    </p>
                </div>
            </div>
        </section>

        <section class="flex min-h-screen w-full items-center justify-center overflow-y-auto bg-surface-container-lowest p-6 md:p-10 lg:w-1/2">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="label-caps mb-6 inline-flex items-center gap-2 text-secondary hover:text-primary">
                    <span class="material-symbols-outlined text-base">arrow_back</span>
                    Kembali ke Beranda
                </a>

                <div class="mb-10 text-center lg:text-left">
                    <a href="{{ route('home') }}" class="display-title mb-3 block text-primary-container">FOSE</a>
                    <h1 class="headline text-on-surface">Buat Akun Baru</h1>
                    <p class="mt-2 text-on-surface-variant">Daftar untuk mendapatkan akses penuh ke portal.</p>
                </div>

                <form action="#" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="label-caps mb-1 block text-on-surface-variant" for="full_name">Nama Lengkap</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">person</span>
                            <input id="full_name" name="full_name" type="text" required placeholder="Masukkan nama lengkap" class="w-full rounded border border-outline-variant bg-surface py-3 pl-10 pr-3 text-on-surface outline-none focus:scale-[1.01] focus:border-primary focus:ring-2 focus:ring-primary/20">
                        </div>
                    </div>

                    <div>
                        <label class="label-caps mb-1 block text-on-surface-variant" for="email">Alamat Email</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">mail</span>
                            <input id="email" name="email" type="email" required placeholder="nama@email.com" class="w-full rounded border border-outline-variant bg-surface py-3 pl-10 pr-3 text-on-surface outline-none focus:scale-[1.01] focus:border-primary focus:ring-2 focus:ring-primary/20">
                        </div>
                    </div>

                    <div>
                        <label class="label-caps mb-1 block text-on-surface-variant" for="phone">Nomor Telepon</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">phone</span>
                            <input id="phone" name="phone" type="tel" required placeholder="08123456789" class="w-full rounded border border-outline-variant bg-surface py-3 pl-10 pr-3 text-on-surface outline-none focus:scale-[1.01] focus:border-primary focus:ring-2 focus:ring-primary/20">
                        </div>
                    </div>

                    <div>
                        <label class="label-caps mb-1 block text-on-surface-variant" for="password">Kata Sandi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
                            <input id="password" name="password" type="password" required placeholder="••••••••" class="w-full rounded border border-outline-variant bg-surface py-3 pl-10 pr-10 text-on-surface outline-none focus:scale-[1.01] focus:border-primary focus:ring-2 focus:ring-primary/20">
                            <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface" aria-label="Tampilkan password">
                                <span class="material-symbols-outlined">visibility</span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="label-caps mb-1 block text-on-surface-variant" for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock_reset</span>
                            <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="••••••••" class="w-full rounded border border-outline-variant bg-surface py-3 pl-10 pr-3 text-on-surface outline-none focus:scale-[1.01] focus:border-primary focus:ring-2 focus:ring-primary/20">
                        </div>
                    </div>

                    <label class="flex items-start gap-3 pt-2 text-sm text-on-surface-variant">
                        <input name="terms" type="checkbox" required class="mt-1 rounded border-outline-variant text-primary focus:ring-primary">
                        <span>
                            Saya menyetujui <a href="#" class="font-semibold text-primary hover:text-primary-container">Syarat & Ketentuan</a>
                            serta <a href="#" class="font-semibold text-primary hover:text-primary-container">Kebijakan Privasi</a> FOSE.
                        </span>
                    </label>

                    <button type="submit" class="label-caps w-full rounded bg-primary-container px-4 py-3 text-on-primary shadow-sm hover:-translate-y-0.5 hover:bg-primary hover:shadow-lg">
                        Register
                    </button>
                </form>

                <p class="mt-6 text-center text-on-surface-variant">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-primary hover:text-primary-container">Login di sini</a>
                </p>
            </div>
        </section>
    </main>
@endsection
