<?php

namespace Database\Seeders;

use App\Models\AutomationRule;
use App\Models\Courier;
use Illuminate\Database\Seeder;

class AutomationRuleSeeder extends Seeder
{
    public function run(): void
    {
        $speedy = Courier::where('name', 'Speedy Express')->first();

        if (! $speedy) {
            return;
        }

        AutomationRule::updateOrCreate(
            ['name' => 'Heavy parcels to Speedy Express'],
            [
                'field' => 'weight',
                'operator' => '>',
                'value' => 5,
                'action' => 'assign_courier',
                'courier_id' => $speedy->id,
                'is_active' => true,
            ]
        );
    }
}
