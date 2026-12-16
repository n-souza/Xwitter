<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Autentica um usuário comum (cria um se nenhum for passado).
     */
    protected function loginAsUser(?User $user = null): User
    {
        $user ??= User::factory()->create();

        $this->actingAs($user);

        return $user;
    }

    /**
     * Autentica um administrador (cria um se nenhum for passado).
     */
    protected function loginAsAdmin(?User $admin = null): User
    {
        $admin ??= User::factory()->admin()->create();

        $this->actingAs($admin);

        return $admin;
    }
}
