<?php

namespace Tests\Feature;

use App\Enums\MeasurementPosition;
use App\Enums\Sex;
use App\Services\Anthropometry\AssessmentInput;
use App\Services\Anthropometry\AssessmentService;
use App\Services\ArticleRecommender;
use Carbon\CarbonImmutable;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\GrowthReferenceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Aturan pemilihan artikel docs/CONTENT.md. */
class ArticleRecommenderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([GrowthReferenceSeeder::class, ArticleSeeder::class]);
    }

    private function slugs(Sex $sex, int $months, float $weight, float $length): array
    {
        $today = CarbonImmutable::today();
        $result = app(AssessmentService::class)->assess(new AssessmentInput(
            $sex, $today->subMonths($months), $today, $weight, $length,
            $months < 24 ? MeasurementPosition::Lying : MeasurementPosition::Standing,
        ));

        return app(ArticleRecommender::class)->forResult($result)->pluck('slug')->all();
    }

    public function test_demo_scenario_18_months_stunted_and_underweight(): void
    {
        // lhfa stunted & wfa underweight (attention) -> A1, A6, A5 ... dibatasi 3, A5 sudah ada.
        $slugs = $this->slugs(Sex::Male, 18, 8.5, 76.0);

        $this->assertCount(3, $slugs);
        $this->assertSame('apa-itu-stunting', $slugs[0]);
        $this->assertContains('protein-hewani-cegah-stunting', $slugs);
        $this->assertContains('mpasi-mulai-6-bulan', $slugs);
    }

    public function test_under_six_months_inserts_breastfeeding_first(): void
    {
        $slugs = $this->slugs(Sex::Male, 3, 6.4, 61.4);

        $this->assertSame('asi-eksklusif-6-bulan', $slugs[0]);
        $this->assertLessThanOrEqual(3, count($slugs));
    }

    public function test_normal_child_over_two_gets_maintenance_articles_without_duplicates(): void
    {
        $slugs = $this->slugs(Sex::Female, 36, 13.9, 96.1);

        $this->assertSame(array_unique($slugs), $slugs);
        $this->assertContains('protein-hewani-cegah-stunting', $slugs);
        $this->assertNotContains('asi-eksklusif-6-bulan', $slugs);
    }

    public function test_six_to_23_months_always_includes_mpasi(): void
    {
        $slugs = $this->slugs(Sex::Female, 12, 8.9, 74.0);

        $this->assertContains('mpasi-mulai-6-bulan', $slugs);
    }
}
