<?php

use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Routes Publiques (Anonyme, User, Gestionnaire, Admin)


Route::get('/', function () {
    return view('statiques/accueil');
})->name('accueil');

Route::get('/presentation', function () {
    return view('statiques/presentation');
})->name('presentation');

Route::get('/contact', function () {
    return view('statiques/contact');
})->name('contact');

// La route index de films est publique
Route::get('/films', [FilmController::class, 'index'])->name('films.index');


Route::resource('films', FilmController::class);
// Routes Authentifiées (User, Gestionnaire, Admin)


Route::middleware('auth')->group(function () {
    // Routes de Profil
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
});


// Routes Détails des Films (rôle minimum 'user')
////Permet de voir les détails d'un film (et plus tard de commenter/noter)


Route::middleware(['auth', 'role:user'])->group(function () {
    // Affichage des détails d'un film
    Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');

    // La route films.resource 'show' est maintenant ici.
    // La route pour commenter/noter sera ajoutée ici.
});

Route::middleware('auth')->group(function () {

    Route::get('/profil', [ProfileController::class, 'show'])->name('profil.show');

    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profil.edit');

    Route::patch('/profil', [ProfileController::class, 'update'])->name('profil.update');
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

// Routes Gestionnaire (Gestionnaire, Admin)
// Gestion complète du CRUD des films

Route::middleware(['auth', 'role:gestionnaire'])->group(function () {
    // Routes spécifiques pour la gestion des films (Create, Store, Edit, Update, Destroy)
    // On utilise les noms de la ressource pour la cohérence
    Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
    Route::post('/films', [FilmController::class, 'store'])->name('films.store');
    Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
    Route::put('/films/{film}', [FilmController::class, 'update'])->name('films.update');
    Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');

});


// Routes Administrateur (Admin)
// Gestion des utilisateurs

Route::middleware(['auth', 'role:admin'])->group(function () {
});

// J'ai du créer les routes manuellement (index, show, create, store, edit, update, destroy) pour pouvoir appliquer un middleware différent à chaque niveau de permission.
