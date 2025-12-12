<?php

use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', function () {
    return view('statiques/accueil');
})->name('accueil');

Route::get('/presentation', function () {
    return view('statiques/presentation');
})->name('presentation');

Route::get('/contact', function () {
    return view('statiques/contact');
})->name('contact');

Route::get('/films', [FilmController::class, 'index'])->name('films.index');


Route::resource('films', FilmController::class);

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');
});

Route::middleware('auth')->group(function () {

    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');

    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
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

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');
});

Route::middleware(['auth', 'role:gestionnaire'])->group(function () {

    // --- DÉBUT MODIFICATION POUR LA GESTION DES MÉDIAS (Partie 1.1) ---
    // Les gestionnaires ont le droit d'uploader et de supprimer les médias associés aux films
    Route::prefix('medias')->group(function () {
        Route::post('/upload', [MediaController::class, 'upload'])->name('medias.upload');
        Route::delete('/{id}', [MediaController::class, 'delete'])->name('medias.delete');
    });

    // Utilisation de Route::resource pour générer toutes les routes de CRUD
    Route::resource('films', FilmController::class)->except(['index', 'show']);
});

// Les gestionnaires et les administrateurs peuvent gérer les utilisateurs
Route::middleware(['auth', RoleMiddleware::class . ':gestionnaire,admin'])->group(function () {
    Route::prefix('admin/users')->name('admin.users.')->group(function () {
        // Liste des utilisateurs
        Route::get('/', [UserController::class, 'index'])->name('index');

        // Création
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');

        // Édition
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');

        // Suppression
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
});

//Routes pour gérer les actions liées aux médias
Route::middleware(['auth'])->prefix('medias') ->group(function () {
    Route::post('/upload', [MediaController::class, 'upload'])->name('medias.upload');
    Route::delete('/{id}', [MediaController::class, 'delete'])->name('medias.delete');
});

