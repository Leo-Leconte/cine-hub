<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('statiques/accueil');
});

Route::get('/presentation', function () {
    return view('statiques/presentation');
});

Route::get('/contact', function () {
    return view('statiques/contact');
});

Route::get('/films', [FilmController::class, 'index'])->name('films.index');
