<?php

namespace App\Enums;

enum MeasurementPosition: string
{
    case Lying = 'lying';
    case Standing = 'standing';

    public function label(): string
    {
        return match ($this) {
            self::Lying => 'Berbaring',
            self::Standing => 'Berdiri',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return [self::Lying->value => self::Lying->label(), self::Standing->value => self::Standing->label()];
    }
}
