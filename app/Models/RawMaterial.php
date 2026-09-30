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

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class);
    }

    public function materialRequirements()
    {
        return $this->hasMany(MaterialRequirement::class);
    }

    public function isLowStock()
    {
        return $this->stock <= $this->minimum_stock;
    }
}