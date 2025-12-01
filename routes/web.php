<?php

use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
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

// Ca genère automatiquement 7 routes (index, create, store, show, edit, update, destroy) en utilisant
Route::resource('films', FilmController::class);

Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->middleware(['guest'])
    ->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware(['guest'])
    ->name('password.email');
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->middleware(['guest'])
    ->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware(['guest'])
    ->name('password.store');
