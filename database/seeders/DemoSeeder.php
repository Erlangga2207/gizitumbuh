<?php

namespace Database\Seeders;

use App\Enums\MeasurementPosition;
use App\Enums\Sex;
use App\Models\Child;
use App\Models\User;
use App\Services\Anthropometry\AssessmentInput;
use App\Services\Anthropometry\AssessmentService;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

/**
 * Data demo untuk juri. Tidak dijalankan otomatis: php artisan db:seed --class=DemoSeeder
 * Akun: demo@gizitumbuh.test / demo12345 (data dummy, bukan data anak asli).
 */
class DemoSeeder extends Seeder
{
    public function run(AssessmentService $assessment): void
    {
        $user = User::firstOrNew(['email' => 'demo@gizitumbuh.test']);
        $user->fill(['name' => 'Orang Tua Demo', 'password' => 'demo12345'])->save();
        $user->children()->delete();

        $today = CarbonImmutable::today();

        // Anak 1: tren normal. Anak 2: panjang badan melambat, mendekati lalu melewati −2 SD.
        $children = [
            ['Nadia', Sex::Female, $today->subMonths(20)->subDays(5), [
                [14, 8.6, 75.0], [15, 8.8, 76.0], [16, 9.0, 77.0], [17, 9.2, 78.0], [18, 9.4, 79.0], [19, 9.6, 80.0], [20, 9.8, 81.0],
            ]],
            ['Rafi', Sex::Male, $today->subMonths(18)->subDays(3), [
                [12, 8.4, 73.0], [13, 8.5, 73.6], [14, 8.6, 74.1], [15, 8.6, 74.6], [16, 8.7, 75.0], [17, 8.7, 75.4], [18, 8.8, 75.8],
            ]],
        ];

        foreach ($children as [$name, $sex, $birth, $rows]) {
            $child = $user->children()->create(['name' => $name, 'sex' => $sex, 'birth_date' => $birth->toDateString()]);
            foreach ($rows as [$month, $weight, $length]) {
                $this->measure($assessment, $child, $birth->addMonths($month), $weight, $length);
            }
        }
    }

    private function measure(AssessmentService $assessment, Child $child, CarbonImmutable $date, float $weight, float $length): void
    {
        $result = $assessment->assess(new AssessmentInput(
            $child->sex, $child->birth_date, $date, $weight, $length, MeasurementPosition::Lying, $child->name,
        ));
        $child->measurements()->create($result->toMeasurementAttributes());
    }
}
