<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RawMaterial extends Model
{
    use HasFactory;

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
    public function stockTransactions()
    {
        return $this->hasMany(
            StockTransaction::class
        );
    }

    /**
     * Satu bahan baku dapat digunakan
     * pada banyak kebutuhan produksi.
     */
    public function materialRequirements()
    {
        return $this->hasMany(
            MaterialRequirement::class
        );
    }

    /**
     * Mengecek stok minimum.
     */
    public function isLowStock(): bool
    {
        return $this->stock <= $this->minimum_stock;
    }
}