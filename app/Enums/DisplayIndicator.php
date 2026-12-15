<?php

namespace App\Enums;

/** Indeks yang ditampilkan ke pengguna. wfl dan wfh digabung menjadi wflh. */
enum DisplayIndicator: string
{
    case Wfa = 'wfa';
    case Lhfa = 'lhfa';
    case Wflh = 'wflh';

    public function label(): string
    {
        return match ($this) {
            self::Wfa => 'BB/U',
            self::Lhfa => 'PB/U atau TB/U',
            self::Wflh => 'BB/PB atau BB/TB',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Wfa => 'BB/U',
            self::Lhfa => 'PB-TB/U',
            self::Wflh => 'BB/PB-TB',
        };
    }

    public function longLabel(): string
    {
        return match ($this) {
            self::Wfa => 'Berat badan menurut umur',
            self::Lhfa => 'Panjang/tinggi badan menurut umur',
            self::Wflh => 'Berat badan menurut panjang/tinggi badan',
        };
    }

    public function explanation(): string
    {
        return match ($this) {
            self::Wfa => 'Membandingkan berat anak dengan anak lain yang seusia. Berguna untuk melihat apakah berat badan kurang atau berlebih.',
            self::Lhfa => 'Membandingkan panjang atau tinggi anak dengan anak lain yang seusia. Nilai rendah dalam waktu lama menandakan risiko stunting.',
            self::Wflh => 'Membandingkan berat dengan panjang atau tinggi badan anak, tanpa melihat umur. Menunjukkan apakah tubuh anak kurus, normal, atau gemuk.',
        };
    }
}
