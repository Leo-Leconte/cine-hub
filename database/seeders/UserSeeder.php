<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Assurez-vous d'importer votre modèle User

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Création d'un administrateur
        User::create([
            'name' => 'Admin Admin',
            'email' => 'admin@cinehub.fr',
            'password' => 'AdminAdmin' // Mot de passe crypté
        ]);

        // 2. Création d'un utilisateur standard
        User::create([
            'name' => 'Nahel Delille',
            'email' => 'nahel.delille1507@gmail.com',
            'password' => 'NahelNahel'
        ]);
    }
}
