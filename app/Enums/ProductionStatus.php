<?php

namespace App\Enums;

enum ProductionStatus: string
{
    case Planned = 'planned';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Planned => 'Planned',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Planned => 'bg-secondary',
            self::InProgress => 'bg-info text-dark',
            self::Completed => 'bg-success',
        };
    }
}
