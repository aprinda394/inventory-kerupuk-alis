<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'code',
        'name',
        'unit',
        'stock',
    ];

    protected $casts = [
        'stock' => 'decimal:2',
    ];

    /**
     * Satu produk dapat memiliki banyak rencana produksi.
     */
    public function productionPlans()
    {
        return $this->hasMany(
            ProductionPlan::class
        );
    }

    /**
     * Satu produk memiliki riwayat transaksi stok.
     */
    public function stockTransactions()
    {
        return $this->hasMany(
            ProductStockTransaction::class
        );
    }
}