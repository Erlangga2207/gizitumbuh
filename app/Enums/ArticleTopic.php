<?php

namespace App\Enums;

enum ArticleTopic: string
{
    case Stunting = 'stunting';
    case Pengukuran = 'pengukuran';
    case AsiMpasi = 'asi-mpasi';
    case GiziSeimbang = 'gizi-seimbang';
    case BeratBadan = 'berat-badan';
    case LayananKesehatan = 'layanan-kesehatan';

    public function label(): string
    {
        return match ($this) {
            self::Stunting => 'Stunting',
            self::Pengukuran => 'Pengukuran',
            self::AsiMpasi => 'ASI & MPASI',
            self::GiziSeimbang => 'Gizi seimbang',
            self::BeratBadan => 'Berat badan',
            self::LayananKesehatan => 'Layanan kesehatan',
        };
    }
}
