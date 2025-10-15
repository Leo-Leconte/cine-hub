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
