<?php

namespace App\Http\Requests;

use App\Enums\MeasurementPosition;
use App\Models\Child;
use App\Services\Anthropometry\AssessmentInput;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMeasurementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('child'));
    }

    /** Terima koma maupun titik sebagai pemisah desimal. */
    protected function prepareForValidation(): void
    {
        foreach (['weight_kg', 'length_height_cm'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => str_replace(',', '.', trim($this->input($field)))]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'measured_at' => ['required', 'date', 'before_or_equal:today'],
            'weight_kg' => ['required', 'numeric', 'between:0.5,40', 'decimal:0,2'],
            'length_height_cm' => ['required', 'numeric', 'between:40,130', 'decimal:0,1'],
            'measurement_position' => ['required', Rule::enum(MeasurementPosition::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'measured_at.before_or_equal' => 'Tanggal ukur tidak boleh di masa depan.',
            'weight_kg.between' => 'Berat badan harus di antara 0,5 dan 40 kg.',
            'length_height_cm.between' => 'Panjang/tinggi badan harus di antara 40 dan 130 cm.',
        ];
    }

    public function toAssessmentInput(): AssessmentInput
    {
        /** @var Child $child */
        $child = $this->route('child');

        return new AssessmentInput(
            sex: $child->sex,
            birthDate: CarbonImmutable::parse($child->birth_date),
            measuredAt: CarbonImmutable::parse($this->validated('measured_at')),
            weightKg: (float) $this->validated('weight_kg'),
            lengthHeightCm: (float) $this->validated('length_height_cm'),
            position: MeasurementPosition::from($this->validated('measurement_position')),
            childName: $child->name,
        );
    }
}
