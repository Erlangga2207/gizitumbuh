<?php

declare(strict_types=1);

namespace App\Services\Anthropometry;

use App\Enums\DisplayIndicator;
use App\Enums\NutritionCategory;

/**
 * z-score -> kategori Permenkes 2/2020. Ambang diterima dari config/anthropometry.php
 * lewat konstruktor, supaya kelas ini tetap murni dan mudah di-unit-test.
 */
final class NutritionClassifier
{
    /** @param  array<string, list<array{category: string, max: int|float|null, inclusive?: bool}>>  $bands */
    public function __construct(private readonly array $bands) {}

    public function classify(DisplayIndicator $indicator, float $z): NutritionCategory
    {
        foreach ($this->bands[$indicator->value] as $band) {
            $max = $band['max'];
            if ($max === null || ($band['inclusive'] ? $z <= $max : $z < $max)) {
                return NutritionCategory::from($band['category']);
            }
        }

        throw new \LogicException("Konfigurasi kategori {$indicator->value} tidak lengkap.");
    }
}
