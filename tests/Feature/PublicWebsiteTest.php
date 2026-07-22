<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_homepage_renders_all_main_sections(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('Good food starts with honest farming.')
            ->assertSee('Four areas. One connected farm.')
            ->assertSee('Mission')
            ->assertSee("Owner's message")
            ->assertSee('Let’s grow something good.')
            ->assertSee('hero-content reveal visible', false)
            ->assertSee('Website designed and developed by')
            ->assertSee('https://itqanconsulting.com/', false);
    }
}
