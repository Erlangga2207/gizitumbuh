<?php

declare(strict_types=1);

namespace App\Services\Anthropometry;

use App\Enums\Indicator;
use App\Models\Child;
use App\Models\Measurement;
use Illuminate\Support\Collection;

/** Menyiapkan data grafik pertumbuhan (garis SD + titik anak) untuk Chart.js. */
class GrowthChartBuilder
{
    public function __construct(
        private readonly GrowthReferenceRepository $references,
        private readonly AgeCalculator $ages,
    ) {}

    /** @param  Collection<int, Measurement>  $measurements */
    public function build(Child $child, Collection $measurements): array
    {
        $sorted = $measurements->sortBy('measured_at')->values();
        $months = $sorted->map(fn (Measurement $m) => round($m->age_in_days / 30.4375, 1));
        $from = max(0, (int) floor(($months->min() ?? 0) - 6));
        $to = min(60, (int) ceil(($months->max() ?? 12) + 6));
        $inWindow = fn (array $line) => $line['x'] >= $from && $line['x'] <= $to;

        $lh = fn (Measurement $m) => $this->ages->correctedLength($m->length_height_cm, $m->age_in_months, $m->measurement_position);

        // BB/PB atau BB/TB memakai tabel sesuai kelompok umur pengukuran terakhir.
        $isUnderTwo = ($sorted->last()?->age_in_months ?? $child->ageInMonths()) < 24;
        $wflhPoints = $sorted->filter(fn (Measurement $m) => ($m->age_in_months < 24) === $isUnderTwo)->values();
        $lengths = $wflhPoints->map($lh);
        $lFrom = ($lengths->min() ?? 50) - 8;
        $lTo = ($lengths->max() ?? 80) + 8;

        return [
            'wfa' => [
                'xLabel' => 'Umur (bulan)',
                'yLabel' => 'Berat (kg)',
                'lines' => array_values(array_filter($this->references->chartLines(Indicator::Wfa, $child->sex, ['any']), $inWindow)),
                'points' => $sorted->map(fn (Measurement $m, $i) => ['x' => $months[$i], 'y' => $m->weight_kg, 'z' => $m->zscore_wfa])->all(),
            ],
            'lhfa' => [
                'xLabel' => 'Umur (bulan)',
                'yLabel' => 'Panjang/tinggi (cm)',
                'lines' => array_values(array_filter($this->references->chartLines(Indicator::Lhfa, $child->sex, ['length', 'height']), $inWindow)),
                'points' => $sorted->map(fn (Measurement $m, $i) => ['x' => $months[$i], 'y' => $lh($m), 'z' => $m->zscore_lhfa])->all(),
            ],
            'wflh' => [
                'xLabel' => $isUnderTwo ? 'Panjang badan (cm)' : 'Tinggi badan (cm)',
                'yLabel' => 'Berat (kg)',
                'lines' => array_values(array_filter(
                    $isUnderTwo
                        ? $this->references->chartLines(Indicator::Wfl, $child->sex, ['length'])
                        : $this->references->chartLines(Indicator::Wfh, $child->sex, ['height']),
                    fn (array $line) => $line['x'] >= $lFrom && $line['x'] <= $lTo,
                )),
                'points' => $wflhPoints->map(fn (Measurement $m) => ['x' => $lh($m), 'y' => $m->weight_kg, 'z' => $m->zscore_wflh])->all(),
            ],
        ];
    }
}
