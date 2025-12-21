<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentaireController extends Controller
{
    public function store(Request $request, Film $film)
    {
        $validated = $request->validate([
            'contenu' => 'required|string|min:10|max:1000',
        ], [
            'contenu.required' => 'Le commentaire est obligatoire.',
            'contenu.min' => 'Le commentaire doit contenir au moins 10 caractères.',
            'contenu.max' => 'Le commentaire ne peut pas dépasser 1000 caractères.',
        ]);

        Commentaire::create([
            'contenu' => $validated['contenu'],
            'statut' => 'en_attente',
            'user_id' => Auth::id(),
            'film_id' => $film->id,
        ]);

        return redirect()->route('films.details', $film)
            ->with('success', 'Votre commentaire a été soumis et est en attente de validation.');
    }
}
