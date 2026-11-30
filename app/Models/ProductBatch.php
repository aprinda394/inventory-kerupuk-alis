<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductBatch extends Model
{
    protected $fillable = [
        'product_id',
        'production_plan_id',
        'batch_code',
        'source',
        'production_date',
        'initial_quantity',
        'remaining_quantity',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'production_date' => 'date',
            'initial_quantity' => 'decimal:2',
            'remaining_quantity' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke produk.
     * Tetap mengambil produk yang sudah dihapus dengan Soft Delete.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)
            ->withTrashed();
    }

    public function productionPlan(): BelongsTo
    {
        return $this->belongsTo(ProductionPlan::class);
    }

    public function damages(): HasMany
    {
        return $this->hasMany(
            ProductBatchDamage::class,
            'product_batch_id'
        );
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(
            ProductBatchAllocation::class,
            'product_batch_id'
        );
    }

    public function getIsEmptyAttribute(): bool
    {
        return (float) $this->remaining_quantity <= 0;
    }
}
