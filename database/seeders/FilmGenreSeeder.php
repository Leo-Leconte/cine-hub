<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Film;
use App\Models\Genre;

class FilmGenreSeeder extends Seeder
{
    public function run()
    {
        $films = Film::all();
        $genres = Genre::all();

        foreach ($films as $film) {
            // Attache 1 à 3 genres aléatoires à chaque film
            $film->genres()->attach(
                $genres->random(rand(1,3))->pluck('id')->toArray()
            );
        }
    }
}
