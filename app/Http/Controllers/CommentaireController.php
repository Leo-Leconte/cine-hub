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
            'titre' => 'required|string|min:3|max:100',
            'content' => 'required|string|min:10|max:1000',
            'note' => 'required|numeric|min:0|max:5',
        ], [
            'titre.required' => 'Le titre est obligatoire.',
            'titre.min' => 'Le titre doit contenir au moins 3 caractères.',
            'content.required' => 'Le commentaire est obligatoire.',
            'content.min' => 'Le commentaire doit contenir au moins 10 caractères.',
            'note.required' => 'La note est obligatoire.',
            'note.min' => 'La note doit être entre 0 et 5.',
            'note.max' => 'La note doit être entre 0 et 5.',
        ]);

        $statut = auth()->user()->role === 'admin' ? 'validé' : 'en_attente';

        Commentaire::create([
            'titre' => $validated['titre'],
            'content' => $validated['content'],
            'note' => $validated['note'],
            'statut' => $statut,
            'user_id' => Auth::id(),
            'film_id' => $film->id,
        ]);

        $message = $statut === 'validé'
            ? 'Commentaire publié avec succès.'
            : 'Votre commentaire a été soumis et est en attente de validation.';

        return redirect()->route('films.show', $film)->with('success', $message);
    }


    public function index()
    {
        $users = \App\Models\User::paginate(10);
        $commentairesEnAttente = Commentaire::with(['user', 'film'])
            ->where('statut', 'en_attente')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.index', compact('users', 'commentairesEnAttente'));
    }


    public function valider(Commentaire $commentaire)
    {
        $commentaire->update(['statut' => 'validé']);

        return redirect()->route('admin.commentaires.index')
            ->with('success', 'Commentaire validé avec succès.');
    }

    public function supprimer(Commentaire $commentaire)
    {
        $commentaire->update(['statut' => 'supprimé']);

        return redirect()->route('admin.commentaires.index')
            ->with('success', 'Commentaire supprimé avec succès.');
    }

    public function edit(Commentaire $commentaire)
    {
        if ($commentaire->user_id !== Auth::id()) {
            abort(403);
        }
        return view('commentaires.edit', compact('commentaire'));
    }

    public function update(Request $request, Commentaire $commentaire)
    {
        if ($commentaire->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'titre' => 'required|string|min:3|max:100',
            'content' => 'required|string|min:10|max:1000',
            'note' => 'required|numeric|min:0|max:5',
        ]);

        $commentaire->update(array_merge($validated, ['statut' => 'en_attente']));

        return redirect()->route('profile.show')
            ->with('success', 'Commentaire modifié et soumis à validation.');
    }

    public function destroy(Commentaire $commentaire)
    {
        // Vérifier que l'utilisateur est admin ou propriétaire
        if (auth()->user()->role !== 'admin' && auth()->id() !== $commentaire->user_id) {
            abort(403);
        }

        $film = $commentaire->film;
        $commentaire->delete();

        return redirect()->back()->with('success', 'Commentaire supprimé avec succès.');
    }

}
