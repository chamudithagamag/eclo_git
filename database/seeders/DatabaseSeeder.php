<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MaterialSeeder::class,
            DesignSeeder::class,
            CourierSeeder::class,
            AutomationRuleSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
