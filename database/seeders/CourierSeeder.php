<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Seeder;

class CourierSeeder extends Seeder
{
    public function run(): void
    {
        Courier::updateOrCreate(
            ['name' => 'Speedy Express'],
            ['api_base_url' => 'https://api.speedy-express.test', 'sync_enabled' => true, 'is_active' => true]
        );

        Courier::updateOrCreate(
            ['name' => 'Island Wide Couriers'],
            ['api_base_url' => 'https://api.islandwide.test', 'sync_enabled' => false, 'is_active' => true]
        );
    }
}
