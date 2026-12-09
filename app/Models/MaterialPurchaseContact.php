<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaterialPurchaseContact extends Model
{
    /**
     * Kolom yang dapat diisi melalui create() dan update().
     */
    protected $fillable = [
        'name',
        'whatsapp_number',
        'contact_type',
        'is_active',
    ];

    /**
     * Konversi tipe data atribut.
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relasi dengan pengajuan pembelian bahan baku.
     */
    public function purchaseRequests(): HasMany
    {
        return $this->hasMany(
            MaterialPurchaseRequest::class,
            'material_purchase_contact_id'
        );
    }

    /**
     * Relasi dengan instruksi produksi.
     */
    public function productionPlans(): HasMany
    {
        return $this->hasMany(
            ProductionPlan::class,
            'material_purchase_contact_id'
        );
    }

    /**
     * Mengambil nama jenis petugas.
     */
    public function getContactTypeLabelAttribute(): string
    {
        return match ($this->contact_type) {
            'bahan_baku' => 'Petugas Pembeli Bahan Baku',
            'produksi' => 'Petugas Produksi',
            default => 'Tidak diketahui',
        };
    }

    /**
     * Scope untuk mengambil kontak petugas bahan baku.
     */
    public function scopeBahanBaku($query)
    {
        return $query->where('contact_type', 'bahan_baku');
    }

    /**
     * Scope untuk mengambil kontak petugas produksi.
     */
    public function scopeProduksi($query)
    {
        return $query->where('contact_type', 'produksi');
    }

    /**
     * Scope untuk mengambil kontak yang aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }
}
