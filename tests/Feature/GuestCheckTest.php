<?php

namespace Tests\Feature;

use App\Models\Measurement;
use Carbon\CarbonImmutable;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\GrowthReferenceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestCheckTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([GrowthReferenceSeeder::class, ArticleSeeder::class]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'sex' => 'male',
            'birth_date' => now()->subMonths(18)->toDateString(),
            'measured_at' => now()->toDateString(),
            'weight_kg' => '8,5',
            'length_height_cm' => '76',
            'measurement_position' => 'lying',
        ], $overrides);
    }

    public function test_form_is_shown(): void
    {
        $this->get('/cek')->assertOk()->assertSee('Cek status gizi anak');
    }

    public function test_demo_scenario_shows_result_and_personal_articles(): void
    {
        $this->post('/cek', $this->payload())
            ->assertOk()
            ->assertSee('Perlu perhatian')
            ->assertSee('Pendek')
            ->assertSee('Berat badan kurang')
            ->assertSee('−2,32')
            ->assertSee('Apa itu stunting dan mengapa 1000 hari pertama penting')
            ->assertSee('Daftar gratis');
    }

    public function test_result_is_not_stored(): void
    {
        $this->post('/cek', $this->payload())->assertOk();

        $this->assertSame(0, Measurement::count());
    }

    public function test_accepts_comma_and_dot_decimals(): void
    {
        $this->post('/cek', $this->payload(['weight_kg' => '8.5', 'length_height_cm' => '76,0']))->assertOk()->assertSee('−2,26');
    }

    public function test_validation_errors_are_in_indonesian_and_keep_input(): void
    {
        $this->from('/cek')->post('/cek', $this->payload(['weight_kg' => '', 'sex' => 'x']))
            ->assertRedirect('/cek')
            ->assertSessionHasErrors(['weight_kg' => 'Berat badan wajib diisi.', 'sex'])
            ->assertSessionHasInput('length_height_cm', '76');
    }

    public function test_rejects_future_birth_date_and_out_of_range_values(): void
    {
        $this->post('/cek', $this->payload([
            'birth_date' => now()->addDay()->toDateString(),
            'weight_kg' => '0,2',
            'length_height_cm' => '200',
        ]))->assertSessionHasErrors(['birth_date', 'weight_kg', 'length_height_cm']);
    }

    public function test_rejects_measured_before_birth(): void
    {
        $this->post('/cek', $this->payload(['measured_at' => now()->subMonths(19)->toDateString()]))
            ->assertSessionHasErrors('measured_at');
    }

    public function test_rejects_age_over_60_months(): void
    {
        $this->post('/cek', $this->payload(['birth_date' => now()->subMonths(61)->toDateString(), 'weight_kg' => '18', 'length_height_cm' => '110', 'measurement_position' => 'standing']))
            ->assertSessionHasErrors(['birth_date' => 'Kalkulator ini hanya untuk anak usia 0–60 bulan.']);
    }

    public function test_rejects_implausible_values(): void
    {
        $this->post('/cek', $this->payload(['birth_date' => now()->subMonths(2)->toDateString(), 'weight_kg' => '40', 'length_height_cm' => '58']))
            ->assertSessionHasErrors('assessment');
        $this->assertSame(0, Measurement::count());
    }

    public function test_infant_under_six_months_gets_breastfeeding_article_first(): void
    {
        $this->post('/cek', $this->payload(['birth_date' => now()->subMonths(3)->toDateString(), 'weight_kg' => '6', 'length_height_cm' => '61']))
            ->assertOk()
            ->assertSeeInOrder(['Yang bisa Anda lakukan', 'ASI eksklusif 6 bulan pertama']);
    }

    public function test_is_rate_limited_to_30_per_minute(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->post('/cek', $this->payload())->assertOk();
        }
        $this->post('/cek', $this->payload())->assertStatus(429);
    }

    /** Jam 05.30 WIB masih tanggal kemarin di UTC. Tanggal hari ini harus tetap diterima. */
    public function test_today_follows_indonesian_time_in_early_morning(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-26 05:30', 'Asia/Jakarta'));

        $this->get('/cek')->assertOk()->assertSee('2026-12-26');
        $this->post('/cek', $this->payload(['measured_at' => '2026-12-26']))
            ->assertOk()
            ->assertSessionHasNoErrors();
    }
}
