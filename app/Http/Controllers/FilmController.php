<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Support\Facades\Cookie;

class FilmController extends Controller
{
    public function index()
    {
        $query = Film::query();
        $duree = request()->input('duree', null);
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
            'films' => $films
        ]);
    }

    public function show(Film $film) {
        return view('films.details', [
            'film' => $film
        ]);
    }
}
