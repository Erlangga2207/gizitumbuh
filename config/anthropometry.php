<?php

/*
 * Ambang kategori status gizi (Permenkes No. 2 Tahun 2020) dan batas flag WHO.
 * Sumber kebenaran: docs/ZSCORE.md. Ubah dokumen dan test lebih dulu sebelum mengubah file ini.
 *
 * Setiap indeks berisi pita yang diperiksa berurutan. Kategori pertama yang cocok dipakai:
 *   'max' => batas atas, 'inclusive' => true berarti z <= max, false berarti z < max, null berarti sisa.
 */

return [
    'max_age_months' => 60,

    'categories' => [
        'wfa' => [
            ['category' => 'severely_underweight', 'max' => -3, 'inclusive' => false],
            ['category' => 'underweight', 'max' => -2, 'inclusive' => false],
            ['category' => 'normal_weight', 'max' => 1, 'inclusive' => true],
            ['category' => 'risk_overweight', 'max' => null],
        ],
        'lhfa' => [
            ['category' => 'severely_stunted', 'max' => -3, 'inclusive' => false],
            ['category' => 'stunted', 'max' => -2, 'inclusive' => false],
            ['category' => 'normal_height', 'max' => 3, 'inclusive' => true],
            ['category' => 'tall', 'max' => null],
        ],
        'wflh' => [
            ['category' => 'severely_wasted', 'max' => -3, 'inclusive' => false],
            ['category' => 'wasted', 'max' => -2, 'inclusive' => false],
            ['category' => 'normal_nutrition', 'max' => 1, 'inclusive' => true],
            ['category' => 'possible_risk_overweight', 'max' => 2, 'inclusive' => true],
            ['category' => 'overweight', 'max' => 3, 'inclusive' => true],
            ['category' => 'obese', 'max' => null],
        ],
    ],

    // Batas nilai wajar (WHO flag). Di luar batas ini hasil ditolak dan tidak disimpan.
    'flags' => [
        'wfa' => ['min' => -6, 'max' => 5],
        'lhfa' => ['min' => -6, 'max' => 6],
        'wflh' => ['min' => -5, 'max' => 5],
    ],
];
