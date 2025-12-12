<?php

namespace Database\Seeders;

use App\Models\Film;
use App\Models\Media;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('medias')->truncate();

        $films = Film::all();

        if ($films->isEmpty()) {
            return;
        }

        $films->each(function ($film) {
            Media::factory()->count(rand(1, 3))->create([
                'film_id' => $film->id,
            ]);
        });
    }
}
