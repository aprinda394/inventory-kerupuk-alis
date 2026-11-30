<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialRequirement extends Model
{
    use HasFactory;

    protected $table = 'material_requirements';

    protected $fillable = [
        'production_plan_id',
        'raw_material_id',
        'required_quantity',
        'unit',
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
     * Relasi ke rencana produksi.
     */
    public function productionPlan(): BelongsTo
    {
        return $this->belongsTo(ProductionPlan::class);
    }

    /**
     * Relasi ke bahan baku.
     * Tetap mengambil bahan baku yang sudah dihapus.
     */
    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class)
            ->withTrashed();
    }
}
