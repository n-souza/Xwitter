<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_is_displayed(): void
    {
        $this->get(route('register'))->assertOk();
    }

    public function test_new_user_can_register_as_common_active_user(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Maria',
            'email' => 'maria@email.teste',
            'password' => 'senha-segura',
            'password_confirmation' => 'senha-segura',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');
        $this->assertGuest();

        $user = User::where('email', 'maria@email.teste')->firstOrFail();
        $this->assertSame(UserRole::User, $user->role);
        $this->assertTrue($user->active);
        $this->assertTrue(Hash::check('senha-segura', $user->password));
    }

    public function test_email_must_be_unique(): void
    {
        User::factory()->create(['email' => 'maria@email.teste']);

        $response = $this->post(route('register.store'), [
            'name' => 'Maria',
            'email' => 'maria@email.teste',
            'password' => 'senha-segura',
            'password_confirmation' => 'senha-segura',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertSame(1, User::where('email', 'maria@email.teste')->count());
    }

    public function test_password_must_be_confirmed_and_have_minimum_length(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Maria',
            'email' => 'maria@email.teste',
            'password' => 'curta',
            'password_confirmation' => 'outra',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'maria@email.teste']);
    }
}
