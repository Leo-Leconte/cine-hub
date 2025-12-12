<?php

namespace Database\Factories;

use App\Models\Film;
use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Media>
 */
class MediaFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Media::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = [
            'image/jpeg',   // Ex: Affiche ou photo de film
            'image/png',    // Ex: Photo de plateau
            'video/mp4',    // Ex: Bande-annonce (souvent URL externe)
        ];

        $type = $this->faker->randomElement($types);

        if ($type === 'video/mp4') {
            $url = $this->faker->url();
            $description = 'Bande-annonce officielle';
        } else {
            $filename = $this->faker->uuid() . '.' . ($type === 'image/png' ? 'png' : 'jpg');
            $url = 'medias/' . $filename;
            $description = $this->faker->sentence(4);
        }

        return [
            'film_id' => Film::factory(),
            'type' => $type,
            'url' => $url,
            'description' => $description,
        ];
    }
}
