<?php

declare(strict_types=1);

namespace App\Services\Anthropometry;

use App\Enums\MeasurementPosition;
use App\Enums\Sex;
use Carbon\CarbonImmutable;

final readonly class AssessmentInput
{
    public function __construct(
        public Sex $sex,
        public CarbonImmutable $birthDate,
        public CarbonImmutable $measuredAt,
        public float $weightKg,
        public float $lengthHeightCm,
        public MeasurementPosition $position,
        public ?string $childName = null,
    ) {}
}
