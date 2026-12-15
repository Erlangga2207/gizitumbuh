<?php

namespace Tests\Feature;

use App\Enums\MeasurementPosition;
use App\Enums\NutritionCategory;
use App\Enums\Severity;
use App\Enums\Sex;
use App\Services\Anthropometry\AssessmentInput;
use App\Services\Anthropometry\AssessmentService;
use Carbon\CarbonImmutable;
use Database\Seeders\GrowthReferenceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/** Alur lengkap AssessmentService dengan data acuan dari database (docs/ZSCORE.md §6). */
class AssessmentServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(GrowthReferenceSeeder::class);
    }

    private function assess(Sex $sex, int $months, float $weight, float $length, ?MeasurementPosition $position = null)
    {
        $measured = CarbonImmutable::parse('2026-12-15');

        return app(AssessmentService::class)->assess(new AssessmentInput(
            sex: $sex,
            birthDate: $measured->subMonths($months),
            measuredAt: $measured,
            weightKg: $weight,
            lengthHeightCm: $length,
            position: $position ?? ($months < 24 ? MeasurementPosition::Lying : MeasurementPosition::Standing),
        ));
    }

    public function test_demo_scenario_boy_18_months(): void
    {
        $result = $this->assess(Sex::Male, 18, 8.5, 76.0);

        $this->assertSame(18, $result->ageInMonths);
        $this->assertEqualsWithDelta(-2.26, $result->wfa->z, 0.01);
        $this->assertSame(NutritionCategory::Underweight, $result->wfa->category);
        $this->assertEqualsWithDelta(-2.32, $result->lhfa->z, 0.01);
        $this->assertSame(NutritionCategory::Stunted, $result->lhfa->category);
        $this->assertSame(Severity::Attention, $result->overallSeverity);
    }

    public function test_t4_girl_36_months(): void
    {
        $result = $this->assess(Sex::Female, 36, 12.0, 85.0);

        $this->assertEqualsWithDelta(-2.64, $result->lhfa->z, 0.01);
        $this->assertSame(NutritionCategory::Stunted, $result->lhfa->category);
    }

    public function test_t5_restricted_wfh_is_severely_wasted_and_referral(): void
    {
        $result = $this->assess(Sex::Female, 30, 6.5, 74.0);

        $this->assertEqualsWithDelta(-3.87, $result->wflh->z, 0.01);
        $this->assertSame(NutritionCategory::SeverelyWasted, $result->wflh->category);
        $this->assertSame(Severity::Referral, $result->overallSeverity);
    }

    public function test_t8_interpolated_wfl(): void
    {
        $result = $this->assess(Sex::Male, 3, 4.3, 54.2);

        $this->assertEqualsWithDelta(-0.07, $result->wflh->z, 0.01);
        $this->assertSame(NutritionCategory::NormalNutrition, $result->wflh->category);
    }

    public function test_t9_lying_at_24_months_uses_height_table_after_correction(): void
    {
        $result = $this->assess(Sex::Male, 24, 12.0, 88.5, MeasurementPosition::Lying);

        $this->assertSame(87.8, $result->correctedLengthCm);
        $this->assertEqualsWithDelta(0.22, $result->lhfa->z, 0.01);
        $this->assertSame(NutritionCategory::NormalHeight, $result->lhfa->category);
    }

    public function test_t10_girl_wfh_overweight(): void
    {
        $result = $this->assess(Sex::Female, 48, 19.5, 100.0);

        $this->assertEqualsWithDelta(2.60, $result->wflh->z, 0.01);
        $this->assertSame(NutritionCategory::Overweight, $result->wflh->category);
    }

    public function test_length_below_table_range_gives_null_wflh_but_other_indices(): void
    {
        $result = $this->assess(Sex::Male, 0, 2.4, 44.5);

        $this->assertNull($result->wflh->z);
        $this->assertNull($result->wflh->category);
        $this->assertNotNull($result->wfa->z);
        $this->assertNotNull($result->lhfa->z);
    }

    public function test_rejects_age_above_60_months(): void
    {
        $this->expectException(ValidationException::class);
        $this->assess(Sex::Male, 61, 18.0, 110.0);
    }

    public function test_accepts_exactly_60_months(): void
    {
        $this->assertSame(60, $this->assess(Sex::Male, 60, 18.0, 110.0)->ageInMonths);
    }

    public function test_rejects_measured_before_birth(): void
    {
        $this->expectException(ValidationException::class);
        app(AssessmentService::class)->assess(new AssessmentInput(
            Sex::Male, CarbonImmutable::parse('2026-12-10'), CarbonImmutable::parse('2026-12-01'), 3.0, 50.0, MeasurementPosition::Lying,
        ));
    }

    public function test_rejects_implausible_values_outside_who_flags(): void
    {
        try {
            $this->assess(Sex::Male, 2, 40.0, 58.0);
            $this->fail('Seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('assessment', $e->errors());
        }
    }

    public function test_indices_are_ordered_by_severity(): void
    {
        $result = $this->assess(Sex::Male, 18, 8.5, 76.0);

        $this->assertSame(Severity::Normal, $result->indicesBySeverity()[2]->severity());
    }
}
