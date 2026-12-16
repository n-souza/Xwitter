<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_displayed(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => 'senh@123']);

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'senh@123',
        ]);

        $response->assertRedirect(route('painel'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_session_id_is_regenerated_on_login(): void
    {
        $user = User::factory()->create(['password' => 'senh@123']);

        $this->startSession();
        $before = session()->getId();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'senh@123',
        ]);

        $this->assertNotSame($before, session()->getId());
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        $user = User::factory()->create(['password' => 'senh@123']);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'errada',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('erro');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->inactive()->create(['password' => 'senh@123']);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'senh@123',
        ])->assertSessionHas('erro');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        $user = User::factory()->create(['password' => 'senh@123']);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), ['email' => $user->email, 'password' => 'errada']);
        }

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'errada'])
            ->assertTooManyRequests();
    }

    public function test_user_can_logout(): void
    {
        $this->loginAsUser();

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_guest_is_redirected_from_protected_pages(): void
    {
        $this->get(route('painel'))->assertRedirect(route('login'));
        $this->get(route('posts.create'))->assertRedirect(route('login'));
        $this->get(route('admin'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_sees_panel_with_own_email(): void
    {
        $user = $this->loginAsUser();

        $this->get(route('painel'))
            ->assertOk()
            ->assertSee($user->email);
    }

    public function test_user_deactivated_during_session_is_logged_out(): void
    {
        $user = $this->loginAsUser();

        $user->update(['active' => false]);

        $this->get(route('painel'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('erro');

        $this->assertGuest();
    }
}
