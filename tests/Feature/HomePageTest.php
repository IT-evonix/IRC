<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_home_page_uses_header_and_footer_components(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('site-header')
            ->assertSee('site-footer')
            ->assertSee('All rights reserved');
    }

    public function test_home_page_references_assets_through_laravel_paths(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('css/style.css')
            ->assertSee('js/script.js')
            ->assertSee('vendor/gsap.min.js')
            ->assertSee('favicon.ico')
            ->assertSee('assets/logo-header.png')
            ->assertSee('assets/hero-banner.png')
            ->assertSee('assets/pdf/IRC-2027-Brochure.pdf');
    }

    public function test_home_page_keeps_manual_content_changes(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('forms.gle/vkzHRY5cqhwUzh8m9')
            ->assertSee('Session VII')
            ->assertSee('Ishanya Campus');
    }
}
