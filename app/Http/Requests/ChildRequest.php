<?php

namespace App\Http\Requests;

use App\Enums\Sex;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Otorisasi kepemilikan dicek di controller lewat ChildPolicy. */
class ChildRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60'],
            'sex' => ['required', Rule::enum(Sex::class)],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama panggilan'];
    }

    public function messages(): array
    {
        return ['birth_date.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.'];
    }
}
