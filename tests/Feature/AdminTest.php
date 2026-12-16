<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_users(): void
    {
        $this->loginAsAdmin();
        $other = User::factory()->create(['name' => 'Fulano']);

        $this->get(route('admin'))
            ->assertOk()
            ->assertSee('Fulano')
            ->assertSee($other->email);
    }

    public function test_common_user_cannot_access_admin_area(): void
    {
        $this->loginAsUser();
        $target = User::factory()->create();

        $this->get(route('admin'))->assertForbidden();
        $this->get(route('admin.users.edit', $target))->assertForbidden();
        $this->put(route('admin.users.update', $target), [
            'name' => 'Hacker',
            'email' => $target->email,
            'role' => UserRole::Admin->value,
        ])->assertForbidden();
        $this->post(route('admin.users.toggle-active', $target))->assertForbidden();

        $this->assertSame(UserRole::User, $target->fresh()->role);
        $this->assertTrue($target->fresh()->active);
    }

    public function test_admin_link_is_hidden_from_common_users(): void
    {
        $this->loginAsUser();

        $this->get(route('painel'))->assertDontSee('>Admin</a>', false);
    }

    public function test_admin_link_is_shown_to_admins(): void
    {
        $this->loginAsAdmin();

        $this->get(route('painel'))->assertSee('>Admin</a>', false);
    }

    public function test_admin_can_edit_and_update_user(): void
    {
        $this->loginAsAdmin();
        $target = User::factory()->create();

        $this->get(route('admin.users.edit', $target))->assertOk();

        $this->put(route('admin.users.update', $target), [
            'name' => 'Novo Nome',
            'email' => 'novo@email.teste',
            'role' => UserRole::Admin->value,
            'password' => 'nova-senha-123',
            'password_confirmation' => 'nova-senha-123',
        ])->assertRedirect(route('admin'));

        $target->refresh();
        $this->assertSame('Novo Nome', $target->name);
        $this->assertSame('novo@email.teste', $target->email);
        $this->assertSame(UserRole::Admin, $target->role);
        $this->assertTrue(Hash::check('nova-senha-123', $target->password));
    }

    public function test_update_without_password_keeps_current_password(): void
    {
        $this->loginAsAdmin();
        $target = User::factory()->create(['password' => 'senh@123']);

        $this->put(route('admin.users.update', $target), [
            'name' => $target->name,
            'email' => $target->email,
            'role' => UserRole::User->value,
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('senh@123', $target->fresh()->password));
    }

    public function test_admin_can_toggle_other_user_status(): void
    {
        $this->loginAsAdmin();
        $target = User::factory()->create();

        $this->post(route('admin.users.toggle-active', $target))->assertSessionHas('status');
        $this->assertFalse($target->fresh()->active);

        $this->post(route('admin.users.toggle-active', $target));
        $this->assertTrue($target->fresh()->active);
    }

    public function test_admin_cannot_deactivate_own_account(): void
    {
        $admin = $this->loginAsAdmin();

        $this->post(route('admin.users.toggle-active', $admin))->assertForbidden();

        $this->assertTrue($admin->fresh()->active);
    }
}
