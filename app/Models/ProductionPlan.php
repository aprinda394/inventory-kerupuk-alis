<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductionPlan extends Model
{
    use HasFactory;

    protected $table = 'production_plans';

    protected $fillable = [
        'product_id',
        'user_id',
        'material_purchase_contact_id',
        'planned_product_name',
        'planned_product_unit',
        'production_code',
        'target_quantity',
        'owner_instruction',
        'whatsapp_sent_at',
        'result_quantity',
        'production_date',
        'status',
        'material_stock_deducted_at',
        'product_stock_added_at',
    ];

    protected $casts = [
        'target_quantity' => 'decimal:2',
        'result_quantity' => 'decimal:2',
        'production_date' => 'date',
        'whatsapp_sent_at' => 'datetime',
        'material_stock_deducted_at' => 'datetime',
        'product_stock_added_at' => 'datetime',
    ];

    /**
     * Produk yang dihasilkan dari produksi.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Owner yang mengirim instruksi atau pengguna terkait produksi.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Petugas produksi yang menerima instruksi.
     */
    public function productionContact(): BelongsTo
    {
        return $this->belongsTo(
            MaterialPurchaseContact::class,
            'material_purchase_contact_id'
        );
    }

    /**
     * Daftar kebutuhan bahan baku produksi.
     */
    public function materialRequirements(): HasMany
    {
        return $this->hasMany(MaterialRequirement::class);
    }

    /**
     * Transaksi penggunaan bahan baku untuk produksi ini.
     */
    public function rawMaterialStockTransactions(): HasMany
    {
        return $this->hasMany(
            StockTransaction::class,
            'production_plan_id'
        );
    }

    /**
     * Riwayat perubahan stok produk dari produksi ini.
     */
    public function productStockTransactions(): HasMany
    {
        return $this->hasMany(ProductStockTransaction::class);
    }

    /**
     * Satu produksi hanya memiliki satu pemeriksaan QC.
     */
    public function qualityControls(): HasOne
    {
        return $this->hasOne(QualityControl::class);
    }

    /**
     * Batch produk jadi yang dihasilkan dari produksi ini.
     */
    public function productBatch(): HasOne
    {
        return $this->hasOne(ProductBatch::class);
    }

    /**
     * Mengecek apakah stok bahan baku sudah dikurangi.
     */
    public function isMaterialStockDeducted(): bool
    {
        return $this->material_stock_deducted_at !== null;
    }

    /**
     * Mengecek apakah stok produk jadi sudah ditambahkan.
     */
    public function isProductStockAdded(): bool
    {
        return $this->product_stock_added_at !== null;
    }
}
