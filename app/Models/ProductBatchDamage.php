<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductBatchDamage extends Model
{
    protected $fillable = [
        'product_batch_id',
        'user_id',
        'damage_code',
        'quantity',
        'reason',
        'description',
        'damage_date',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'damage_date' => 'date',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(
            ProductBatch::class,
            'product_batch_id'
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getReasonLabelAttribute(): string
    {
        return match ($this->reason) {
            'stale' => 'Melempem atau tidak renyah',
            'moldy' => 'Berjamur',
            'damaged_packaging' => 'Kemasan rusak',
            'unfit_for_sale' => 'Tidak layak dijual',
            'other' => 'Lainnya',
            default => 'Tidak diketahui',
        };
    }
}
