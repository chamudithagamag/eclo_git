<?php

namespace App\Enums;

enum ProductionStatus: string
{
    case Planned = 'planned';
    case InProgress = 'in_progress';
    case Completed = 'completed';
}
