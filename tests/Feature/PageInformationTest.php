<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Menu;
use App\Models\PageInformation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PageInformationTest extends TestCase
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

    private function createPage(array $overrides = []): PageInformation
    {
        return PageInformation::create(array_merge([
            'titre'   => 'Page test',
            'slug'    => 'page-test',
            'contenu' => 'Contenu de test',
            'publiee' => true,
        ], $overrides));
    }

    // TFI01 — Affichage pages publiées (visiteur)
    public function test_index_returns_only_published_pages(): void
    {
        $this->createPage(['slug' => 'publiee', 'publiee' => true]);
        $this->createPage(['slug' => 'brouillon', 'publiee' => false]);

        $response = $this->getJson('/api/pages');

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertCount(1, $data);
        $this->assertEquals('publiee', $data[0]['slug']);
    }

    // TFI02 — Accès page par slug
    public function test_show_returns_page_by_slug(): void
    {
        $this->createPage(['titre' => 'Ma Page', 'slug' => 'ma-page']);

        $response = $this->getJson('/api/pages/ma-page');

        $response->assertStatus(200)
                 ->assertJsonFragment(['titre' => 'Ma Page']);
    }

    // TFI03 — Page inexistante retourne 404
    public function test_show_returns_404_for_unknown_slug(): void
    {
        $response = $this->getJson('/api/pages/inexistant');
        $response->assertStatus(404);
    }

    // TFI04 — Création page par admin
    public function test_admin_can_create_page(): void
    {
        $token = $this->adminToken();

        $response = $this->withToken($token)->postJson('/api/admin/pages', [
            'titre'   => 'Nouvelle page',
            'slug'    => 'nouvelle-page',
            'contenu' => 'Du contenu',
            'publiee' => 1,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('page_informations', ['slug' => 'nouvelle-page']);
    }

    // TFI05 — Modification page par admin
    public function test_admin_can_update_page(): void
    {
        $token = $this->adminToken();
        $page  = $this->createPage();

        $response = $this->withToken($token)->putJson("/api/admin/pages/{$page->id}", [
            'titre'   => 'Titre modifié',
            'slug'    => 'page-test',
            'contenu' => 'Contenu modifié',
            'publiee' => 1,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('page_informations', ['titre' => 'Titre modifié']);
    }

    // Non-régression — visiteur ne peut pas accéder au back-office pages
    public function test_guest_cannot_access_admin_pages(): void
    {
        $response = $this->getJson('/api/admin/pages');
        $response->assertStatus(401);
    }
}
