<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::create(['libelle' => 'Santé mentale', 'ordre' => 1, 'visible' => true]);
        Menu::create(['libelle' => 'Gestion du stress', 'ordre' => 2, 'visible' => true]);
        Menu::create(['libelle' => 'Prévention', 'ordre' => 3, 'visible' => true]);
        Menu::create(['libelle' => 'Ressources', 'ordre' => 4, 'visible' => true]);
    }
}
