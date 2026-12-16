<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaintenanceTest extends TestCase
{
    use RefreshDatabase;

    private string $flag;

    protected function setUp(): void
    {
        parent::setUp();

        $this->flag = storage_path('framework/maintenance.flag');
        touch($this->flag);
    }

    protected function tearDown(): void
    {
        @unlink($this->flag);

        parent::tearDown();
    }

    public function test_guest_sees_maintenance_page(): void
    {
        $this->get(route('home'))->assertStatus(503);
    }

    public function test_login_stays_available_during_maintenance(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_common_user_is_blocked_during_maintenance(): void
    {
        $this->loginAsUser();

        $this->get(route('painel'))->assertStatus(503);
    }

    public function test_admin_can_use_the_site_during_maintenance(): void
    {
        $this->loginAsAdmin();

        $this->get(route('home'))->assertOk();
        $this->get(route('admin'))->assertOk();
    }
}
