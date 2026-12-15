<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Akun admin dari .env (ADMIN_EMAIL, ADMIN_PASSWORD). Tidak ada kredensial di kode. */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL/ADMIN_PASSWORD kosong di .env, akun admin tidak dibuat.');

            return;
        }

        $admin = User::firstOrNew(['email' => strtolower($email)]);
        $admin->fill(['name' => env('ADMIN_NAME', 'Admin GiziTumbuh'), 'password' => $password]);
        $admin->role = Role::Admin;
        $admin->save();
    }
}
