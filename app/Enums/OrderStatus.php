<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Processing = 'processing';
    case Ready = 'ready';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Returned = 'returned';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Shipped => 'Dispatched',
            default => ucfirst($this->value),
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Pending => 'bg-warning text-dark',
            self::Confirmed => 'bg-info text-dark',
            self::Processing => 'bg-primary-subtle text-primary',
            self::Ready => 'bg-primary',
            self::Shipped => 'bg-info text-dark',
            self::Delivered => 'bg-success',
            self::Returned => 'bg-danger',
            self::Cancelled => 'bg-secondary',
        };
    }

    /**
     * Statuses that represent an order still awaiting dispatch/delivery.
     *
     * @return array<int, self>
     */
    public static function waiting(): array
    {
        return [self::Pending, self::Confirmed, self::Processing, self::Ready, self::Shipped];
    }
}
