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

Route::resource('films', FilmController::class);

// Ca genère automatiquement 7 routes (index, create, store, show, edit, update, destroy) en utilisant
Route::resource('films', FilmController::class);
