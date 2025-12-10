<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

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
            'password' => Hash::make('AdminAdmin'), // mot de passe hashé
            'role' => 'admin',
        ]);

        // 2. Création d'un gestionnaire
        User::create([
            'name' => 'Gestionnaire Test',
            'email' => 'gestionnaire@cinehub.fr',
            'password' => Hash::make('GestionGestion'),
            'role' => 'gestionnaire',
        ]);

        // 3. Création d'un utilisateur standard
        User::create([
            'name' => 'Nahel Delille',
            'email' => 'nahel.delille1507@gmail.com',
            'password' => Hash::make('NahelNahel'),
            'role' => 'user',
        ]);
    }
}
