<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ArticleSeeder::class);
    }

    public function test_sitemap_is_valid_xml_and_lists_only_published_articles(): void
    {
        Article::where('slug', 'apa-itu-stunting')->update(['status' => 'draft']);

        $response = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $this->assertCount(4 + Article::published()->count(), $xml->url);
        $response->assertSee('/edukasi/asi-eksklusif-6-bulan')->assertDontSee('apa-itu-stunting');
    }

    public function test_robots_points_to_sitemap(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_public_pages_are_indexable_with_canonical_without_query(): void
    {
        foreach (['/', '/cek', '/edukasi', '/tentang', '/edukasi/apa-itu-stunting'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('noindex')
                ->assertSee('<link rel="canonical" href="'.url($path).'">', false);
        }

        $this->get('/edukasi?topik=stunting')->assertSee('<link rel="canonical" href="'.route('articles.index').'">', false);
    }

    public function test_private_pages_are_noindex(): void
    {
        $this->get('/masuk')->assertSee('<meta name="robots" content="noindex">', false);
        $this->actingAs(User::factory()->create())->get('/dasbor')->assertSee('<meta name="robots" content="noindex">', false);
    }

    public function test_structured_data_is_valid_json_and_cannot_break_out_of_script(): void
    {
        $article = Article::firstWhere('slug', 'apa-itu-stunting');
        $article->update(['title' => 'Uji </script><script>alert(1)</script>']);

        $html = $this->get('/edukasi/apa-itu-stunting')->assertOk()->getContent();
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $data = json_decode($m[1], true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('https://schema.org', $data['@context']);
        $this->assertSame($article->title, $data['@graph'][0]['headline']);
    }
}
