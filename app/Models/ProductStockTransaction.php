<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductStockTransaction extends Model
{
    use HasFactory;

    protected $table = 'product_stock_transactions';

    protected $fillable = [
        'product_id',
        'production_plan_id',
        'user_id',
        'type',
        'quantity',
        'description',
        'transaction_date',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    /**
     * Transaksi milik satu produk.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Transaksi dapat berasal dari satu produksi.
     */
    public function productionPlan()
    {
        return $this->belongsTo(
            ProductionPlan::class
        );
    }

    /**
     * User yang melakukan transaksi.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}