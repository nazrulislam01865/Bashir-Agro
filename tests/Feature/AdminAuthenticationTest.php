<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_uses_the_expected_route(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Username or email');

        $this->assertSame('/admin/login', route('login', absolute: false));
    }

    public function test_admin_can_login_with_username(): void
    {
        User::factory()->create([
            'username' => 'bashiradmin',
            'email' => 'admin@example.com',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);

        $this->post('/admin/login', [
            'login' => 'bashiradmin',
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_admin_can_login_with_email(): void
    {
        User::factory()->create([
            'username' => 'bashiradmin',
            'email' => 'admin@example.com',
            'password' => 'secret-password',
            'is_admin' => true,
        ]);

        $this->post('/admin/login', [
            'login' => 'admin@example.com',
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_admin_credentials_are_seeded_from_configuration(): void
    {
        config()->set('admin.credentials', [
            'name' => 'Environment Admin',
            'username' => 'environment-admin',
            'email' => 'environment@example.com',
            'password' => 'environment-secret',
        ]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::query()->where('username', 'environment-admin')->firstOrFail();

        $this->assertSame('Environment Admin', $admin->name);
        $this->assertSame('environment@example.com', $admin->email);
        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check('environment-secret', $admin->password));
    }

    public function test_rerunning_the_admin_seeder_updates_the_existing_admin(): void
    {
        config()->set('admin.credentials', [
            'name' => 'First Admin',
            'username' => 'first-admin',
            'email' => 'first@example.com',
            'password' => 'first-password',
        ]);
        $this->seed(AdminUserSeeder::class);

        config()->set('admin.credentials', [
            'name' => 'Updated Admin',
            'username' => 'updated-admin',
            'email' => 'updated@example.com',
            'password' => 'updated-password',
        ]);
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(1, User::query()->where('is_admin', true)->count());
        $this->assertDatabaseHas('users', [
            'name' => 'Updated Admin',
            'username' => 'updated-admin',
            'email' => 'updated@example.com',
            'is_admin' => true,
        ]);
    }
    public function test_authenticated_admin_posting_the_login_form_is_redirected_to_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post('/admin/login', [
                'login' => 'ignored',
                'password' => 'ignored',
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status', 'You are already signed in.');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_page_is_not_browser_cached(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private')
            ->assertHeader('Pragma', 'no-cache');
    }

}
