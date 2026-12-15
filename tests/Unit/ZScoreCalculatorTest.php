<?php

namespace Tests\Unit;

use App\Enums\MeasurementPosition;
use App\Services\Anthropometry\AgeCalculator;
use App\Services\Anthropometry\ZScoreCalculator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Kasus uji wajib docs/ZSCORE.md §6 (toleransi 0,01).
 * LMS dibaca langsung dari CSV yang sama dengan seeder, tanpa DB.
 */
class ZScoreCalculatorTest extends TestCase
{
    private static array $csv = [];

    private ZScoreCalculator $calc;

    protected function setUp(): void
    {
        $this->calc = new ZScoreCalculator;
    }

    private static function lms(string $indicator, string $sex, string $measure, float $x): array
    {
        if (self::$csv === []) {
            $handle = fopen(__DIR__.'/../../database/data/who_growth_references.csv', 'r');
            $header = fgetcsv($handle, escape: '');
            while (($row = fgetcsv($handle, escape: '')) !== false) {
                $r = array_combine($header, $row);
                self::$csv["{$r['indicator']}:{$r['sex']}:{$r['measure']}:".number_format((float) $r['x'], 1)] = $r;
            }
            fclose($handle);
        }
        $r = self::$csv["{$indicator}:{$sex}:{$measure}:".number_format($x, 1)];

        return ['x' => (float) $r['x'], 'l' => (float) $r['l'], 'm' => (float) $r['m'], 's' => (float) $r['s']];
    }

    public static function weightCases(): array
    {
        return [
            'T1 BB/U L 18 bln 10,9385 kg' => ['wfa', 'male', 'any', 18, 10.9385, 0.00],
            'T2 BB/U L 18 bln 8,5 kg' => ['wfa', 'male', 'any', 18, 8.5, -2.26],
            'T5 BB/TB P 74 cm 6,5 kg (restricted)' => ['wfh', 'female', 'height', 74.0, 6.5, -3.87],
            'T6 BB/U L 0 bln 5,5 kg (restricted)' => ['wfa', 'male', 'any', 0, 5.5, 3.77],
            'T7 BB/PB L 54 cm 4,2693 kg' => ['wfl', 'male', 'length', 54.0, 4.2693, 0.00],
            'T10 BB/TB P 100 cm 19,5 kg' => ['wfh', 'female', 'height', 100.0, 19.5, 2.60],
        ];
    }

    #[DataProvider('weightCases')]
    public function test_weight_based_cases(string $ind, string $sex, string $measure, float $x, float $weight, float $expected): void
    {
        $lms = self::lms($ind, $sex, $measure, $x);

        $this->assertEqualsWithDelta($expected, $this->calc->weightBased($weight, $lms['l'], $lms['m'], $lms['s']), 0.01);
    }

    public function test_t3_length_for_age_boy_18_months(): void
    {
        $lms = self::lms('lhfa', 'male', 'length', 18);

        $this->assertEqualsWithDelta(-2.32, $this->calc->lengthBased(76.0, $lms['l'], $lms['m'], $lms['s']), 0.01);
    }

    public function test_t4_height_for_age_girl_36_months(): void
    {
        $lms = self::lms('lhfa', 'female', 'height', 36);

        $this->assertEqualsWithDelta(-2.64, $this->calc->lengthBased(85.0, $lms['l'], $lms['m'], $lms['s']), 0.01);
    }

    public function test_t8_interpolates_between_half_centimetre_rows(): void
    {
        $lms = $this->calc->interpolate(self::lms('wfl', 'male', 'length', 54.0), self::lms('wfl', 'male', 'length', 54.5), 54.2);

        $this->assertEqualsWithDelta(-0.07, $this->calc->weightBased(4.3, $lms['l'], $lms['m'], $lms['s']), 0.01);
    }

    public function test_t9_lying_measurement_at_24_months_is_corrected_to_height(): void
    {
        $lh = (new AgeCalculator)->correctedLength(88.5, 24, MeasurementPosition::Lying);
        $lms = self::lms('lhfa', 'male', 'height', 24);

        $this->assertSame(87.8, $lh);
        $this->assertEqualsWithDelta(0.22, $this->calc->lengthBased($lh, $lms['l'], $lms['m'], $lms['s']), 0.01);
    }

    public function test_restricted_zscore_only_applies_beyond_three(): void
    {
        $lms = self::lms('wfa', 'male', 'any', 18);
        $raw = round($this->calc->raw(12.5, $lms['l'], $lms['m'], $lms['s']), 2);

        $this->assertSame($raw, $this->calc->weightBased(12.5, $lms['l'], $lms['m'], $lms['s']));
    }

    public function test_result_is_rounded_to_two_decimals(): void
    {
        $lms = self::lms('wfa', 'male', 'any', 18);
        $z = $this->calc->weightBased(9.123, $lms['l'], $lms['m'], $lms['s']);

        $this->assertSame(round($z, 2), $z);
    }

    public function test_standing_under_two_years_adds_correction(): void
    {
        $this->assertSame(76.7, (new AgeCalculator)->correctedLength(76.0, 18, MeasurementPosition::Standing));
        $this->assertSame(76.0, (new AgeCalculator)->correctedLength(76.0, 18, MeasurementPosition::Lying));
        $this->assertSame(85.0, (new AgeCalculator)->correctedLength(85.0, 36, MeasurementPosition::Standing));
    }
}
