<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\DesignVariant;
use App\Services\OrderService;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orderService = app(OrderService::class);

        $sample = [
            ['name' => 'Nadeesha Perera', 'phone' => '0771234567', 'address' => '12 Galle Road, Colombo', 'status' => OrderStatus::Delivered],
            ['name' => 'Kasun Fernando', 'phone' => '0719876543', 'address' => '45 Kandy Road, Kurunegala', 'status' => OrderStatus::Shipped],
            ['name' => 'Ishara Silva', 'phone' => '0765554321', 'address' => '8 Lake Road, Kandy', 'status' => OrderStatus::Pending],
        ];

        foreach ($sample as $customer) {
            $variant = DesignVariant::where('quantity', '>', 0)->inRandomOrder()->first();

            if (! $variant) {
                continue;
            }

            $order = $orderService->create([
                'customer' => [
                    'name' => $customer['name'],
                    'phone' => $customer['phone'],
                    'address' => $customer['address'],
                ],
                'items' => [
                    [
                        'design_variant_id' => $variant->id,
                        'unit_price' => $variant->design->cost_per_item * 1.6,
                        'quantity' => 1,
                    ],
                ],
            ]);

            $order->update(['status' => $customer['status']]);
        }
    }
}
