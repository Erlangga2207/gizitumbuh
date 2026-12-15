<?php

namespace Tests\Unit;

use App\Enums\DisplayIndicator;
use App\Enums\NutritionCategory as C;
use App\Enums\Severity;
use App\Services\Anthropometry\NutritionClassifier;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** Setiap batas kategori Permenkes 2/2020, termasuk nilai tepat −3, −2, +1, +2, +3. */
class NutritionClassifierTest extends TestCase
{
    private NutritionClassifier $classifier;

    protected function setUp(): void
    {
        $this->classifier = new NutritionClassifier((require __DIR__.'/../../config/anthropometry.php')['categories']);
    }

    public static function cases(): array
    {
        return [
            // BB/U
            ['wfa', -3.01, C::SeverelyUnderweight],
            ['wfa', -3.00, C::Underweight],
            ['wfa', -2.01, C::Underweight],
            ['wfa', -2.00, C::NormalWeight],
            ['wfa', 1.00, C::NormalWeight],
            ['wfa', 1.01, C::RiskOverweight],
            ['wfa', 3.77, C::RiskOverweight],
            // PB/U atau TB/U
            ['lhfa', -3.01, C::SeverelyStunted],
            ['lhfa', -3.00, C::Stunted],
            ['lhfa', -2.01, C::Stunted],
            ['lhfa', -2.00, C::NormalHeight],
            ['lhfa', 3.00, C::NormalHeight],
            ['lhfa', 3.01, C::Tall],
            // BB/PB atau BB/TB
            ['wflh', -3.01, C::SeverelyWasted],
            ['wflh', -3.00, C::Wasted],
            ['wflh', -2.01, C::Wasted],
            ['wflh', -2.00, C::NormalNutrition],
            ['wflh', 1.00, C::NormalNutrition],
            ['wflh', 1.01, C::PossibleRiskOverweight],
            ['wflh', 2.00, C::PossibleRiskOverweight],
            ['wflh', 2.01, C::Overweight],
            ['wflh', 3.00, C::Overweight],
            ['wflh', 3.01, C::Obese],
        ];
    }

    #[DataProvider('cases')]
    public function test_boundaries(string $indicator, float $z, C $expected): void
    {
        $this->assertSame($expected, $this->classifier->classify(DisplayIndicator::from($indicator), $z));
    }

    public function test_severities_follow_permenkes_table(): void
    {
        $this->assertSame(Severity::Referral, C::SeverelyWasted->severity());
        $this->assertSame(Severity::Referral, C::Obese->severity());
        $this->assertSame(Severity::Attention, C::Tall->severity());
        $this->assertSame(Severity::Attention, C::Overweight->severity());
        $this->assertSame(Severity::Normal, C::NormalHeight->severity());
    }

    public function test_overall_severity_is_the_worst(): void
    {
        $this->assertSame(Severity::Referral, Severity::worst(Severity::Normal, Severity::Referral, Severity::Attention));
        $this->assertSame(Severity::Attention, Severity::worst(Severity::Normal, Severity::Attention));
        $this->assertSame(Severity::Normal, Severity::worst(Severity::Normal));
    }

    public function test_every_category_belongs_to_exactly_one_index(): void
    {
        $total = 0;
        foreach (DisplayIndicator::cases() as $indicator) {
            $total += count(C::forIndicator($indicator));
        }
        $this->assertSame(count(C::cases()), $total);
    }

    public function test_segments_cover_scale_without_gaps(): void
    {
        $segments = $this->classifier->segments(DisplayIndicator::Wflh);

        $this->assertSame(-4.0, $segments[0]['from']);
        $this->assertSame(4.0, end($segments)['to']);
        $this->assertCount(6, $segments);
        $this->assertSame(Severity::Referral, $segments[0]['severity']);
    }
}
