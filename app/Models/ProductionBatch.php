<?php

namespace App\Models;

use App\Enums\ProductionStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['design_id', 'planned_quantity', 'produced_quantity', 'start_date', 'end_date', 'status', 'notes'])]
class ProductionBatch extends Model
{
    protected function casts(): array
    {
        return [
            'status' => ProductionStatus::class,
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function design(): BelongsTo
    {
        return $this->belongsTo(Design::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProductionBatchItem::class);
    }
}
