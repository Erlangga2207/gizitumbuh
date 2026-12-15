<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ArticleSeeder::class);
    }

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Pantau tumbuh kembang si kecil');
        $this->get('/tentang')->assertOk()->assertSee('Permenkes No. 2 Tahun 2020');
        $this->get('/edukasi')->assertOk()->assertSee('Protein hewani untuk mencegah stunting');
        $this->get('/edukasi?topik=asi-mpasi')->assertOk()->assertSee('ASI eksklusif')->assertDontSee('Protein hewani untuk mencegah stunting');
        $this->get('/edukasi/apa-itu-stunting')->assertOk()->assertSee('Sumber')->assertSee('SSGI');
    }

    public function test_draft_article_is_hidden_from_public_but_visible_to_admin(): void
    {
        Article::where('slug', 'apa-itu-stunting')->update(['status' => 'draft']);

        $this->get('/edukasi/apa-itu-stunting')->assertNotFound();
        $this->get('/edukasi')->assertDontSee('Apa itu stunting');
        $this->actingAs(User::factory()->admin()->create())->get('/edukasi/apa-itu-stunting')->assertOk()->assertSee('Draf');
    }

    public function test_markdown_strips_raw_html_and_unsafe_links(): void
    {
        $article = Article::first();
        $article->update(['body' => 'Halo <script>alert(1)</script> [klik](javascript:alert(1)) <img src=x onerror=alert(1)>']);

        $html = $article->bodyHtml();
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('onerror', $html);
    }

    public function test_unknown_page_shows_indonesian_404(): void
    {
        $this->get('/tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }
}
