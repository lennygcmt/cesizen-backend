<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function test_is_admin_returns_true_for_admin_role(): void
    {
        $user = new User(['role' => 'admin']);
        $this->assertTrue($user->isAdmin());
    }

    public function test_is_admin_returns_false_for_utilisateur_role(): void
    {
        $user = new User(['role' => 'utilisateur']);
        $this->assertFalse($user->isAdmin());
    }

    public function test_user_table_name_is_utilisateurs(): void
    {
        $user = new User();
        $this->assertEquals('utilisateurs', $user->getTable());
    }

    public function test_password_is_in_hidden_fields(): void
    {
        $user = new User();
        $this->assertContains('password', $user->getHidden());
    }

    public function test_token_reset_is_in_hidden_fields(): void
    {
        $user = new User();
        $this->assertContains('token_reset', $user->getHidden());
    }
}
