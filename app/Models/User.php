<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    // Mengecek akun Admin
    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    // Mengecek akun Owner
    public function isOwner(): bool
    {
        return $this->is_admin === false;
    }

    // Relasi produksi
    public function productionPlans()
    {
        return $this->hasMany(ProductionPlan::class);
    }

    // Relasi transaksi bahan baku
    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class);
    }

    // Relasi transaksi stok produk
    public function productStockTransactions()
    {
        return $this->hasMany(ProductStockTransaction::class);
    }

    // Relasi pengajuan pembelian bahan baku oleh Admin
    public function materialPurchaseRequests()
    {
        return $this->hasMany(
            MaterialPurchaseRequest::class,
            'requested_by'
        );
    }

    // Relasi pengajuan pembelian yang diperiksa Owner
    public function reviewedMaterialPurchaseRequests()
    {
        return $this->hasMany(
            MaterialPurchaseRequest::class,
            'reviewed_by'
        );
    }
}
