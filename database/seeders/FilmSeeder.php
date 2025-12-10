<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Film;
use App\Models\User;
use App\Models\Commentaire;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        $films = Film::factory()->count(10)->create();

        $users = User::all();

        // Ajouter un commentaire aléatoire pour chaque film par un utilisateur aléatoire
        foreach ($films as $film) {
            Commentaire::create([
                'user_id' => $users->random()->id,
                'film_id' => $film->id,
                'content' => 'Super film !', // Correction ici
                'note' => rand(1, 5),        // si note existe
                'statut' => 'valide',        // si statut existe
            ]);
        }
    }
}
