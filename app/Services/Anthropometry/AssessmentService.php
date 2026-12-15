<?php

declare(strict_types=1);

namespace App\Services\Anthropometry;

use App\Enums\DisplayIndicator;
use App\Enums\Indicator;
use App\Enums\Severity;
use Illuminate\Validation\ValidationException;

/**
 * Orkestrasi: input -> umur -> koreksi panjang -> LMS -> z-score -> kategori -> tingkat keseluruhan.
 * Dipakai cek tamu dan simpan pengukuran, supaya logikanya hanya ada di satu tempat.
 */
class AssessmentService
{
    public function __construct(
        private readonly AgeCalculator $ages,
        private readonly ZScoreCalculator $calculator,
        private readonly NutritionClassifier $classifier,
        private readonly GrowthReferenceRepository $references,
        private readonly array $flags,
        private readonly int $maxAgeMonths = 60,
    ) {}

    /** @throws ValidationException jika umur di luar 0–60 bulan atau hasil di luar flag WHO */
    public function assess(AssessmentInput $input): AssessmentResult
    {
        if ($input->measuredAt->lt($input->birthDate)) {
            throw ValidationException::withMessages(['measured_at' => 'Tanggal ukur tidak boleh sebelum tanggal lahir.']);
        }

        $ageInDays = $this->ages->inDays($input->birthDate, $input->measuredAt);
        $ageInMonths = $this->ages->inMonths($input->birthDate, $input->measuredAt);

        if ($ageInMonths > $this->maxAgeMonths) {
            throw ValidationException::withMessages(['birth_date' => 'Kalkulator ini hanya untuk anak usia 0–60 bulan.']);
        }

        $lh = $this->ages->correctedLength($input->lengthHeightCm, $ageInMonths, $input->position);
        $isUnderTwo = $ageInMonths < 24;

        $wfaLms = $this->references->lmsForAge(Indicator::Wfa, $input->sex, 'any', $ageInMonths);
        $lhfaLms = $this->references->lmsForAge(Indicator::Lhfa, $input->sex, $isUnderTwo ? 'length' : 'height', $ageInMonths);
        $wflhLms = $isUnderTwo
            ? $this->references->lmsForLength(Indicator::Wfl, $input->sex, 'length', $lh)
            : $this->references->lmsForLength(Indicator::Wfh, $input->sex, 'height', $lh);

        $zWfa = $wfaLms ? $this->calculator->weightBased($input->weightKg, ...$wfaLms) : null;
        $zLhfa = $lhfaLms ? $this->calculator->lengthBased($lh, ...$lhfaLms) : null;
        $zWflh = $wflhLms ? $this->calculator->weightBased($input->weightKg, ...$wflhLms) : null;

        $this->guardFlags(['wfa' => $zWfa, 'lhfa' => $zLhfa, 'wflh' => $zWflh]);

        $wfa = $this->index(DisplayIndicator::Wfa, $zWfa);
        $lhfa = $this->index(DisplayIndicator::Lhfa, $zLhfa);
        $wflh = $this->index(DisplayIndicator::Wflh, $zWflh);

        return new AssessmentResult(
            input: $input,
            ageInDays: $ageInDays,
            ageInMonths: $ageInMonths,
            ageLabel: $this->ages->label($input->birthDate, $input->measuredAt),
            correctedLengthCm: $lh,
            wfa: $wfa,
            lhfa: $lhfa,
            wflh: $wflh,
            overallSeverity: Severity::worst(...array_filter([$wfa->severity(), $lhfa->severity(), $wflh->severity()])),
        );
    }

    private function index(DisplayIndicator $indicator, ?float $z): IndexResult
    {
        return new IndexResult($indicator, $z, $z === null ? null : $this->classifier->classify($indicator, $z));
    }

    /** @param  array<string, float|null>  $scores */
    private function guardFlags(array $scores): void
    {
        foreach ($scores as $key => $z) {
            if ($z !== null && ($z < $this->flags[$key]['min'] || $z > $this->flags[$key]['max'])) {
                throw ValidationException::withMessages([
                    'assessment' => 'Nilai tampak tidak wajar, periksa kembali berat/panjang badan dan tanggal lahir.',
                ]);
            }
        }
    }
}
