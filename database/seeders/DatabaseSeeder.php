<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Création de l'Administrateur par défaut
        User::create([
            'name' => 'Mame Penda',
            'email' => 'mamapendadiaw176@gmail.com', // Ton email de connexion
            'password' => Hash::make('password'), // Ton mot de passe (ici: "password")
        ]);
    }
}