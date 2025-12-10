<?php

use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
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


Route::middleware(['auth', 'role:gestionnaire'])->group(function () {
    // Routes spécifiques pour la gestion des films (Create, Store, Edit, Update, Destroy)
    // On utilise les noms de la ressource pour la cohérence
    Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
    Route::post('/films', [FilmController::class, 'store'])->name('films.store');
    Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
    Route::put('/films/{film}', [FilmController::class, 'update'])->name('films.update');
    Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');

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
