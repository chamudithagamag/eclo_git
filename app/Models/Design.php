<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['dress_code', 'name', 'description', 'cost_per_item', 'image_path', 'status'])]
class Design extends Model
{
    protected function casts(): array
    {
        return [
            'cost_per_item' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Design $design) {
            if (empty($design->dress_code)) {
                $next = (static::max('id') ?? 0) + 1;
                $design->dress_code = 'DSN-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function variants(): HasMany
    {
        return $this->hasMany(DesignVariant::class);
    }

    public function productionBatches(): HasMany
    {
        return $this->hasMany(ProductionBatch::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(Material::class)
            ->withPivot('quantity_required')
            ->withTimestamps();
    }

    public function totalStock(): int
    {
        return (int) $this->variants->sum('quantity');
    }

    public function isOutOfStock(): bool
    {
        return $this->totalStock() === 0;
    }
}
