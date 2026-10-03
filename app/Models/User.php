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

    /**
     * Mengecek apakah user adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    /**
     * Produksi yang dibuat/dikelola user.
     */
    public function productionPlans()
    {
        return $this->hasMany(
            ProductionPlan::class
        );
    }

    /**
     * Transaksi bahan baku yang dilakukan user.
     */
    public function stockTransactions()
    {
        return $this->hasMany(
            StockTransaction::class
        );
    }

    /**
     * Transaksi stok produk yang dilakukan user.
     */
    public function productStockTransactions()
    {
        return $this->hasMany(
            ProductStockTransaction::class
        );
    }
}