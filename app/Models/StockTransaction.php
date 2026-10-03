<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    use HasFactory;

    protected $table = 'stock_transactions';

    protected $fillable = [
        'raw_material_id',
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
     * Transaksi berkaitan dengan satu bahan baku.
     */
    public function rawMaterial()
    {
        return $this->belongsTo(
            RawMaterial::class
        );
    }

    /**
     * Transaksi dilakukan oleh satu user.
     */
    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }
}