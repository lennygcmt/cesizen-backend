<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ExerciceRespiration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExerciceRespirationTest extends TestCase
{
    use RefreshDatabase;

    private function adminToken(): string
    {
        $admin = User::create([
            'nom'      => 'Admin',
            'prenom'   => 'Super',
            'email'    => 'admin@test.fr',
            'password' => Hash::make('Admin123!'),
            'role'     => 'admin',
            'actif'    => true,
        ]);
        return $admin->createToken('test')->plainTextToken;
    }

    private function createExercice(array $overrides = []): ExerciceRespiration
    {
        return ExerciceRespiration::create(array_merge([
            'nom'               => '748',
            'duree_inspiration' => 7,
            'duree_apnee'       => 4,
            'duree_expiration'  => 8,
            'actif'             => true,
        ], $overrides));
    }

    // TFR01 — Affichage exercices actifs (visiteur)
    public function test_index_returns_only_active_exercices(): void
    {
        $this->createExercice(['nom' => 'Actif', 'actif' => true]);
        $this->createExercice(['nom' => 'Inactif', 'actif' => false]);

        $response = $this->getJson('/api/exercices');

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertCount(1, $data);
        $this->assertEquals('Actif', $data[0]['nom']);
    }

    // TFR02 — Sélection d'un exercice (données complètes)
    public function test_exercice_has_all_required_fields(): void
    {
        $this->createExercice();

        $response = $this->getJson('/api/exercices');

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'nom'               => '748',
                     'duree_inspiration' => 7,
                     'duree_apnee'       => 4,
                     'duree_expiration'  => 8,
                 ]);
    }

    // TFR04 — Désactivation exercice par admin
    public function test_admin_can_toggle_exercice(): void
    {
        $token    = $this->adminToken();
        $exercice = $this->createExercice(['actif' => true]);

        $response = $this->withToken($token)->putJson("/api/admin/exercices/{$exercice->id}/toggle");

        $response->assertStatus(200);
        $this->assertDatabaseHas('exercice_respirations', ['id' => $exercice->id, 'actif' => false]);
    }

    // TFR05 — Ajout exercice par admin
    public function test_admin_can_create_exercice(): void
    {
        $token = $this->adminToken();

        $response = $this->withToken($token)->postJson('/api/admin/exercices', [
            'nom'               => 'Personnalisé',
            'duree_inspiration' => 4,
            'duree_apnee'       => 0,
            'duree_expiration'  => 6,
            'description'       => 'Exercice 4-6',
            'actif'             => true,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('exercice_respirations', ['nom' => 'Personnalisé']);
    }

    // Non-régression — visiteur ne peut pas accéder au back-office exercices
    public function test_guest_cannot_access_admin_exercices(): void
    {
        $response = $this->getJson('/api/admin/exercices');
        $response->assertStatus(401);
    }
}
