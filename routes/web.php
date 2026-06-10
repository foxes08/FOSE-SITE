<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/login', function () {
    return view('pages.auth.login');
})->name('login');

Route::get('/register', function () {
    return view('pages.auth.register');
})->name('register');

Route::get('/berita', function () {
    return view('pages.news.index');
})->name('news.index');

Route::get('/berita/{slug}', function (string $slug) {
    return view('pages.news.show', ['slug' => $slug]);
})->name('news.show');

Route::get('/klub', function () {
    return view('pages.clubs.index');
})->name('clubs.index');

Route::get('/klub/{slug}', function (string $slug) {
    return view('pages.clubs.show', ['slug' => $slug]);
})->name('clubs.show');

Route::get('/lapangan', function () {
    return view('pages.fields.index');
})->name('fields.index');

Route::get('/lapangan/{slug}', function (string $slug) {
    return view('pages.fields.show', ['slug' => $slug]);
})->name('fields.show');

Route::get('/testimoni', function () {
    return view('pages.testimonials.index');
})->name('testimonials.index');

Route::get('/kontak', function () {
    return view('pages.contact.index');
})->name('contact.index');
