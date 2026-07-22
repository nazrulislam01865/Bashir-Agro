<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_canonical_admin_login_route_is_available(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Welcome back');

        $this->assertSame('/admin/login', route('login', absolute: false));
    }

    public function test_legacy_login_url_redirects_to_admin_login(): void
    {
        $this->get('/login')->assertRedirect('/admin/login');
    }

    public function test_guest_opening_admin_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_authenticated_admin_opening_login_is_redirected_to_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get('/admin/login')
            ->assertRedirect(route('admin.dashboard'));
    }
}
