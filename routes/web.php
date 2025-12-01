<?php

use App\Http\Controllers\FilmController;
use App\Http\Controllers\ProfileController;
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

Route::get('/profil', function () {
    return view('users/show');
});

Route::get('/edit', function () {
    return view('users/edit');
});

Route::middleware('auth')->group(function () {
    // Affichage du profil
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');

    // Affichage du formulaire de modification
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');

    // Traitement de la modification (méthode PATCH !)
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

// Ces actions n'ont pas besoin d'être connectées (index et show).
Route::resource('films', FilmController::class)->only(['index', 'show']);


// Toutes les actions dans ce groupe nécessitent d'être AUTHENTIFIE (middleware 'auth').
Route::middleware(['auth'])->group(function () {
    Route::resource('films', FilmController::class)->except(['index', 'show']);
});

// Ca genère automatiquement 7 routes (index, create, store, show, edit, update, destroy) en utilisant
Route::resource('films', FilmController::class);
