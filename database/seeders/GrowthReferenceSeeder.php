<?php

namespace Database\Seeders;

use App\Models\GrowthReference;
use App\Services\Anthropometry\GrowthReferenceRepository;
use Illuminate\Database\Seeder;

class GrowthReferenceSeeder extends Seeder
{
    /** Mengisi tabel acuan WHO dari CSV (730 baris) per batch 200 baris. */
    public function run(): void
    {
        GrowthReference::query()->delete();

        $handle = fopen(database_path('data/who_growth_references.csv'), 'r');
        $header = fgetcsv($handle, escape: '');
        $batch = [];

        while (($row = fgetcsv($handle, escape: '')) !== false) {
            if ($row === [null]) {
                continue;
            }
            $batch[] = array_combine($header, $row);
            if (count($batch) === 200) {
                GrowthReference::insert($batch);
                $batch = [];
            }
        }
        fclose($handle);

        if ($batch !== []) {
            GrowthReference::insert($batch);
        }

        GrowthReferenceRepository::flushCache();
    }
}
