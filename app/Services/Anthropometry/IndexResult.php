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

    /** Format Indonesia, misalnya "−2,32" atau "+1,05". */
    public function formattedZ(): ?string
    {
        return $this->z === null ? null : self::format($this->z);
    }

    public static function format(float $z): string
    {
        return ($z > 0 ? '+' : '').str_replace('-', '−', number_format($z, 2, ',', '.'));
    }
}
