<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaterialPurchaseRequest extends Model
{
    protected $fillable = [
        'request_code',
        'requested_by',
        'reviewed_by',
        'received_by',
        'material_purchase_contact_id',
        'contact_name',
        'whatsapp_number',
        'status',
        'request_notes',
        'review_notes',
        'reviewed_at',
        'whatsapp_sent_at',
        'whatsapp_opened_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'whatsapp_sent_at' => 'datetime',
            'whatsapp_opened_at' => 'datetime',
        ];
    }

    /**
     * User Admin yang membuat pengajuan.
     */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    /**
     * User Owner yang memeriksa pengajuan.
     */
    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * User Admin yang mencatat penerimaan.
     */
    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    /**
     * Kontak petugas pembelian bahan baku.
     */
    public function materialPurchaseContact(): BelongsTo
    {
        return $this->belongsTo(
            MaterialPurchaseContact::class,
            'material_purchase_contact_id'
        );
    }

    /**
     * Daftar bahan baku dalam pengajuan.
     */
    public function items(): HasMany
    {
        return $this->hasMany(
            MaterialPurchaseRequestItem::class,
            'material_purchase_request_id'
        );
    }
}
