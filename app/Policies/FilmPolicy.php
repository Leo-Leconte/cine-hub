<?php

namespace App\Policies;

use App\Models\Film;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FilmPolicy
{
    use HandlesAuthorization;

    /**
     * Méthode exécutée avant toutes les autres. Permet aux administrateurs un accès total.
     */
    public function before(?User $user, string $ability): ?bool
    {
        // Si l'utilisateur est authentifié et est 'admin', il a toutes les permissions.
        if ($user && $user->role === 'admin') {
            return true;
        }
        return null;
    }

    /**
     * Determine whether the user can view any models (index).
     */
    public function viewAny(?User $user): bool
    {
        // Tous les utilisateurs (y compris les anonymes) peuvent voir la liste des films
        return true;
    }

    /**
     * Determine whether the user can view the model (show).
     */
    public function view(?User $user, Film $film): bool
    {
        // Seuls les utilisateurs authentifiés peuvent voir les détails d'un film
        return $user !== null;
    }

    /**
     * Determine whether the user can create models (create, store).
     */
    public function create(User $user): bool
    {
        // Seuls les gestionnaires peuvent créer un film
        return $user->role === 'gestionnaire';
    }

    /**
     * Determine whether the user can update the model (edit, update).
     */
    public function update(User $user, Film $film): bool
    {
        // Seuls les gestionnaires peuvent modifier un film
        return $user->role === 'gestionnaire';
    }

    /**
     * Determine whether the user can delete the model (destroy).
     */
    public function delete(User $user, Film $film): bool
    {
        // Seuls les gestionnaires peuvent supprimer un film
        return $user->role === 'gestionnaire';
    }
}
