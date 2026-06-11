@extends('layouts.auth')

@section('title', 'Login - Football of Sleman')
@section('description', 'Masuk ke akun publik Football of Sleman.')

@section('content')
    <main class="flex min-h-screen flex-col md:flex-row">
        <section class="relative hidden overflow-hidden bg-surface-variant md:block md:w-1/2">
            <div class="absolute inset-0 scale-105 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1577223625816-7546f13df25d?auto=format&fit=crop&w=1400&q=85')"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#00174a]/80 to-transparent mix-blend-multiply"></div>
            <div class="absolute bottom-10 left-10 max-w-md text-on-primary">
                <a href="{{ route('home') }}" class="display-title mb-2 block">FOSE</a>
                <p class="text-lg leading-8 opacity-90">
                    Masuk untuk mengakses fitur komunitas Football of Sleman dan mengikuti perkembangan sepak bola lokal.
                </p>
            </div>
        </section>

        <section class="flex min-h-screen w-full items-center justify-center bg-surface-container-lowest p-6 md:w-1/2 md:p-10">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="label-caps mb-6 inline-flex items-center gap-2 text-secondary hover:text-primary">
                    <span class="material-symbols-outlined text-base">arrow_back</span>
                    Kembali ke Beranda
                </a>

                <div class="mb-8 text-center md:hidden">
                    <a href="{{ route('home') }}" class="display-title text-primary-container">FOSE</a>
                </div>

                <div class="mb-8">
                    <p class="label-caps mb-3 text-secondary">Akun Publik</p>
                    <h1 class="headline mb-2 text-on-surface">Welcome Back</h1>
                    <p class="text-on-surface-variant">Masukkan detail akun Anda untuk melanjutkan.</p>
                </div>

                <form action="#" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label class="label-caps mb-2 block text-on-surface" for="email">Email Address</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">mail</span>
                            <input id="email" name="email" type="email" required placeholder="Enter your email" class="w-full rounded border border-outline-variant bg-surface py-3 pl-10 pr-3 text-on-surface outline-none focus:scale-[1.01] focus:border-primary-container focus:ring-1 focus:ring-primary-container">
                        </div>
                    </div>

                    <div>
                        <label class="label-caps mb-2 block text-on-surface" for="password">Password</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
                            <input id="password" name="password" type="password" required placeholder="Enter your password" class="w-full rounded border border-outline-variant bg-surface py-3 pl-10 pr-3 text-on-surface outline-none focus:scale-[1.01] focus:border-primary-container focus:ring-1 focus:ring-primary-container">
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4">
                        <label class="flex items-center gap-2 text-sm text-on-surface-variant">
                            <input name="remember" type="checkbox" class="rounded border-outline-variant text-primary-container focus:ring-primary-container">
                            Remember me
                        </label>
                        <a href="#" class="label-caps text-primary hover:text-primary-container">Forgot password?</a>
                    </div>

                    <button type="submit" class="label-caps w-full rounded bg-primary-container py-3 text-on-primary shadow-[0_4px_20px_rgba(0,35,102,0.08)] hover:-translate-y-0.5 hover:bg-primary hover:brightness-110">
                        Login
                    </button>
                </form>

                <div class="mt-8">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-outline-variant"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="bg-surface-container-lowest px-2 text-on-surface-variant">Or continue with</span>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <button type="button" class="flex justify-center rounded border border-outline-variant bg-surface px-4 py-2 text-on-surface hover:scale-105 hover:bg-surface-variant" aria-label="Sign in with Google">
                            <span class="font-semibold">Google</span>
                        </button>
                        <button type="button" class="flex justify-center rounded border border-outline-variant bg-surface px-4 py-2 text-on-surface hover:scale-105 hover:bg-surface-variant" aria-label="Sign in with Facebook">
                            <span class="font-semibold text-[#1877F2]">Facebook</span>
                        </button>
                    </div>
                </div>

                <p class="mt-8 text-center text-on-surface-variant">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-primary hover:text-primary-container">Register</a>
                </p>
            </div>
        </section>
    </main>
@endsection
