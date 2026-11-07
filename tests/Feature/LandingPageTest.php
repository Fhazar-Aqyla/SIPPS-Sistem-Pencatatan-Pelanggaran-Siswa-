<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    /**
     * Test that the landing page renders successfully with proper branding,
     * navigation, hero, pillars, features, FAQ, and footer.
     */
    public function test_landing_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SIPPS');
        $response->assertSee('SMK PGRI Telagasari');
        $response->assertSee('Pencatatan Terstruktur');
        $response->assertSee('Masuk ke Dashboard');
        $response->assertSee('Pilar 01');
        $response->assertSee('Keputusan Berbasis Data');
        $response->assertSee('Fitur Unggulan');
        $response->assertSee('Alur Sistem');
        $response->assertSee('Frequently Asked Questions');
        $response->assertSee('Tim Nirwana');
    }

    /**
     * Test that the placeholder login route is accessible.
     */
    public function test_login_route_is_accessible(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Login Guru BK');
    }
}
