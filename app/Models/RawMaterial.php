<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RawMaterial extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'raw_materials';

    protected $fillable = [
        'code',
        'name',
        'unit',
        'stock',
        'minimum_stock',
    ];

    protected $casts = [
        'stock' => 'decimal:2',
        'minimum_stock' => 'decimal:2',
    ];

    /**
     * Satu bahan baku memiliki banyak transaksi stok.
     */
    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }

    /**
     * Satu bahan baku dapat digunakan
     * pada banyak kebutuhan produksi.
     */
    public function materialRequirements(): HasMany
    {
        return $this->hasMany(MaterialRequirement::class);
    }

    /**
     * Satu bahan baku memiliki banyak batch stok.
     */
    public function batches(): HasMany
    {
        return $this->hasMany(RawMaterialBatch::class);
    }

    /**
     * Mengecek apakah stok mencapai atau berada
     * di bawah batas minimum.
     */
    public function isLowStock(): bool
    {
        return (float) $this->stock <= (float) $this->minimum_stock;
    }
}
