<?php

namespace App\Http\Requests;

use App\Enums\ArticleStatus;
use App\Enums\ArticleTopic;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('admin');
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug($this->input('slug') ?: (string) $this->input('title')),
            // Baris sumber yang kosong sama sekali diabaikan.
            'sources' => array_values(array_filter(
                (array) $this->input('sources', []),
                fn ($s) => is_array($s) && array_filter(array_map('trim', array_map('strval', $s))) !== [],
            )),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:160', 'alpha_dash', Rule::unique('articles', 'slug')->ignore($this->route('article'))],
            'topic' => ['required', Rule::enum(ArticleTopic::class)],
            'excerpt' => ['required', 'string', 'max:300'],
            'body' => ['required', 'string', 'max:60000'],
            'status' => ['required', Rule::enum(ArticleStatus::class)],
            'sources' => ['array', 'max:10'],
            'sources.*.title' => ['required', 'string', 'max:200'],
            'sources.*.publisher' => ['required', 'string', 'max:120'],
            'sources.*.url' => ['required', 'url:https', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return ['sources.*.url.url' => 'URL sumber harus diawali https://.'];
    }
}
