<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Website\Models\NavigationItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_navigation_item(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post('/admin/navigation-items', [
            'label' => 'About Us',
            'section_key' => 'about',
            'is_active' => '1',
        ])->assertRedirect(route('admin.navigation-items.index'));

        $this->assertDatabaseHas('navigation_items', [
            'label' => 'About Us',
            'section_key' => 'about',
            'is_active' => true,
        ]);
    }

    public function test_duplicate_section_is_rejected(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        NavigationItem::create(['label' => 'About', 'section_key' => 'about', 'is_active' => true]);

        $this->actingAs($admin)->post('/admin/navigation-items', [
            'label' => 'Another About Link',
            'section_key' => 'about',
            'is_active' => '1',
        ])->assertSessionHasErrors('section_key');
    }
}
