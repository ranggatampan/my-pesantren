<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke akun Anda');
    }

    public function test_register_page_can_be_rendered(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat akun wali santri');
    }

    public function test_admin_is_redirected_to_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'password' => 'Password#123',
        ]);

        $this->post('/login', [
            'email' => 'admin@example.test',
            'password' => 'Password#123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_wali_santri_is_redirected_to_parent_dashboard_after_login(): void
    {
        $wali = User::factory()->waliSantri()->create([
            'email' => 'wali@example.test',
            'password' => 'Password#123',
        ]);

        $this->post('/login', [
            'email' => 'wali@example.test',
            'password' => 'Password#123',
        ])->assertRedirect(route('parent.dashboard'));

        $this->assertAuthenticatedAs($wali);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'wali@example.test',
            'password' => 'Password#123',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'wali@example.test',
            'password' => 'kata-sandi-salah',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_new_registration_creates_wali_santri_and_logs_in(): void
    {
        $this->post('/register', [
            'name' => 'Bapak Santri',
            'email' => 'bapak@example.test',
            'password' => 'Password#123',
            'password_confirmation' => 'Password#123',
        ])->assertRedirect(route('parent.dashboard'));

        $this->assertAuthenticated();

        $user = User::query()->where('email', 'bapak@example.test')->firstOrFail();

        $this->assertSame(UserRole::WaliSantri, $user->role);
        $this->assertSame('Bapak Santri', $user->name);
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'Bapak Santri',
            'email' => 'bapak@example.test',
            'password' => 'Password#123',
            'password_confirmation' => 'Password#321',
        ])->assertRedirect('/register')
            ->assertSessionHasErrors('password');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'bapak@example.test']);
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'bapak@example.test']);

        $this->from('/register')->post('/register', [
            'name' => 'Bapak Santri',
            'email' => 'bapak@example.test',
            'password' => 'Password#123',
            'password_confirmation' => 'Password#123',
        ])->assertRedirect('/register')
            ->assertSessionHasErrors([
                'email' => 'Alamat email sudah terdaftar.',
            ]);

        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->waliSantri()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('landing'));

        $this->assertGuest();
    }

    public function test_authenticated_user_is_redirected_away_from_login_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/login')
            ->assertRedirect(route('admin.dashboard'));
    }
}
