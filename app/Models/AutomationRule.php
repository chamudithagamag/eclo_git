<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'field', 'operator', 'value', 'action', 'courier_id', 'is_active'])]
class AutomationRule extends Model
{
    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    public function description(): string
    {
        $operatorLabel = match ($this->operator) {
            '>' => '>', '<' => '<', '>=' => '>=', '<=' => '<=', '=' => '=',
            default => $this->operator,
        };

        return "IF {$this->field} {$operatorLabel} {$this->value} THEN assign courier \"{$this->courier?->name}\"";
    }
}
