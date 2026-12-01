<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'code', 'category', 'unit', 'unit_cost', 'stock_quantity', 'reorder_level', 'supplier', 'status'])]
class Material extends Model
{
    protected function casts(): array
    {
        return [
            'unit_cost' => 'decimal:2',
            'stock_quantity' => 'decimal:2',
            'reorder_level' => 'decimal:2',
        ];
    }

    public function designs(): BelongsToMany
    {
        return $this->belongsToMany(Design::class)
            ->withPivot('quantity_required')
            ->withTimestamps();
    }

    public function isOutOfStock(): bool
    {
        return $this->stock_quantity <= 0;
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity > 0 && $this->stock_quantity <= $this->reorder_level;
    }

    /**
     * One of: out_of_stock, low_stock, in_stock.
     */
    public function stockStatus(): string
    {
        return match (true) {
            $this->isOutOfStock() => 'out_of_stock',
            $this->isLowStock() => 'low_stock',
            default => 'in_stock',
        };
    }
}
