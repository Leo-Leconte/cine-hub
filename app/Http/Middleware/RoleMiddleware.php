<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Gère une requête entrante en vérifiant l'accès par rôle.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles Les rôles requis pour accéder à la route (ex: 'gestionnaire', 'admin').
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            // L'utilisateur n'est pas authentifié
            return redirect()
                ->route('login')
                ->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        $user = Auth::user();

        // L'administrateur a tous les droits, du coup il peut passer directement :o
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Vérifie si le rôle de l'utilisateur est inclus dans la liste des rôles autorisés
        if (! in_array($user->role, $roles)) {
            // L'utilisateur n'a pas le rôle requis
            return redirect()
                ->route('films.index') // Redirection vers la page des films
                ->with('error', 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        return $next($request);
    }
}
