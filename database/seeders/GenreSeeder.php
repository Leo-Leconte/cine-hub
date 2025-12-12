<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run()
    {
        $genres = ['Action','Aventure','Comédie','Drame','Horreur','Fantastique','Science-fiction','Thriller','Romance'];

        foreach ($genres as $g) {
            \App\Models\Genre::create(['nom' => $g]);
        }
    }
}
