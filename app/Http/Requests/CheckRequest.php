<?php

namespace App\Http\Requests;

use App\Enums\MeasurementPosition;
use App\Enums\Sex;
use App\Services\Anthropometry\AssessmentInput;
use Carbon\CarbonImmutable;
use Illuminate\Validation\Rule;

/** Cek status gizi tamu: sama dengan pengukuran, ditambah data anak. */
class CheckRequest extends StoreMeasurementRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sex' => ['required', Rule::enum(Sex::class)],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            ...parent::rules(),
            'measured_at' => ['required', 'date', 'after_or_equal:birth_date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            ...parent::messages(),
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
            'measured_at.after_or_equal' => 'Tanggal ukur tidak boleh sebelum tanggal lahir.',
        ];
    }

    public function toAssessmentInput(): AssessmentInput
    {
        return new AssessmentInput(
            sex: Sex::from($this->validated('sex')),
            birthDate: CarbonImmutable::parse($this->validated('birth_date')),
            measuredAt: CarbonImmutable::parse($this->validated('measured_at')),
            weightKg: (float) $this->validated('weight_kg'),
            lengthHeightCm: (float) $this->validated('length_height_cm'),
            position: MeasurementPosition::from($this->validated('measurement_position')),
        );
    }
}
