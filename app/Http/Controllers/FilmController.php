<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Gate;


class FilmController extends Controller
{
    public function index()
    {
        $query = Film::query();
        $duree = request()->input('duree', null);
        $titreFilter = request()->input('titre');
        $dureeCookie = request()->cookie('duree', null);

        // Déterminer la durée
        if (!isset($duree) && !isset($dureeCookie)) {
            $duree = 'All';
        } else {
            if (!isset($duree)) {
                $duree = $dureeCookie;
            }
        }

        // Mettre à jour le cookie
        Cookie::queue('duree', $duree, 10);

        if ($titreFilter) {
            // where...LIKE pour rechercher le terme n'importe où dans le titre
            $query->where('titre', 'LIKE', '%' . $titreFilter . '%');
        }

        // Récupérer les films
        if ($duree != 'All') {
            switch ($duree) {
                case 'court':
                    $query->where('duree', '<', 90);
                    break;
                case 'moyen':
                    $query->whereBetween('duree', [90, 120]);
                    break;
                case 'long':
                    $query->where('duree', '>', 120);
                    break;
            }
        }

        $films = $query->get();

        $categories = collect([
            'court' => 'Court (< 90 min)',
            'moyen' => 'Moyen (90-120 min)',
            'long' => 'Long (> 120 min)'
        ]);

        return view('films.liste', [
            'titre' => "Liste des films",
            'duree' => $duree,
            'categories' => $categories,
            'films' => $films,
            'titreFilter' => $titreFilter
        ]);
    }

    //ICI POUR CREER UN FILM
    public function create()
    {
        // Vérifie si l'utilisateur a la permission de créer via le Gate
        Gate::authorize('create', Film::class);
        // Affiche le formulaire de création d'un film
        return view('films.create');
    }

    public function store(Request $request)
    {
        // Vérifie si l'utilisateur a la permission de stocker (créer) via le Gate
        Gate::authorize('create', Film::class);
        // Validation des données
        $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'required|string',
            'duree' => 'required|integer|min:1',
            'note' => 'required|numeric|min:0|max:5',
            'media' => 'nullable|url',
        ],
            [
                // Messages génériques
                '*.required' => 'Le champ :attribute est obligatoire.',
                '*.integer' => 'Le champ :attribute doit être un nombre entier.',
                '*.string' => 'Le champ :attribute doit être une chaîne de caractères.',
                '*.numeric' => 'Le champ :attribute doit être un nombre.',
                '*.max' => 'Le champ :attribute ne doit pas dépasser :max caractères ou valeur.',
                '*.min' => 'Le champ :attribute doit être au moins de :min.',

                //Message spécifique
                'date_sortie.required' => 'La date de sortie est obligatoire.',
                'date_sortie.date' => 'La date de sortie doit être une date valide (AAAA-MM-JJ).',

                'media.url' => 'L\'adresse (URL) de l\'affiche doit être un lien valide.',

                'note.min' => 'La note doit être supérieure ou égale à :min.',
                'note.max' => 'La note ne peut pas dépasser :max.',

                'duree.min' => 'La durée doit être d\'au moins :min minute(s).',
            ]
        );

        // Création du film
        Film::create([
            'titre' => $request->input('titre'),
            'date_sortie' => $request->input('date_sortie'),
            'synopsis' => $request->input('synopsis'),
            'duree' => $request->input('duree'),
            'note' => $request->input('note'),
            'media' => $request->input('media'),
        ]);

        // Redirection AVEC message de succès
        return redirect()->route('films.index')->with('success', 'Le film a été créé avec succès.');
    }

    //ICI POUR MODIFIER UN FILM
    public function edit($id)
    {
        $film = Film::findOrFail($id);
        // Vérifie si l'utilisateur a la permission de modifier via le Gate
        Gate::authorize('update', $film);
        return view('films.edit', compact('film'));
    }

    public function update(Request $request, $id)
    {
        // Validation des données
        $request->validate([
            'titre' => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis' => 'required|string',
            'duree' => 'required|integer|min:1',
            'note' => 'required|numeric|min:0|max:5',
            'media' => 'nullable|url',
        ],
            [
                // Messages génériques
                '*.required' => 'Le champ :attribute est obligatoire.',
                '*.integer' => 'Le champ :attribute doit être un nombre entier.',
                '*.string' => 'Le champ :attribute doit être une chaîne de caractères.',
                '*.numeric' => 'Le champ :attribute doit être un nombre.',
                '*.max' => 'Le champ :attribute ne doit pas dépasser :max caractères ou valeur.',
                '*.min' => 'Le champ :attribute doit être au moins de :min.',

                //Message spécifique
                'date_sortie.required' => 'La date de sortie est obligatoire.',
                'date_sortie.date' => 'La date de sortie doit être une date valide (AAAA-MM-JJ).',

                'media.url' => 'L\'adresse (URL) de l\'affiche doit être un lien valide.',

                'note.min' => 'La note doit être supérieure ou égale à :min.',
                'note.max' => 'La note ne peut pas dépasser :max.',

                'duree.min' => 'La durée doit être d\'au moins :min minute(s).',
            ]
        );

        // Récupération du film
        $film = Film::findOrFail($id);

        // Vérifie si l'utilisateur a la permission de modifier via le Gate
        Gate::authorize('update', $film);

        // Mise à jour des champs
        $film->update([
            'titre' => $request->input('titre'),
            'date_sortie' => $request->input('date_sortie'),
            'synopsis' => $request->input('synopsis'),
            'duree' => $request->input('duree'),
            'note' => $request->input('note'),
            'media' => $request->input('media'),
        ]);

        // Redirection avec message de succès
        return redirect()->route('films.index')->with('success', 'Film mis à jour avec succès.');
    }

    //ICI SUPPRIMER UN FILM
    public function destroy($id)
    {
        // Récupération du film
        $film = Film::findOrFail($id);

        // Vérifie si l'utilisateur a la permission de supprimer via le Gate
        Gate::authorize('delete', $film);

        // Suppression du film
        $film->delete();

        // Redirection avec un message de succès
        return redirect()
            ->route('films.index')
            ->with('success', 'Le film a été supprimé avec succès.');

    }

    // App/Http/Controllers/FilmController.php

    public function show(Film $film)
    {
        // Chargement anticipé des relations :
        // 'genres', 'acteurs' et 'commentaires' (avec l'utilisateur associé)
        $film->load('genres', 'acteurs', 'commentaires.user');

        // Assurez-vous que l'autorisation est correcte
        Gate::authorize('view', $film);

        return view('films.details', [
            'film' => $film
        ]);
    }
}
