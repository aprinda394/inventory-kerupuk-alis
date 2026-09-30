<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionStage extends Model
{
    use HasFactory;

    protected $table = 'production_stages';

    protected $fillable = [
        'production_plan_id',
        'stage',
        'status',
        'start_time',
        'end_time',
        'notes',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function productionPlan()
    {
        return $this->belongsTo(ProductionPlan::class);
    }

    public function getStageLabelAttribute()
    {
        return match ($this->stage) {
            'adonan' => 'Adonan',
            'pencetakan' => 'Pencetakan',
            'penjemuran' => 'Penjemuran',
            'penggorengan' => 'Penggorengan',
            'pengemasan' => 'Pengemasan',
            default => ucfirst($this->stage),
        };
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'not_started' => 'Belum Dimulai',
            'in_progress' => 'Sedang Berjalan',
            'completed' => 'Selesai',
            default => ucfirst($this->status),
        };
    }
}