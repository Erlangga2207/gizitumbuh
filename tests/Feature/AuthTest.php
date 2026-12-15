<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_creates_parent_even_if_role_is_sent(): void
    {
        $this->post('/daftar', [
            'name' => 'Ibu Sari',
            'email' => 'Sari@Contoh.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ])->assertRedirect('/dasbor');

        $user = User::where('email', 'sari@contoh.test')->firstOrFail();
        $this->assertSame(Role::Parent, $user->fresh()->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->post('/masuk', ['email' => $user->email, 'password' => 'rahasia123'])->assertRedirect('/dasbor');
        $this->assertAuthenticatedAs($user);

        $this->post('/keluar')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_wrong_password_shows_indonesian_error(): void
    {
        $user = User::factory()->create();

        $this->post('/masuk', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/masuk', ['email' => $user->email, 'password' => 'salah']);
        }

        $this->post('/masuk', ['email' => $user->email, 'password' => 'rahasia123'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
    }

    public function test_authenticated_user_is_redirected_away_from_login(): void
    {
        $this->actingAs(User::factory()->create())->get('/masuk')->assertRedirect('/dasbor');
    }
}
