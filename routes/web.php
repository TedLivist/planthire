<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::get('vendor/dashboard', fn() => response('Vendor dashboard'))
    ->middleware(['auth', 'role:vendor']);

require __DIR__.'/settings.php';
