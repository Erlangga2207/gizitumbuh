<?php

namespace App\Enums;

enum Severity: string
{
    case Normal = 'normal';
    case Attention = 'attention';
    case Referral = 'referral';

    public function label(): string
    {
        return match ($this) {
            self::Normal => 'Sesuai standar',
            self::Attention => 'Perlu perhatian',
            self::Referral => 'Perlu dirujuk',
        };
    }

    public function message(): string
    {
        return match ($this) {
            self::Normal => 'Pertahankan pola makan dan timbang rutin setiap bulan.',
            self::Attention => 'Konsultasikan dengan kader posyandu atau bidan pada penimbangan berikutnya.',
            self::Referral => 'Segera bawa anak ke puskesmas atau tenaga kesehatan.',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Normal => 'circle-check',
            self::Attention => 'triangle-alert',
            self::Referral => 'octagon-alert',
        };
    }

    /** Semakin besar semakin berat. */
    public function rank(): int
    {
        return match ($this) {
            self::Normal => 0,
            self::Attention => 1,
            self::Referral => 2,
        };
    }

    public static function worst(self ...$severities): self
    {
        return array_reduce($severities, fn (self $carry, self $s) => $s->rank() > $carry->rank() ? $s : $carry, self::Normal);
    }
}
