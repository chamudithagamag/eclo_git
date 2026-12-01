<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case Created = 'created';
    case InTransit = 'in_transit';
    case Delivered = 'delivered';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Created => 'Created',
            self::InTransit => 'In Transit',
            self::Delivered => 'Delivered',
            self::Failed => 'Failed',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Created => 'bg-secondary',
            self::InTransit => 'bg-info text-dark',
            self::Delivered => 'bg-success',
            self::Failed => 'bg-danger',
        };
    }

    public function next(): ?self
    {
        return match ($this) {
            self::Created => self::InTransit,
            self::InTransit => self::Delivered,
            self::Delivered, self::Failed => null,
        };
    }
}
