<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientMaterialException extends RuntimeException
{
    public static function forMaterial(string $name, float $required, float $available, string $unit): self
    {
        $required = rtrim(rtrim(number_format($required, 2), '0'), '.');
        $available = rtrim(rtrim(number_format($available, 2), '0'), '.');

        return new self("Insufficient {$name} stock. Required: {$required} {$unit}. Available: {$available} {$unit}.");
    }
}
