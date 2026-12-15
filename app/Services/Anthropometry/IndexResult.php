<?php

declare(strict_types=1);

namespace App\Services\Anthropometry;

use App\Enums\DisplayIndicator;
use App\Enums\NutritionCategory;
use App\Enums\Severity;

/** Hasil satu indeks. z dan kategori null jika di luar rentang tabel. */
final readonly class IndexResult
{
    public function __construct(
        public DisplayIndicator $indicator,
        public ?float $z,
        public ?NutritionCategory $category,
    ) {}

    public function severity(): ?Severity
    {
        return $this->category?->severity();
    }
}
