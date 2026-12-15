<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Models\Measurement;
use App\Models\User;
use Database\Seeders\GrowthReferenceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChildAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $other;

    private Child $child;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(GrowthReferenceSeeder::class);
        $this->owner = User::factory()->create();
        $this->other = User::factory()->create();
        $this->child = Child::factory()->for($this->owner)->create(['sex' => 'male', 'birth_date' => now()->subMonths(18)->toDateString()]);
    }

    private function measurementPayload(array $overrides = []): array
    {
        return array_merge([
            'measured_at' => now()->toDateString(),
            'weight_kg' => '10,9',
            'length_height_cm' => '82',
            'measurement_position' => 'lying',
        ], $overrides);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('children.show', $this->child))->assertRedirect('/masuk');
        $this->get('/dasbor')->assertRedirect('/masuk');
    }

    public function test_owner_can_create_view_update_and_delete_child(): void
    {
        $this->actingAs($this->owner)
            ->post('/anak', ['name' => 'Bima', 'sex' => 'male', 'birth_date' => now()->subYear()->toDateString()])
            ->assertRedirect();
        $bima = Child::where('name', 'Bima')->firstOrFail();
        $this->assertSame($this->owner->id, $bima->user_id);

        $this->get(route('children.show', $bima))->assertOk()->assertSee('Bima');
        $this->put(route('children.update', $bima), ['name' => 'Bima Sakti', 'sex' => 'male', 'birth_date' => $bima->birth_date->toDateString()])->assertRedirect();
        $this->assertSame('Bima Sakti', $bima->fresh()->name);
        $this->delete(route('children.destroy', $bima))->assertRedirect('/dasbor');
        $this->assertModelMissing($bima);
    }

    public function test_cannot_assign_child_to_another_user_via_mass_assignment(): void
    {
        $this->actingAs($this->owner)->post('/anak', ['name' => 'Coba', 'sex' => 'female', 'birth_date' => now()->subYear()->toDateString(), 'user_id' => $this->other->id]);

        $this->assertSame($this->owner->id, Child::where('name', 'Coba')->value('user_id'));
    }

    public function test_other_user_gets_403_on_every_child_route(): void
    {
        $this->actingAs($this->other);

        $this->get(route('children.show', $this->child))->assertForbidden();
        $this->get(route('children.edit', $this->child))->assertForbidden();
        $this->put(route('children.update', $this->child), ['name' => 'X', 'sex' => 'male', 'birth_date' => '2025-01-01'])->assertForbidden();
        $this->delete(route('children.destroy', $this->child))->assertForbidden();
        $this->post(route('children.measurements.store', $this->child), $this->measurementPayload())->assertForbidden();

        $this->assertModelExists($this->child);
        $this->assertSame(0, Measurement::count());
    }

    public function test_owner_can_add_measurement_and_zscores_are_stored(): void
    {
        $this->actingAs($this->owner)
            ->post(route('children.measurements.store', $this->child), $this->measurementPayload(['weight_kg' => '8,5', 'length_height_cm' => '76']))
            ->assertRedirect(route('children.show', $this->child));

        $m = $this->child->measurements()->firstOrFail();
        $this->assertEqualsWithDelta(-2.26, $m->zscore_wfa, 0.001);
        $this->assertEqualsWithDelta(-2.32, $m->zscore_lhfa, 0.001);
        $this->assertSame('stunted', $m->category_lhfa->value);
        $this->assertSame('attention', $m->overall_severity->value);
        $this->assertSame(18, $m->age_in_months);
    }

    public function test_only_one_measurement_per_date(): void
    {
        $this->actingAs($this->owner);
        $this->post(route('children.measurements.store', $this->child), $this->measurementPayload());
        $this->post(route('children.measurements.store', $this->child), $this->measurementPayload())->assertSessionHasErrors('measured_at');

        $this->assertSame(1, $this->child->measurements()->count());
    }

    public function test_other_user_cannot_delete_measurement(): void
    {
        $this->actingAs($this->owner)->post(route('children.measurements.store', $this->child), $this->measurementPayload());
        $m = $this->child->measurements()->firstOrFail();

        $this->actingAs($this->other)->delete(route('children.measurements.destroy', [$this->child, $m]))->assertForbidden();
        $this->assertModelExists($m);

        $this->actingAs($this->owner)->delete(route('children.measurements.destroy', [$this->child, $m]))->assertRedirect();
        $this->assertModelMissing($m);
    }

    public function test_measurement_of_another_child_cannot_be_reached_through_own_child_url(): void
    {
        $otherChild = Child::factory()->for($this->other)->create(['sex' => 'male', 'birth_date' => now()->subMonths(18)->toDateString()]);
        $this->actingAs($this->other)->post(route('children.measurements.store', $otherChild), $this->measurementPayload());
        $foreign = $otherChild->measurements()->firstOrFail();

        // Owner memakai URL anaknya sendiri dengan ID pengukuran milik anak lain: scoped binding -> 404.
        $this->actingAs($this->owner)->delete("/anak/{$this->child->id}/pengukuran/{$foreign->id}")->assertNotFound();
        $this->assertModelExists($foreign);
    }

    public function test_dashboard_only_lists_own_children(): void
    {
        Child::factory()->for($this->other)->create(['name' => 'AnakOrangLain']);

        $this->actingAs($this->owner)->get('/dasbor')->assertOk()->assertSee($this->child->name)->assertDontSee('AnakOrangLain');
    }

    public function test_child_detail_page_has_no_n_plus_one(): void
    {
        $this->actingAs($this->owner);
        foreach ([3, 2, 1, 0] as $i) {
            $this->post(route('children.measurements.store', $this->child), $this->measurementPayload(['measured_at' => now()->subMonths($i)->toDateString()]));
        }
        $this->get(route('children.show', $this->child)); // panaskan cache tabel acuan

        \DB::enableQueryLog();
        $this->get(route('children.show', $this->child))->assertOk()->assertSee('Grafik pertumbuhan');
        $this->assertLessThanOrEqual(5, count(\DB::getQueryLog()));
    }
}
