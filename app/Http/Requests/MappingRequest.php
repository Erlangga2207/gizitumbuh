<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Format: mappings[kode_kategori] = [article_id, article_id, ...] (urutan = prioritas).
 * Kode kategori divalidasi terhadap enum di controller.
 */
class MappingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('admin');
    }

    protected function prepareForValidation(): void
    {
        $mappings = [];
        foreach ((array) $this->input('mappings', []) as $code => $ids) {
            $mappings[$code] = array_values(array_unique(array_filter((array) $ids)));
        }
        $this->merge(['mappings' => $mappings]);
    }

    public function rules(): array
    {
        return [
            'mappings' => ['array'],
            'mappings.*' => ['array', 'max:5'],
            'mappings.*.*' => ['integer', 'exists:articles,id'],
        ];
    }
}
