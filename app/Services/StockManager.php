<?php

namespace App\Services;

use App\Exceptions\OutOfStockException;
use App\Models\DesignVariant;

class StockManager
{
    /**
     * Lock the variant row and deduct the requested quantity.
     * Throws OutOfStockException if there isn't enough stock.
     * Must be called inside a DB transaction.
     */
    public function deduct(DesignVariant $variant, int $quantity): void
    {
        $locked = DesignVariant::whereKey($variant->id)->lockForUpdate()->first();

        if (! $locked || $locked->quantity < $quantity) {
            throw OutOfStockException::forVariant($variant->size, $variant->color);
        }

        $locked->decrement('quantity', $quantity);
    }

    public function restock(DesignVariant $variant, int $quantity): void
    {
        $variant->increment('quantity', $quantity);
    }
}
