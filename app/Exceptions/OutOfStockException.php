<?php

namespace App\Exceptions;

use RuntimeException;

class OutOfStockException extends RuntimeException
{
    public static function forVariant(string $size, string $color): self
    {
        return new self("Out of Stock ({$size}/{$color})");
    }
}
