<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', function () {
    return Inertia::render('Anime/Index');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Anime routes
Route::get('/anime', function () {
    return Inertia::render('Anime/Index');
})->name('anime.index');

Route::get('/anime/search', function () {
    return Inertia::render('Anime/Search');
})->name('anime.search');

Route::get('/anime/{id}', function ($id) {
    return Inertia::render('Anime/Show', ['id' => $id]);
})->name('anime.show');

Route::get('/characters', function () {
    return Inertia::render('Character/Index');
})->name('characters.index');

Route::get('/watchlist', function () {
    return Inertia::render('User/Watchlist');
})->name('user.watchlist');

Route::get('/favorites', function () {
    return Inertia::render('User/Favorites');
})->name('user.favorites');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
