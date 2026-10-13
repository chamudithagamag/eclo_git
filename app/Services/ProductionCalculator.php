<?php

namespace App\Services;

use App\Exceptions\InsufficientMaterialException;
use App\Models\Design;
use App\Models\Material;
use Illuminate\Support\Collection;

class ProductionCalculator
{
    /**
     * Per-material breakdown of the design's bill of materials against
     * current raw material stock: required qty/unit, available stock, and
     * how many units that material alone could produce.
     *
     * @return Collection<int, array{material: Material, required_per_unit: float, available: float, possible: int}>
     */
    public function breakdown(Design $design): Collection
    {
        return $design->materials->map(function (Material $material) {
            $required = (float) $material->pivot->quantity_required;
            $available = (float) $material->stock_quantity;

            return [
                'material' => $material,
                'required_per_unit' => $required,
                'available' => $available,
                'possible' => $required > 0 ? (int) floor($available / $required) : 0,
            ];
        });
    }

    /**
     * How many more units of this design can be produced from current raw
     * material stock, based on the design's bill of materials (BOM).
     */
    public function maxProducible(Design $design): int
    {
        $breakdown = $this->breakdown($design);

        if ($breakdown->isEmpty()) {
            return 0;
        }

        return (int) $breakdown->min('possible');
    }

    /**
     * The material that limits production (lowest possible unit count), or
     * null if the design has no bill of materials.
     *
     * @return array{material: Material, required_per_unit: float, available: float, possible: int}|null
     */
    public function limitingMaterial(Design $design): ?array
    {
        return $this->breakdown($design)->sortBy('possible')->first();
    }

    /**
     * Raw materials that don't have enough stock to produce $quantity units
     * of this design.
     *
     * @return Collection<int, array{material: Material, required: float, available: float, shortfall: float}>
     */
    public function insufficientMaterials(Design $design, int $quantity): Collection
    {
        return $this->breakdown($design)
            ->map(fn (array $row) => [
                'material' => $row['material'],
                'required' => $row['required_per_unit'] * $quantity,
                'available' => $row['available'],
            ])
            ->filter(fn (array $row) => $row['available'] < $row['required'])
            ->map(fn (array $row) => $row + ['shortfall' => $row['required'] - $row['available']])
            ->values();
    }

    /**
     * Lock and deduct the raw materials consumed by producing $quantity
     * units of this design. Throws InsufficientMaterialException if any
     * material doesn't have enough stock. Must be called inside a DB
     * transaction.
     */
    public function consumeMaterials(Design $design, int $quantity): void
    {
        foreach ($design->materials as $material) {
            $required = (float) $material->pivot->quantity_required * $quantity;

            if ($required <= 0) {
                continue;
            }

            $locked = Material::whereKey($material->id)->lockForUpdate()->first();

            if (! $locked || (float) $locked->stock_quantity < $required) {
                throw InsufficientMaterialException::forMaterial(
                    $material->name,
                    $required,
                    $locked ? (float) $locked->stock_quantity : 0,
                    $material->unit,
                );
            }

            $locked->decrement('stock_quantity', $required);
        }
    }
}
