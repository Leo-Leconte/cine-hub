<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil');
});

Route::get('/presentation', function () {
    return view('presentation');
});

Route::get('/contact', function () {
    return view('contact');
});

// Ca genère automatiquement 7 routes (index, create, store, show, edit, update, destroy) en utilisant
Route::resource('films', FilmController::class);
