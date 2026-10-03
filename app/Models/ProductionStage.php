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

    /**
     * Tahapan merupakan bagian dari satu produksi.
     */
    public function productionPlan()
    {
        return $this->belongsTo(
            ProductionPlan::class
        );
    }

    /**
     * Urutan tahapan produksi.
     */
    public function getStageOrderAttribute(): int
    {
        return match ($this->stage) {
            'adonan' => 1,
            'pencetakan' => 2,
            'penjemuran' => 3,
            'penggorengan' => 4,
            'pengemasan' => 5,
            default => 0,
        };
    }

    /**
     * Nama tahapan dalam Bahasa Indonesia.
     */
    public function getStageLabelAttribute(): string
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

    /**
     * Nama status dalam Bahasa Indonesia.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'not_started' => 'Belum Dimulai',
            'in_progress' => 'Sedang Berjalan',
            'completed' => 'Selesai',
            default => ucfirst($this->status),
        };
    }
}