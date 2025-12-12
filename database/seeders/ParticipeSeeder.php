<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ParticipeSeeder extends Seeder
{
    public function run()
    {
        $films = \App\Models\Film::all();
        $acteurs = \App\Models\Acteur::all();

        foreach ($films as $film) {
            $film->acteurs()->attach(
                $acteurs->random(rand(3,7))->mapWithKeys(function($acteur){
                    return [
                        $acteur->id => [
                            'role' => fake()->jobTitle(),
                            'note' => fake()->numberBetween(1,10)
                        ]
                    ];
                })->toArray()
            );
        }
    }
}

