<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialPurchaseRequestItem extends Model
{
    protected $fillable = [
        'material_purchase_request_id',
        'raw_material_id',
        'requested_quantity',
        'received_quantity',
        'shortage_quantity',
        'excess_quantity',
        'receiving_notes',
        'unit',
    ];

    protected function casts(): array
    {
        return [
            'requested_quantity' => 'decimal:2',
            'received_quantity' => 'decimal:2',
            'shortage_quantity' => 'decimal:2',
            'excess_quantity' => 'decimal:2',
        ];
    }

    public function purchaseRequest(): BelongsTo
    {
        return $this->belongsTo(
            MaterialPurchaseRequest::class,
            'material_purchase_request_id'
        );
    }

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(
            RawMaterial::class,
            'raw_material_id'
        );
    }
}
