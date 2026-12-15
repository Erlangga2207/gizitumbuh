<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CategoryArticle;
use App\Models\User;
use Database\Seeders\ArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_gets_403_on_admin_routes(): void
    {
        $this->seed(ArticleSeeder::class);
        $article = Article::first();
        $this->actingAs(User::factory()->create());

        $this->get('/admin/artikel')->assertForbidden();
        $this->get('/admin/artikel/tambah')->assertForbidden();
        $this->get("/admin/artikel/{$article->id}/ubah")->assertForbidden();
        $this->post('/admin/artikel', [])->assertForbidden();
        $this->delete("/admin/artikel/{$article->id}")->assertForbidden();
        $this->get('/admin/pemetaan')->assertForbidden();
        $this->post('/admin/pemetaan', [])->assertForbidden();
        $this->assertModelExists($article);
    }

    public function test_guest_is_redirected(): void
    {
        $this->get('/admin/artikel')->assertRedirect('/masuk');
    }

    public function test_admin_can_create_article_with_sources(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/artikel', [
                'title' => 'Artikel Uji',
                'topic' => 'stunting',
                'excerpt' => 'Ringkasan.',
                'body' => "## Judul\n\nIsi.",
                'status' => 'published',
                'sources' => [
                    ['title' => 'Sumber A', 'publisher' => 'WHO', 'url' => 'https://www.who.int/'],
                    ['title' => '', 'publisher' => '', 'url' => ''],
                ],
            ])->assertRedirect('/admin/artikel');

        $article = Article::where('slug', 'artikel-uji')->firstOrFail();
        $this->assertTrue($article->isPublished());
        $this->assertSame(1, $article->sources()->count());
        $this->get('/edukasi/artikel-uji')->assertOk()->assertSee('Sumber A');
    }

    public function test_source_url_must_be_https(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/artikel', [
                'title' => 'X', 'topic' => 'stunting', 'excerpt' => 'x', 'body' => 'x', 'status' => 'draft',
                'sources' => [['title' => 'A', 'publisher' => 'B', 'url' => 'http://contoh.test']],
            ])->assertSessionHasErrors('sources.0.url');
    }

    public function test_admin_can_change_mapping(): void
    {
        $this->seed(ArticleSeeder::class);
        $obesityArticle = Article::where('slug', 'kapan-ke-posyandu-dan-puskesmas')->firstOrFail();

        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/pemetaan', ['mappings' => ['stunted' => [$obesityArticle->id, '', ''], 'bukan_kategori' => [$obesityArticle->id]]])
            ->assertRedirect('/admin/pemetaan');

        $this->assertSame([$obesityArticle->id], CategoryArticle::where('category_code', 'stunted')->pluck('article_id')->all());
        $this->assertSame(1, CategoryArticle::count());
    }

    public function test_admin_pages_render(): void
    {
        $this->seed(ArticleSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $this->get('/admin/artikel')->assertOk()->assertSee('Apa itu stunting');
        $this->get('/admin/artikel/tambah')->assertOk();
        $this->get('/admin/artikel/'.Article::first()->id.'/ubah')->assertOk()->assertSee('Sumber rujukan');
        $this->get('/admin/pemetaan')->assertOk()->assertSee('Gizi buruk');
    }
}
