<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Film>
 */
class FilmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(3), // titre avec 3 mots
            'date_sortie' => $this->faker->date(), // date aléatoire
            'synopsis' => $this->faker->paragraph(), // résumé du film
            'duree' => $this->faker->numberBetween(80, 180), // durée entre 80 et 180 minutes
            'note' => $this->faker->randomFloat(1, 0, 5), // note entre 0.0 et 5.0
        ];
    }
}
