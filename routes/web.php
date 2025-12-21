<?php

use App\Http\Controllers\ActeurController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;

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

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');
});

Route::middleware('auth')->group(function () {

    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');

    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');

    //les user authentifier peuvent voir les acteurs en details
    Route::get('/acteurs/{acteur}', [ActeurController::class, 'show'])->name('acteurs.show');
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

    // --- Routes de Profil ---
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // --- Détails des Films (Show) ---
    // Tous les utilisateurs connectés peuvent accéder à cette page.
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

Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::prefix('admin/users')->name('admin.users.')->group(function () {
        // Liste des utilisateurs
        Route::get('/', [UserController::class, 'index'])->name('index'); // admin.users.index

        // Création
        Route::get('/create', [UserController::class, 'create'])->name('create'); // admin.users.create
        Route::post('/', [UserController::class, 'store'])->name('store'); // admin.users.store

        // Édition
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit'); // admin.users.edit
        Route::put('/{user}', [UserController::class, 'update'])->name('update'); // admin.users.update
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy'); // admin.users.destroy
    });
});

Route::middleware('auth')->group(function () {
    Route::post('/films/{film}/commentaires', [CommentaireController::class, 'store'])
        ->name('commentaires.store');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/commentaires', [CommentaireController::class, 'index'])->name('commentaires.index');
    Route::patch('/commentaires/{commentaire}/valider', [CommentaireController::class, 'valider'])->name('commentaires.valider');
    Route::patch('/commentaires/{commentaire}/supprimer', [CommentaireController::class, 'supprimer'])->name('commentaires.supprimer');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile/commentaires', [CommentaireController::class, 'mesCommentaires'])->name('profile.commentaires');
    Route::get('/commentaires/{commentaire}/edit', [CommentaireController::class, 'edit'])->name('commentaires.edit');
    Route::put('/commentaires/{commentaire}', [CommentaireController::class, 'update'])->name('commentaires.update');
    Route::delete('/commentaires/{commentaire}', [CommentaireController::class, 'destroy'])->name('commentaires.destroy');
});

