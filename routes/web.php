<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name(name: 'dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    // Route baru untuk halaman input pengguna
    Route::get('/user-input', function () {
        return view('user-input');
    })->name('user.input');

    // Route baru untuk halaman rekomendasi
    Route::get('/recomendation', function () {
        return view('recomendation');
    })->name('recomendation');

    Route::group(['prefix'=> 'data'], function () {
        Volt::route('criterias', 'data.criteria')
            ->name('data.criteria');
        Volt::route('alternatives', 'data.alternative')
            ->name('data.alternative');
    });
});

require __DIR__.'/auth.php';

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
