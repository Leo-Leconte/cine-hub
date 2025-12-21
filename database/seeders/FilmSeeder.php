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

        foreach ($films as $film) {
            Commentaire::create([
                'user_id' => $users->random()->id,
                'film_id' => $film->id,
                'titre' => 'Mon avis sur ce film',
                'content' => 'Super film !',
                'note' => rand(1, 5) + (rand(0, 1) * 0.5),
                'statut' => 'validé',
            ]);
        }
    }
}
