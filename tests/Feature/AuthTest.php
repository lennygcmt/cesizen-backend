<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(array $overrides = []): User
    {
        return User::create(array_merge([
            'nom'      => 'Dupont',
            'prenom'   => 'Jean',
            'email'    => 'jean.dupont@test.fr',
            'password' => Hash::make('Password123!'),
            'role'     => 'utilisateur',
            'actif'    => true,
        ], $overrides));
    }

    // TUU01 — Inscription avec données valides
    public function test_register_creates_user_and_returns_token(): void
    {
        $response = $this->postJson('/api/register', [
            'nom'                  => 'Martin',
            'prenom'               => 'Alice',
            'email'                => 'alice@test.fr',
            'password'             => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['token', 'user' => ['id', 'nom', 'prenom', 'email', 'role']]);

        $this->assertDatabaseHas('utilisateurs', ['email' => 'alice@test.fr']);
    }

    // TUU02 — Inscription avec email déjà utilisé
    public function test_register_fails_with_duplicate_email(): void
    {
        $this->createUser(['email' => 'existing@test.fr']);

        $response = $this->postJson('/api/register', [
            'nom'                  => 'Martin',
            'prenom'               => 'Alice',
            'email'                => 'existing@test.fr',
            'password'             => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(422);
    }

    // TFU01 — Connexion avec identifiants valides
    public function test_login_returns_token_for_valid_credentials(): void
    {
        $this->createUser(['email' => 'user@test.fr']);

        $response = $this->postJson('/api/login', [
            'email'    => 'user@test.fr',
            'password' => 'Password123!',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['token', 'user']);
    }

    // TFU02 — Connexion avec mauvais mot de passe
    public function test_login_fails_with_wrong_password(): void
    {
        $this->createUser(['email' => 'user@test.fr']);

        $response = $this->postJson('/api/login', [
            'email'    => 'user@test.fr',
            'password' => 'WrongPassword!',
        ]);

        $response->assertStatus(401);
    }

    // TFU03 — Connexion compte désactivé
    public function test_login_fails_for_inactive_account(): void
    {
        $this->createUser(['email' => 'inactive@test.fr', 'actif' => false]);

        $response = $this->postJson('/api/login', [
            'email'    => 'inactive@test.fr',
            'password' => 'Password123!',
        ]);

        $response->assertStatus(403)
                 ->assertJson(['message' => 'Ce compte a été désactivé']);
    }

    // TFU04 — Déconnexion
    public function test_logout_deletes_token(): void
    {
        $user  = $this->createUser();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withToken($token)->postJson('/api/logout');

        $response->assertStatus(200);
    }

    // Modification de profil
    public function test_update_profile_changes_user_data(): void
    {
        $user  = $this->createUser();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withToken($token)->putJson('/api/user/profile', [
            'nom'    => 'Durand',
            'prenom' => 'Jean',
            'email'  => 'jean.dupont@test.fr',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('utilisateurs', ['nom' => 'Durand', 'email' => 'jean.dupont@test.fr']);
    }
}
