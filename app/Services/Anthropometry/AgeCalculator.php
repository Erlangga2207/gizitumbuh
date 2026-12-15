<?php

declare(strict_types=1);

namespace App\Services\Anthropometry;

use App\Enums\MeasurementPosition;
use Carbon\CarbonInterface;

/** Umur anak dan koreksi panjang/tinggi 0,7 cm (docs/ZSCORE.md 4.1–4.2). */
final class AgeCalculator
{
    public const CORRECTION_CM = 0.7;

    public function inDays(CarbonInterface $birthDate, CarbonInterface $measuredAt): int
    {
        return (int) $birthDate->copy()->startOfDay()->diffInDays($measuredAt->copy()->startOfDay(), false);
    }

    /** Bulan penuh kalender, dibulatkan ke bawah. Carbon 3 mengembalikan float, jadi wajib floor. */
    public function inMonths(CarbonInterface $birthDate, CarbonInterface $measuredAt): int
    {
        return (int) floor($birthDate->copy()->startOfDay()->diffInMonths($measuredAt->copy()->startOfDay(), false));
    }

    /** Teks umur ramah awam, misalnya "1 tahun 6 bulan 3 hari". */
    public function label(CarbonInterface $birthDate, CarbonInterface $measuredAt): string
    {
        $diff = $birthDate->copy()->startOfDay()->diff($measuredAt->copy()->startOfDay());
        $parts = array_filter([
            $diff->y ? $diff->y.' tahun' : null,
            $diff->m ? $diff->m.' bulan' : null,
            $diff->d ? $diff->d.' hari' : null,
        ]);

        return $parts === [] ? '0 hari' : implode(' ', $parts);
    }

    public function defaultPosition(int $ageInMonths): MeasurementPosition
    {
        return $ageInMonths < 24 ? MeasurementPosition::Lying : MeasurementPosition::Standing;
    }

    /** Ubah ke panjang badan (< 24 bln) atau tinggi badan (>= 24 bln) sesuai aturan WHO. */
    public function correctedLength(float $lengthHeightCm, int $ageInMonths, MeasurementPosition $position): float
    {
        $corrected = match (true) {
            $ageInMonths < 24 && $position === MeasurementPosition::Standing => $lengthHeightCm + self::CORRECTION_CM,
            $ageInMonths >= 24 && $position === MeasurementPosition::Lying => $lengthHeightCm - self::CORRECTION_CM,
            default => $lengthHeightCm,
        };

        return round($corrected, 1);
    }
}
