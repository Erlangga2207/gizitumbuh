<?php

declare(strict_types=1);

namespace App\Services\Anthropometry;

/**
 * Rumus z-score metode LMS WHO. Kode murni tanpa DB/facade (docs/ZSCORE.md 4.3–4.4).
 */
final class ZScoreCalculator
{
    /** z = ((y / M)^L - 1) / (L * S) */
    public function raw(float $y, float $l, float $m, float $s): float
    {
        return ((($y / $m) ** $l) - 1) / ($l * $s);
    }

    /** Nilai ukuran pada SD ke-k: M * (1 + L*S*k)^(1/L) */
    public function sd(float $l, float $m, float $s, float $k): float
    {
        return $m * ((1 + $l * $s * $k) ** (1 / $l));
    }

    /** Untuk lhfa (L = 1, sebaran normal): tanpa koreksi, dibulatkan 2 desimal. */
    public function lengthBased(float $y, float $l, float $m, float $s): float
    {
        return round($this->raw($y, $l, $m, $s), 2);
    }

    /** Untuk wfa, wfl, wfh: restricted z-score WHO jika |z| > 3, dibulatkan 2 desimal. */
    public function weightBased(float $y, float $l, float $m, float $s): float
    {
        $z = $this->raw($y, $l, $m, $s);

        if ($z > 3) {
            $sd3 = $this->sd($l, $m, $s, 3);
            $z = 3 + ($y - $sd3) / ($sd3 - $this->sd($l, $m, $s, 2));
        } elseif ($z < -3) {
            $sd3neg = $this->sd($l, $m, $s, -3);
            $z = -3 + ($y - $sd3neg) / ($this->sd($l, $m, $s, -2) - $sd3neg);
        }

        return round($z, 2);
    }

    /**
     * Interpolasi linear L, M, S di antara dua baris tabel (wfl/wfh berjarak 0,5 cm).
     *
     * @param  array{x: float, l: float, m: float, s: float}  $lower
     * @param  array{x: float, l: float, m: float, s: float}  $upper
     * @return array{l: float, m: float, s: float}
     */
    public function interpolate(array $lower, array $upper, float $x): array
    {
        if ($upper['x'] == $lower['x']) {
            return ['l' => $lower['l'], 'm' => $lower['m'], 's' => $lower['s']];
        }

        $t = ($x - $lower['x']) / ($upper['x'] - $lower['x']);

        return [
            'l' => $lower['l'] + ($upper['l'] - $lower['l']) * $t,
            'm' => $lower['m'] + ($upper['m'] - $lower['m']) * $t,
            's' => $lower['s'] + ($upper['s'] - $lower['s']) * $t,
        ];
    }
}
