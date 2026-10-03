<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionPlan extends Model
{
    use HasFactory;

    protected $table = 'production_plans';

    protected $fillable = [
        'product_id',
        'user_id',
        'production_code',
        'target_quantity',
        'result_quantity',
        'production_date',
        'status',
        'material_stock_deducted_at',
        'product_stock_added_at',
    ];

    protected $casts = [
        'target_quantity' => 'decimal:2',
        'result_quantity' => 'decimal:2',
        'production_date' => 'date',
        'material_stock_deducted_at' => 'datetime',
        'product_stock_added_at' => 'datetime',
    ];

    /**
     * Produksi memiliki satu produk.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Produksi dibuat/dikelola oleh user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Satu produksi memiliki banyak kebutuhan bahan baku.
     */
    public function materialRequirements()
    {
        return $this->hasMany(MaterialRequirement::class);
    }

    /**
     * Satu produksi memiliki lima tahapan produksi.
     */
    public function productionStages()
    {
        return $this->hasMany(ProductionStage::class);
    }

    /**
     * Riwayat stok produk yang berasal dari produksi ini.
     */
    public function productStockTransactions()
    {
        return $this->hasMany(
            ProductStockTransaction::class
        );
    }

    /**
     * Mengecek apakah bahan baku produksi sudah dipotong.
     */
    public function isMaterialStockDeducted(): bool
    {
        return !is_null($this->material_stock_deducted_at);
    }

    /**
     * Mengecek apakah hasil produksi sudah masuk stok produk.
     */
    public function isProductStockAdded(): bool
    {
        return !is_null($this->product_stock_added_at);
    }
}