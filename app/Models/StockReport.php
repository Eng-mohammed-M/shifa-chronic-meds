<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockReport extends Model
{
    protected $table = 'stock_reports';

    const UPDATED_AT = null;

    protected $fillable = [
        'reporter_id',
        'inventory_id',
        'reason',
        'status',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(PharmacyInventory::class, 'inventory_id');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }
}
