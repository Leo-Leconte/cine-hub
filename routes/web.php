<?php

use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('statiques/accueil');
})->name('accueil');

Route::get('/presentation', function () {
    return view('statiques/presentation');
})->name('presentation');

Route::get('/contact', function () {
    return view('statiques/contact');
})->name('contact');

Route::resource('films', FilmController::class);

Route::middleware('auth')->group(function () {

    Route::get('/profil', [ProfileController::class, 'show'])->name('profil.show');

    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profil.edit');

    Route::patch('/profil', [ProfileController::class, 'update'])->name('profil.update');
});

// --- Routes d'Administration Protégées ---
Route::middleware(['auth', 'admin'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::name('admin.')->group(function () {

            Route::resource('users', UserController::class);
        });
    });
});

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
