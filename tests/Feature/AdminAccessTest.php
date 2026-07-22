<?php

namespace Tests\Feature;

use App\Http\Middleware\EnforceAdminIdleTimeout;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_admin_can_open_dashboard(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Website controls');
    }

    public function test_non_admin_cannot_open_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }
    public function test_admin_is_logged_out_after_thirty_minutes_of_inactivity(): void
    {
        config()->set('admin.session_timeout_minutes', 30);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->withSession([
                EnforceAdminIdleTimeout::SESSION_KEY => now()->subMinutes(31)->timestamp,
            ])
            ->get('/admin')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Your session expired after 30 minutes of inactivity. Please sign in again.');

        $this->assertGuest();
    }

    public function test_recent_admin_activity_keeps_the_session_open(): void
    {
        config()->set('admin.session_timeout_minutes', 30);
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)
            ->withSession([
                EnforceAdminIdleTimeout::SESSION_KEY => now()->subMinutes(29)->timestamp,
            ])
            ->get('/admin');

        $response->assertOk();
        $this->assertAuthenticatedAs($admin);
        $this->assertGreaterThan(
            now()->subMinute()->timestamp,
            (int) session(EnforceAdminIdleTimeout::SESSION_KEY),
        );
    }

    public function test_session_expired_route_logs_out_and_returns_a_red_login_message(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post('/admin/session-expired')
            ->assertOk()
            ->assertJson(['redirect' => route('login')])
            ->assertSessionHas('error');

        $this->assertGuest();

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Your session expired after 30 minutes of inactivity. Please sign in again.');
    }

    public function test_admin_heartbeat_keeps_the_server_session_active(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->withSession([
                EnforceAdminIdleTimeout::SESSION_KEY => now()->subMinutes(5)->timestamp,
            ])
            ->post('/admin/session/heartbeat')
            ->assertNoContent();

        $this->assertAuthenticatedAs($admin);
        $this->assertGreaterThan(
            now()->subMinute()->timestamp,
            (int) session(EnforceAdminIdleTimeout::SESSION_KEY),
        );
    }

}
