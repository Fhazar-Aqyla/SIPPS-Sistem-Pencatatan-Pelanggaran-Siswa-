<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_renders_figma_sections_accurately(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SISTEM');
        $response->assertSee('PENCATATAN');
        $response->assertSee('THE NEXT GENERATION OF STUDENT GUIDANCE');
        $response->assertSee('Pencatatan Terstruktur,');
        $response->assertSee('Coaching Lebih Terarah.');
        $response->assertSee('Mulai Sekarang');
        $response->assertSee('Jasa Digital Nirwana');
        $response->assertSee('// TENTANG KAMI');
        $response->assertSee('1. Terstruktur');
        $response->assertSee('2. Keputusan');
        $response->assertSee('3. Coaching');
        $response->assertSee('// FITUR KAMI');
        $response->assertSee('Semua Kebutuhan BK dalam');
        $response->assertSee('Pencatatan Pelanggaran');
        $response->assertSee('Statistik');
        $response->assertSee('// PERTANYAAN');
        $response->assertSee('Temukan Jawaban yang Anda Butuhkan.');
        $response->assertSee('2026 SIPP Alright Reserved');
    }

    public function test_login_route_is_accessible(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }
}
