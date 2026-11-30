<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RawMaterialBatchAllocation extends Model
{
    protected $fillable = [
        'stock_transaction_id',
        'raw_material_batch_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
        ];
    }

    public function stockTransaction(): BelongsTo
    {
        return $this->belongsTo(
            StockTransaction::class,
            'stock_transaction_id'
        );
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(
            RawMaterialBatch::class,
            'raw_material_batch_id'
        );
    }
}
