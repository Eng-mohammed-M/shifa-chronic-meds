<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PharmacyInventory extends Model
{
    protected $table = 'pharmacy_inventory';

    const CREATED_AT = null;
    const UPDATED_AT = 'last_updated_at';

    protected $fillable = [
        'pharmacy_id',
        'medicine_id',
        'quantity',
        'low_stock_threshold',
        'status',
    ];

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'pharmacy_id');
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'inventory_id');
    }

    public function stockReports(): HasMany
    {
        return $this->hasMany(StockReport::class, 'inventory_id');
    }

    public function syncStatusFromQuantity(): void
    {
        if ($this->quantity <= 0) {
            $this->status = 'out_of_stock';
        } elseif ($this->quantity <= $this->low_stock_threshold) {
            $this->status = 'limited';
        } else {
            $this->status = 'available';
        }
    }

    public function scopeReservable($query)
    {
        return $query->where('quantity', '>', 0)
                     ->whereIn('status', ['available', 'limited']);
    }
}
