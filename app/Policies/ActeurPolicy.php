<?php

namespace App\Policies;

use App\Models\Acteur;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ActeurPolicy
{
    use HandlesAuthorization;

    /**
     * Les admins ont accès à tout.
     */
    public function before(?User $user, string $ability): ?bool
    {
        if ($user && $user->role === 'admin') {
            return true;
        }
        return null;
    }

    /**
     * Voir un acteur spécifique (détails).
     */
    public function view(?User $user, Acteur $acteur): bool
    {
        // Tous les utilisateurs connectés peuvent voir les détails d’un acteur
        return $user !== null;
    }
}
