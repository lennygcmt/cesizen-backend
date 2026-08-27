<?php

namespace Database\Seeders;

use App\Models\ExerciceRespiration;
use Illuminate\Database\Seeder;

class ExerciceRespirationSeeder extends Seeder
{
    public function run(): void
    {
        ExerciceRespiration::create([
            'nom'               => '748',
            'duree_inspiration' => 7,
            'duree_apnee'       => 4,
            'duree_expiration'  => 8,
            'actif'             => true,
            'description'       => 'Exercice relaxant pour réduire l\'anxiété. Idéal avant le coucher ou en situation de stress aigu.',
        ]);

        ExerciceRespiration::create([
            'nom'               => '55',
            'duree_inspiration' => 5,
            'duree_apnee'       => 0,
            'duree_expiration'  => 5,
            'actif'             => true,
            'description'       => 'Cohérence cardiaque classique. 5 secondes d\'inspiration, 5 secondes d\'expiration. Pratique simple à adopter au quotidien.',
        ]);

        ExerciceRespiration::create([
            'nom'               => '46',
            'duree_inspiration' => 4,
            'duree_apnee'       => 0,
            'duree_expiration'  => 6,
            'actif'             => true,
            'description'       => 'Respiration apaisante avec expiration prolongée. L\'expiration plus longue active le système parasympathique et favorise la détente.',
        ]);
    }
}
