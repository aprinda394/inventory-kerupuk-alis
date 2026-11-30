<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QualityControl extends Model
{
    use HasFactory;

    protected $table = 'quality_controls';

    /**
     * Konstanta status pemeriksaan QC.
     */
    public const STATUS_SESUAI = 'sesuai';

    public const STATUS_SEBAGIAN_SESUAI = 'sebagian_sesuai';

    public const STATUS_TIDAK_SESUAI = 'tidak_sesuai';

    /**
     * Daftar status QC yang diperbolehkan.
     */
    public const STATUSES = [
        self::STATUS_SESUAI,
        self::STATUS_SEBAGIAN_SESUAI,
        self::STATUS_TIDAK_SESUAI,
    ];

    /**
     * Kolom yang dapat diisi melalui create() dan update().
     */
    protected $fillable = [
        'production_plan_id',
        'user_id',
        'status',
        'passed_quantity',
        'failed_quantity',
        'notes',
        'inspected_at',
    ];

    /**
     * Konversi tipe data atribut.
     */
    protected $casts = [
        'passed_quantity' => 'decimal:2',
        'failed_quantity' => 'decimal:2',
        'inspected_at' => 'datetime',
    ];

    /**
     * Relasi QC dengan satu rencana produksi.
     */
    public function productionPlan(): BelongsTo
    {
        return $this->belongsTo(ProductionPlan::class);
    }

    /**
     * Relasi QC dengan Admin yang melakukan pemeriksaan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mengubah kode status QC menjadi tulisan yang mudah dibaca.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_SESUAI => 'Sesuai',
            self::STATUS_SEBAGIAN_SESUAI => 'Sebagian Sesuai',
            self::STATUS_TIDAK_SESUAI => 'Tidak Sesuai',
            default => ucfirst($this->status ?? ''),
        };
    }

    /**
     * Scope untuk memfilter berdasarkan status QC.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
