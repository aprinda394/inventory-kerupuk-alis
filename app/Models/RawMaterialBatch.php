<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RawMaterialBatch extends Model
{
    protected $fillable = [
        'raw_material_id',
        'batch_code',
        'source',
        'received_date',
        'initial_quantity',
        'remaining_quantity',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'received_date' => 'date',
            'initial_quantity' => 'decimal:2',
            'remaining_quantity' => 'decimal:2',
        ];
    }

    /**
     * Batch berasal dari satu bahan baku.
     * Tetap mengambil bahan baku yang sudah dihapus.
     */
    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class)
            ->withTrashed();
    }

    /**
     * Satu batch dapat memiliki banyak riwayat kerusakan.
     */
    public function damages(): HasMany
    {
        return $this->hasMany(
            RawMaterialBatchDamage::class,
            'raw_material_batch_id'
        );
    }

    /**
     * Riwayat penggunaan batch dalam produksi.
     */
    public function allocations(): HasMany
    {
        return $this->hasMany(
            RawMaterialBatchAllocation::class,
            'raw_material_batch_id'
        );
    }

    /**
     * Mengecek apakah stok batch sudah habis.
     */
    public function getIsEmptyAttribute(): bool
    {
        return (float) $this->remaining_quantity <= 0;
    }
}
