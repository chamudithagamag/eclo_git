<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            ['name' => 'Cotton Fabric', 'unit' => 'meter', 'unit_cost' => 450, 'stock_quantity' => 300, 'reorder_level' => 30],
            ['name' => 'Silk Fabric', 'unit' => 'meter', 'unit_cost' => 1200, 'stock_quantity' => 120, 'reorder_level' => 20],
            ['name' => 'Zipper', 'unit' => 'piece', 'unit_cost' => 60, 'stock_quantity' => 500, 'reorder_level' => 50],
            ['name' => 'Elastic Band', 'unit' => 'meter', 'unit_cost' => 40, 'stock_quantity' => 200, 'reorder_level' => 25],
            ['name' => 'Button', 'unit' => 'piece', 'unit_cost' => 10, 'stock_quantity' => 1000, 'reorder_level' => 100],
            ['name' => 'Thread Spool', 'unit' => 'piece', 'unit_cost' => 150, 'stock_quantity' => 80, 'reorder_level' => 15],
        ];

        foreach ($materials as $material) {
            Material::updateOrCreate(['name' => $material['name']], $material);
        }
    }
}
