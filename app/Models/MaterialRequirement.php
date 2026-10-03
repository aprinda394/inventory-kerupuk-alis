<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialRequirement extends Model
{
    use HasFactory;

    protected $table = 'material_requirements';

    protected $fillable = [
        'production_plan_id',
        'raw_material_id',
        'required_quantity',
        'available_stock',
        'shortage',
        'status',
    ];

    protected $casts = [
        'required_quantity' => 'decimal:2',
        'available_stock' => 'decimal:2',
        'shortage' => 'decimal:2',
    ];

    /**
     * Kebutuhan bahan merupakan bagian dari satu produksi.
     */
    public function productionPlan()
    {
        return $this->belongsTo(
            ProductionPlan::class
        );
    }

    /**
     * Kebutuhan menggunakan satu bahan baku.
     */
    public function rawMaterial()
    {
        return $this->belongsTo(
            RawMaterial::class
        );
    }
}