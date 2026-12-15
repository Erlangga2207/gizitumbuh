<?php

declare(strict_types=1);

namespace App\Services\Anthropometry;

use App\Enums\DisplayIndicator;
use App\Enums\NutritionCategory;
use App\Enums\Severity;

/** Hasil assessment lengkap (DTO readonly), dipakai cek tamu dan simpan pengukuran. */
final readonly class AssessmentResult
{
    public function __construct(
        public AssessmentInput $input,
        public int $ageInDays,
        public int $ageInMonths,
        public string $ageLabel,
        public float $correctedLengthCm,
        public IndexResult $wfa,
        public IndexResult $lhfa,
        public IndexResult $wflh,
        public Severity $overallSeverity,
    ) {}

    /**
     * Indeks diurutkan dari tingkat terberat. Jika tingkatnya sama, urutannya PB/U, BB/PB, lalu BB/U
     * (docs/CONTENT.md). Indeks yang tidak bisa dihitung ditaruh terakhir.
     */
    public function indicesBySeverity(): array
    {
        $indices = [$this->lhfa, $this->wflh, $this->wfa];
        usort($indices, fn (IndexResult $a, IndexResult $b) => ($b->severity()?->rank() ?? -1) <=> ($a->severity()?->rank() ?? -1));

        return $indices;
    }

    public function index(DisplayIndicator $indicator): IndexResult
    {
        return match ($indicator) {
            DisplayIndicator::Wfa => $this->wfa,
            DisplayIndicator::Lhfa => $this->lhfa,
            DisplayIndicator::Wflh => $this->wflh,
        };
    }

    /** @return list<NutritionCategory> */
    public function categories(): array
    {
        return array_values(array_filter(array_map(fn (IndexResult $i) => $i->category, $this->indicesBySeverity())));
    }

    /** Kolom untuk tabel measurements. */
    public function toMeasurementAttributes(): array
    {
        return [
            'measured_at' => $this->input->measuredAt->toDateString(),
            'age_in_days' => $this->ageInDays,
            'age_in_months' => $this->ageInMonths,
            'weight_kg' => $this->input->weightKg,
            'length_height_cm' => $this->input->lengthHeightCm,
            'measurement_position' => $this->input->position,
            'zscore_wfa' => $this->wfa->z,
            'zscore_lhfa' => $this->lhfa->z,
            'zscore_wflh' => $this->wflh->z,
            'category_wfa' => $this->wfa->category,
            'category_lhfa' => $this->lhfa->category,
            'category_wflh' => $this->wflh->category,
            'overall_severity' => $this->overallSeverity,
        ];
    }
}
