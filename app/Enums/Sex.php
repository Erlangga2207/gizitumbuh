<?php

namespace App\Enums;

enum Sex: string
{
    case Male = 'male';
    case Female = 'female';

    public function label(): string
    {
        return match ($this) {
            self::Male => 'Laki-laki',
            self::Female => 'Perempuan',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return [self::Male->value => self::Male->label(), self::Female->value => self::Female->label()];
    }
}
