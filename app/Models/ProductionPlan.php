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
        'production_code',
        'target_quantity',
        'production_date',
        'status',
    ];

    protected $casts = [
        'target_quantity' => 'decimal:2',
        'production_date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function materialRequirements()
    {
        return $this->hasMany(MaterialRequirement::class);
    }

    public function productionStages()
    {
        return $this->hasMany(ProductionStage::class);
    }
}