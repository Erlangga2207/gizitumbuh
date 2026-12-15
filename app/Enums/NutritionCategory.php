<?php

namespace App\Enums;

/** Kategori status gizi Permenkes No. 2 Tahun 2020. Lihat docs/ZSCORE.md bagian 5. */
enum NutritionCategory: string
{
    // BB/U
    case SeverelyUnderweight = 'severely_underweight';
    case Underweight = 'underweight';
    case NormalWeight = 'normal_weight';
    case RiskOverweight = 'risk_overweight';
    // PB/U atau TB/U
    case SeverelyStunted = 'severely_stunted';
    case Stunted = 'stunted';
    case NormalHeight = 'normal_height';
    case Tall = 'tall';
    // BB/PB atau BB/TB
    case SeverelyWasted = 'severely_wasted';
    case Wasted = 'wasted';
    case NormalNutrition = 'normal_nutrition';
    case PossibleRiskOverweight = 'possible_risk_overweight';
    case Overweight = 'overweight';
    case Obese = 'obese';

    public function label(): string
    {
        return match ($this) {
            self::SeverelyUnderweight => 'Berat badan sangat kurang',
            self::Underweight => 'Berat badan kurang',
            self::NormalWeight => 'Berat badan normal',
            self::RiskOverweight => 'Risiko berat badan lebih',
            self::SeverelyStunted => 'Sangat pendek',
            self::Stunted => 'Pendek',
            self::NormalHeight => 'Normal',
            self::Tall => 'Tinggi',
            self::SeverelyWasted => 'Gizi buruk',
            self::Wasted => 'Gizi kurang',
            self::NormalNutrition => 'Gizi baik (normal)',
            self::PossibleRiskOverweight => 'Berisiko gizi lebih',
            self::Overweight => 'Gizi lebih',
            self::Obese => 'Obesitas',
        };
    }

    public function severity(): Severity
    {
        return match ($this) {
            self::NormalWeight, self::NormalHeight, self::NormalNutrition => Severity::Normal,
            self::SeverelyUnderweight, self::SeverelyStunted, self::SeverelyWasted, self::Obese => Severity::Referral,
            default => Severity::Attention,
        };
    }

    public function indicator(): DisplayIndicator
    {
        return match ($this) {
            self::SeverelyUnderweight, self::Underweight, self::NormalWeight, self::RiskOverweight => DisplayIndicator::Wfa,
            self::SeverelyStunted, self::Stunted, self::NormalHeight, self::Tall => DisplayIndicator::Lhfa,
            default => DisplayIndicator::Wflh,
        };
    }

    /** @return list<self> */
    public static function forIndicator(DisplayIndicator $indicator): array
    {
        return array_values(array_filter(self::cases(), fn (self $c) => $c->indicator() === $indicator));
    }
}
