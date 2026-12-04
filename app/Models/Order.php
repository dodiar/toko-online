<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = ['invoice', 'customer_id', 'customer_name', 'customer_phone', 'customer_address', 'district_id', 'subtotal', 'cost', 'shipping', 'tracking_number', 'status', 'ref', 'ref_status'];

    public const STATUSES = [0 => 'Baru', 1 => 'Menunggu verifikasi pembayaran', 2 => 'Diproses', 3 => 'Dikirim', 4 => 'Selesai', 5 => 'Diretur'];

    public function getTotalAttribute(): int
    {
        return $this->subtotal + $this->cost;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status];
    }

    public function getCommissionAttribute(): int
    {
        return min(10000, (int) floor($this->subtotal * 0.1));
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function return(): HasOne
    {
        return $this->hasOne(OrderReturn::class);
    }

    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'ref');
    }
}
