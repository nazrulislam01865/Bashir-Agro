<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Website\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SectionSettingsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_focus_heading_from_focus_area_menu(): void
    {
        $this->seed();
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->put('/admin/section-settings/focus', [
            'focus_eyebrow' => 'Our work',
            'focus_title' => 'Connected farming areas',
            'focus_description' => 'Updated section description.',
        ])->assertRedirect();

        $this->assertSame('Our work', SiteSetting::query()->where('key', 'focus_eyebrow')->value('value'));
        $this->assertSame('Connected farming areas', SiteSetting::query()->where('key', 'focus_title')->value('value'));
    }

    public function test_footer_uses_single_inline_legal_message(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('Bashir Agro. All rights reserved.')
            ->assertSee('Website designed and developed by')
            ->assertSee('https://itqanconsulting.com/', false)
            ->assertDontSee('Sample photography: Unsplash.');
    }
}
