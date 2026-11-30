<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RawMaterialBatchDamage extends Model
{
    protected $fillable = [
        'raw_material_batch_id',
        'stock_transaction_id',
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

    /**
     * Batch bahan baku yang mengalami kerusakan.
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(
            RawMaterialBatch::class,
            'raw_material_batch_id'
        );
    }

    /**
     * Transaksi stok keluar akibat kerusakan.
     */
    public function stockTransaction(): BelongsTo
    {
        return $this->belongsTo(
            StockTransaction::class,
            'stock_transaction_id'
        );
    }

    /**
     * Admin yang mencatat kerusakan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Label alasan kerusakan.
     */
    public function getReasonLabelAttribute(): string
    {
        return match ($this->reason) {
            'rotten' => 'Busuk atau berbau tengik',
            'contaminated' => 'Tercemar atau kotor',
            'wet' => 'Terkena air atau basah',
            'clumped' => 'Menggumpal',
            'poor_quality' => 'Tidak layak digunakan',
            'other' => 'Lainnya',
            default => 'Tidak diketahui',
        };
    }
}
