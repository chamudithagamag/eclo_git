<?php

namespace Database\Seeders;

use App\Models\Design;
use App\Models\Material;
use Illuminate\Database\Seeder;

class DesignSeeder extends Seeder
{
    public function run(): void
    {
        $cotton = Material::where('name', 'Cotton Fabric')->first();
        $silk = Material::where('name', 'Silk Fabric')->first();
        $zipper = Material::where('name', 'Zipper')->first();
        $elastic = Material::where('name', 'Elastic Band')->first();
        $button = Material::where('name', 'Button')->first();
        $thread = Material::where('name', 'Thread Spool')->first();

        $designs = [
            [
                'name' => 'Summer Floral Dress',
                'description' => 'Light cotton dress with floral print, ideal for casual summer wear.',
                'cost_per_item' => 1800,
                'materials' => [
                    [$cotton, 2.5],
                    [$zipper, 1],
                    [$button, 3],
                    [$thread, 0.5],
                ],
                'variants' => [
                    ['S', 'Red', 12], ['M', 'Red', 15], ['L', 'Red', 8],
                    ['S', 'Blue', 10], ['M', 'Blue', 4], ['L', 'Blue', 0],
                ],
            ],
            [
                'name' => 'Evening Silk Gown',
                'description' => 'Elegant silk gown for formal occasions.',
                'cost_per_item' => 6500,
                'materials' => [
                    [$silk, 4],
                    [$zipper, 1],
                    [$elastic, 0.5],
                    [$thread, 0.8],
                ],
                'variants' => [
                    ['M', 'Black', 6], ['L', 'Black', 3],
                    ['M', 'Maroon', 0], ['L', 'Maroon', 2],
                ],
            ],
            [
                'name' => 'Casual Denim Jacket',
                'description' => 'Everyday denim jacket with button closures.',
                'cost_per_item' => 2400,
                'materials' => [
                    [$cotton, 1.8],
                    [$button, 6],
                    [$thread, 0.6],
                ],
                'variants' => [
                    ['M', 'Indigo', 20], ['L', 'Indigo', 14], ['XL', 'Indigo', 5],
                ],
            ],
        ];

        foreach ($designs as $d) {
            $design = Design::updateOrCreate(
                ['name' => $d['name']],
                [
                    'description' => $d['description'],
                    'cost_per_item' => $d['cost_per_item'],
                    'status' => 'active',
                ]
            );

            $sync = [];
            foreach ($d['materials'] as [$material, $qty]) {
                if ($material) {
                    $sync[$material->id] = ['quantity_required' => $qty];
                }
            }
            $design->materials()->sync($sync);

            foreach ($d['variants'] as [$size, $color, $qty]) {
                $design->variants()->updateOrCreate(
                    ['size' => $size, 'color' => $color],
                    ['quantity' => $qty, 'reorder_level' => 5]
                );
            }
        }
    }
}
