<?php

use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Routes Publiques (Anonyme, User, Gestionnaire, Admin)


Route::get('/', function () {
    return view('statiques/accueil');
});

Route::get('/presentation', function () {
    return view('statiques/presentation');
});

Route::get('/contact', function () {
    return view('statiques/contact');
});

// La route index de films est publique
Route::get('/films', [FilmController::class, 'index'])->name('films.index');


// Routes Authentifiées (User, Gestionnaire, Admin)
// Ce groupe nécessite d'être connecté.
Route::middleware('auth')->group(function () {

    // --- Routes de Profil ---
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // --- Détails des Films (Show) ---
    // Tous les utilisateurs connectés peuvent accéder à cette page.
    Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');
});

// Ce groupe est accessible par les rôles 'gestionnaire' et 'admin'
Route::middleware(['auth', 'role:gestionnaire'])->group(function () {

    // Utilisation de Route::resource pour générer toutes les routes de CRUD
    Route::resource('films', FilmController::class)->except(['index', 'show']);
});



