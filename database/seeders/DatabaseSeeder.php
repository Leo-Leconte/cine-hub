<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(FilmSeeder::class);
        $this->call(MediaSeeder::class);
        $this->call(GenreSeeder::class);
        $this->call(ActeurSeeder::class);
        $this->call(FilmGenreSeeder::class);
        $this->call(ParticipeSeeder::class);
    }
}
