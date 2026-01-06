<?php

namespace App\Providers;

use App\Models\Acteur;
use App\Models\Film;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Acteur::class => \App\Policies\ActeurPolicy::class,
        Film::class => \App\Policies\FilmPolicy::class
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Définition du BEFORE Gate (pour l'admin)
        Gate::before(function (?User $user, string $ability) {
            // Vérifie si l'utilisateur est authentifié ET si son rôle est 'admin'
            if ($user && $user->role === 'admin') {
                return true;
            }
            return null;
        });

        // Gate: update-user-role
        Gate::define('update-user-role', function (User $user) {
            // Seul l'administrateur peut modifier le champ 'role'
            return $user->role === 'admin';
        });

        // Gate: view-film (pour la route 'show')
        Gate::define('view-film', function (?User $user) {
            // Un utilisateur DOIT être connecté pour voir le détail du film
            return $user !== null;
        });

        // Gate: create-film, update-film, delete-film
        $gestionnaireOnly = function (User $user) {
            return $user->role === 'gestionnaire';
        };

        Gate::define('create-film', $gestionnaireOnly);
        Gate::define('update-film', $gestionnaireOnly);
        Gate::define('delete-film', $gestionnaireOnly);
    }
}
