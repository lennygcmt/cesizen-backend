<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nom'      => 'Admin',
            'prenom'   => 'Super',
            'email'    => 'admin@cesizen.fr',
            'password' => Hash::make('Admin@CesiZen2024!'),
            'role'     => 'admin',
            'actif'    => true,
        ]);

        User::create([
            'nom'      => 'Dupont',
            'prenom'   => 'Jean',
            'email'    => 'user@cesizen.fr',
            'password' => Hash::make('User@CesiZen2024!'),
            'role'     => 'utilisateur',
            'actif'    => true,
        ]);

        User::create([
            'nom'      => 'Martin',
            'prenom'   => 'Marie',
            'email'    => 'marie@cesizen.fr',
            'password' => Hash::make('User@CesiZen2024!'),
            'role'     => 'utilisateur',
            'actif'    => false,
        ]);
    }
}
