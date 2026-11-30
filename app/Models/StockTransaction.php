<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockTransaction extends Model
{
    use HasFactory;

    protected $table = 'stock_transactions';

    protected $fillable = [
        'transaction_code',
        'raw_material_id',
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
     * Kode transaksi dibuat otomatis untuk semua transaksi baru.
     */
    protected static function booted(): void
    {
        static::created(function (StockTransaction $transaction) {
            if (!empty($transaction->transaction_code)) {
                return;
            }

            $prefix = $transaction->type === 'in' ? 'BBM' : 'BBK';

            $transaction->transaction_code = $prefix . '-'
                . ($transaction->created_at ?? now())->format('Ymd') . '-'
                . str_pad((string) $transaction->id, 6, '0', STR_PAD_LEFT);

            $transaction->saveQuietly();
        });
    }

    /**
     * Relasi ke bahan baku.
     * Tetap mengambil bahan baku yang sudah dihapus dengan Soft Delete.
     */
    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class)
            ->withTrashed();
    }

    /**
     * Relasi ke pengguna yang mencatat transaksi.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke rencana produksi.
     */
    public function productionPlan(): BelongsTo
    {
        return $this->belongsTo(ProductionPlan::class);
    }

    /**
     * Relasi ke alokasi batch bahan baku.
     */
    public function batchAllocations(): HasMany
    {
        return $this->hasMany(
            RawMaterialBatchAllocation::class,
            'stock_transaction_id'
        );
    }

    /**
     * Catatan kerusakan bahan baku terkait transaksi ini.
     */
    public function damage(): HasOne
    {
        return $this->hasOne(
            RawMaterialBatchDamage::class,
            'stock_transaction_id'
        );
    }
}
