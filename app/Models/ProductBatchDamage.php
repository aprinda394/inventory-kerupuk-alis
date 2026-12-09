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
        'source',
        'returned_from_transaction_id',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'damage_date' => 'date',
        ];
    }

    /**
     * Batch produk yang mengalami kerusakan.
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(
            ProductBatch::class,
            'product_batch_id'
        );
    }

    /**
     * User yang mencatat kerusakan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Transaksi distribusi asal produk yang dikembalikan.
     */
    public function returnedFromTransaction(): BelongsTo
    {
        return $this->belongsTo(
            ProductStockTransaction::class,
            'returned_from_transaction_id'
        );
    }

    /**
     * Menentukan apakah kerusakan berasal dari pengembalian.
     */
    public function isReturnedProduct(): bool
    {
        return $this->source === 'return';
    }

    /**
     * Label sumber kerusakan.
     */
    public function getSourceLabelAttribute(): string
    {
        return match ($this->source) {
            'return' => 'Pengembalian Distribusi',
            'manual' => 'Pencatatan Manual',
            default => 'Tidak diketahui',
        };
    }

    /**
     * Label alasan kerusakan.
     */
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
