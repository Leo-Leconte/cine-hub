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
// Toutes les actions dans ce groupe nécessitent d'être AUTHENTIFIE (middleware 'auth').
Route::middleware(['auth'])->group(function () {
    Route::resource('films', FilmController::class)->except(['index', 'show']);
});

// J'ai du créer les routes manuellement (index, show, create, store, edit, update, destroy) pour pouvoir appliquer un middleware différent à chaque niveau de permission.
// Ces actions n'ont pas besoin d'être connectées (index et show).
Route::resource('films', FilmController::class)->only(['index', 'show']);




