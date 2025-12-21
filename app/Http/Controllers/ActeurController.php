<?php

namespace App\Http\Controllers;

use App\Models\Acteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ActeurController extends Controller
{
    public function show(Acteur $acteur)
    {
        Gate::authorize('view', $acteur); // Si tu utilises les Gates
        $acteur->load('films'); // Charge les films liés avec pivot

        return view('acteurs.details', compact('acteur'));
    }
}
