<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_guest_is_redirected_to_login_from_parent_dashboard(): void
    {
        $this->get('/parent/dashboard')->assertRedirect(route('login'));
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Admin');
    }

    public function test_admin_cannot_access_parent_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/parent/dashboard')
            ->assertForbidden()
            ->assertSee('Akses ditolak');
    }

    public function test_wali_santri_can_access_parent_dashboard(): void
    {
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->get('/parent/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Wali Santri');
    }

    public function test_wali_santri_cannot_access_admin_dashboard(): void
    {
        $wali = User::factory()->waliSantri()->create();

        $this->actingAs($wali)
            ->get('/admin/dashboard')
            ->assertForbidden()
            ->assertSee('Akses ditolak');
    }
}
