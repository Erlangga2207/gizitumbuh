<?php

namespace Tests\Feature;

use App\Models\GrowthReference;
use Database\Seeders\GrowthReferenceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrowthReferenceSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeds_730_rows_with_expected_breakdown(): void
    {
        $this->seed(GrowthReferenceSeeder::class);

        $this->assertSame(730, GrowthReference::count());
        $this->assertSame(122, GrowthReference::where('indicator', 'wfa')->count());
        $this->assertSame(124, GrowthReference::where('indicator', 'lhfa')->count());
        $this->assertSame(262, GrowthReference::where('indicator', 'wfl')->count());
        $this->assertSame(222, GrowthReference::where('indicator', 'wfh')->count());
    }

    public function test_month_24_has_length_and_height_rows(): void
    {
        $this->seed(GrowthReferenceSeeder::class);

        foreach (['male', 'female'] as $sex) {
            $rows = GrowthReference::where(['indicator' => 'lhfa', 'sex' => $sex, 'x' => 24])->pluck('m', 'measure');
            $this->assertEqualsCanonicalizing(['length', 'height'], $rows->keys()->all());
            $this->assertEqualsWithDelta(0.7, $rows['length'] - $rows['height'], 0.0001);
        }
    }

    public function test_seeding_twice_does_not_duplicate(): void
    {
        $this->seed(GrowthReferenceSeeder::class);
        $this->seed(GrowthReferenceSeeder::class);

        $this->assertSame(730, GrowthReference::count());
    }
}
