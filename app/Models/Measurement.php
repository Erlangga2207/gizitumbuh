<?php

namespace App\Models;

use App\Enums\DisplayIndicator;
use App\Enums\MeasurementPosition;
use App\Enums\NutritionCategory;
use App\Enums\Severity;
use App\Services\Anthropometry\AgeCalculator;
use App\Services\Anthropometry\AssessmentInput;
use App\Services\Anthropometry\AssessmentResult;
use App\Services\Anthropometry\IndexResult;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Snapshot hasil pengukuran. z-score disimpan saat diukur, tidak dihitung ulang. */
#[Fillable([
    'measured_at', 'age_in_days', 'age_in_months', 'weight_kg', 'length_height_cm', 'measurement_position',
    'zscore_wfa', 'zscore_lhfa', 'zscore_wflh', 'category_wfa', 'category_lhfa', 'category_wflh', 'overall_severity',
])]
class Measurement extends Model
{
    protected function casts(): array
    {
        return [
            'measured_at' => 'immutable_date',
            'weight_kg' => 'float',
            'length_height_cm' => 'float',
            'measurement_position' => MeasurementPosition::class,
            'zscore_wfa' => 'float',
            'zscore_lhfa' => 'float',
            'zscore_wflh' => 'float',
            'category_wfa' => NutritionCategory::class,
            'category_lhfa' => NutritionCategory::class,
            'category_wflh' => NutritionCategory::class,
            'overall_severity' => Severity::class,
        ];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    /** Bangun ulang DTO hasil dari snapshot, supaya tampilan memakai komponen yang sama dengan cek tamu. */
    public function toResult(Child $child): AssessmentResult
    {
        $ages = new AgeCalculator;

        return new AssessmentResult(
            input: new AssessmentInput($child->sex, $child->birth_date, $this->measured_at, $this->weight_kg, $this->length_height_cm, $this->measurement_position, $child->name),
            ageInDays: $this->age_in_days,
            ageInMonths: $this->age_in_months,
            ageLabel: $ages->label($child->birth_date, $this->measured_at),
            correctedLengthCm: $ages->correctedLength($this->length_height_cm, $this->age_in_months, $this->measurement_position),
            wfa: new IndexResult(DisplayIndicator::Wfa, $this->zscore_wfa, $this->category_wfa),
            lhfa: new IndexResult(DisplayIndicator::Lhfa, $this->zscore_lhfa, $this->category_lhfa),
            wflh: new IndexResult(DisplayIndicator::Wflh, $this->zscore_wflh, $this->category_wflh),
            overallSeverity: $this->overall_severity,
        );
    }
}
