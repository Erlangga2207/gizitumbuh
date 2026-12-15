<?php

declare(strict_types=1);

namespace App\Services\Anthropometry;

use App\Enums\Indicator;
use App\Enums\Sex;
use App\Models\GrowthReference;
use Illuminate\Support\Facades\Cache;

/**
 * Satu-satunya kelas yang membaca tabel growth_references.
 * Semua baris per indikator + jenis kelamin dimuat sekali lalu di-cache selamanya.
 */
class GrowthReferenceRepository
{
    /** @var array<string, array> cache dalam satu request */
    private array $memo = [];

    public function __construct(private readonly ZScoreCalculator $calculator) {}

    /** @return array{l: float, m: float, s: float}|null */
    public function lmsForAge(Indicator $indicator, Sex $sex, string $measure, int $ageInMonths): ?array
    {
        $row = $this->rows($indicator, $sex)[$measure.':'.number_format($ageInMonths, 1, '.', '')] ?? null;

        return $row ? ['l' => $row['l'], 'm' => $row['m'], 's' => $row['s']] : null;
    }

    /**
     * LMS untuk panjang/tinggi tertentu (wfl/wfh), dengan interpolasi linear antar-baris 0,5 cm.
     * Mengembalikan null jika di luar rentang tabel.
     *
     * @return array{l: float, m: float, s: float}|null
     */
    public function lmsForLength(Indicator $indicator, Sex $sex, string $measure, float $lengthCm): ?array
    {
        $rows = $this->rows($indicator, $sex);
        $lowerX = floor($lengthCm * 2) / 2;
        $lower = $rows[$measure.':'.number_format($lowerX, 1, '.', '')] ?? null;
        $upper = $lowerX == $lengthCm ? $lower : ($rows[$measure.':'.number_format($lowerX + 0.5, 1, '.', '')] ?? null);

        if ($lower === null || $upper === null) {
            return null;
        }

        return $this->calculator->interpolate($lower, $upper, $lengthCm);
    }

    /**
     * Garis SD untuk grafik.
     *
     * @return list<array{x: float, sd3neg: float, sd2neg: float, sd0: float, sd2: float, sd3: float}>
     */
    public function chartLines(Indicator $indicator, Sex $sex, array $measures): array
    {
        $lines = array_filter($this->rows($indicator, $sex), fn (array $row) => in_array($row['measure'], $measures, true));
        $byX = [];
        foreach ($lines as $row) {
            // Bulan ke-24 lhfa punya baris length dan height; grafik memakai height (umur >= 24).
            if (isset($byX[(string) $row['x']]) && $row['measure'] !== 'height') {
                continue;
            }
            $byX[(string) $row['x']] = [
                'x' => $row['x'],
                'sd3neg' => $row['sd3neg'],
                'sd2neg' => $row['sd2neg'],
                'sd0' => $row['sd0'],
                'sd2' => $row['sd2'],
                'sd3' => $row['sd3'],
            ];
        }
        usort($byX, fn ($a, $b) => $a['x'] <=> $b['x']);

        return $byX;
    }

    /** @return array<string, array<string, mixed>> kunci "measure:x" */
    private function rows(Indicator $indicator, Sex $sex): array
    {
        return $this->memo[self::cacheKey($indicator, $sex)] ??= Cache::rememberForever(self::cacheKey($indicator, $sex), function () use ($indicator, $sex) {
            $rows = [];
            GrowthReference::query()
                ->where('indicator', $indicator)
                ->where('sex', $sex)
                ->orderBy('x')
                ->get()
                ->each(function (GrowthReference $ref) use (&$rows) {
                    $row = ['measure' => $ref->measure];
                    foreach (['x', 'l', 'm', 's', 'sd3neg', 'sd2neg', 'sd1neg', 'sd0', 'sd1', 'sd2', 'sd3'] as $col) {
                        $row[$col] = (float) $ref->{$col};
                    }
                    $rows[$ref->measure.':'.number_format($row['x'], 1, '.', '')] = $row;
                });

            return $rows;
        });
    }

    public static function flushCache(): void
    {
        foreach (Indicator::cases() as $indicator) {
            foreach (Sex::cases() as $sex) {
                Cache::forget(self::cacheKey($indicator, $sex));
            }
        }
    }

    private static function cacheKey(Indicator $indicator, Sex $sex): string
    {
        return "growth_references:{$indicator->value}:{$sex->value}";
    }
}
