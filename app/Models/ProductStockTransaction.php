<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductStockTransaction extends Model
{
    use HasFactory;

    protected $table = 'product_stock_transactions';

    protected $fillable = [
        'transaction_code',
        'product_id',
        'production_plan_id',
        'user_id',
        'type',
        'quantity',
        'unit',
        'stock_quantity',
        'description',
        'transaction_date',
        'is_cancelled',
        'cancellation_reason',
        'cancelled_at',
        'cancelled_by',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'stock_quantity' => 'decimal:2',
        'transaction_date' => 'date',
        'is_cancelled' => 'boolean',
        'cancelled_at' => 'datetime',
    ];

    /**
     * Awalan keterangan pada pencatatan produk rusak.
     */
    public const DAMAGE_PREFIX = 'Kerusakan Produk Jadi';

    /**
     * Pengiriman (distribusi) yang masih berlaku.
     */
    public function scopeDistribution(Builder $query): Builder
    {
        $table = $query->getModel()->getTable();

        return $query
            ->where($table . '.type', 'out')
            ->where($table . '.is_cancelled', false)
            ->where(function (Builder $q) use ($table) {
                $q->whereNull($table . '.description')
                    ->orWhere(
                        $table . '.description',
                        'not like',
                        self::DAMAGE_PREFIX . '%'
                    );
            });
    }

    /**
     * Kode transaksi dibuat otomatis untuk semua transaksi baru.
     */
    protected static function booted(): void
    {
        static::created(function (ProductStockTransaction $transaction) {
            if (!empty($transaction->transaction_code)) {
                return;
            }

            if ($transaction->type === 'in') {
                $prefix = 'PRM';
            } elseif (
                str_starts_with(
                    (string) $transaction->description,
                    self::DAMAGE_PREFIX
                )
            ) {
                $prefix = 'RSK';
            } else {
                $prefix = 'DIST';
            }

            $transaction->transaction_code = $prefix . '-'
                . ($transaction->created_at ?? now())->format('Ymd') . '-'
                . str_pad((string) $transaction->id, 6, '0', STR_PAD_LEFT);

            $transaction->saveQuietly();
        });
    }

    /**
     * Produk yang memiliki transaksi.
     * Tetap mengambil produk yang sudah dihapus dengan Soft Delete.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)
            ->withTrashed();
    }

    /**
     * Rencana produksi terkait transaksi.
     */
    public function productionPlan(): BelongsTo
    {
        return $this->belongsTo(ProductionPlan::class);
    }

    /**
     * User yang melakukan transaksi.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * User yang membatalkan transaksi.
     */
    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    /**
     * Daftar alokasi batch pada transaksi distribusi.
     */
    public function allocations(): HasMany
    {
        return $this->hasMany(
            ProductBatchAllocation::class,
            'product_stock_transaction_id'
        );
    }
}
