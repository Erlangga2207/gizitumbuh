<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Data wajib production. DemoSeeder dijalankan terpisah. */
    public function run(): void
    {
        $this->call([
            GrowthReferenceSeeder::class,
            AdminUserSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
