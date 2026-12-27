<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Pharmacy extends Model
{
    protected $table = 'pharmacies';

    protected $fillable = [
        'owner_user_id',
        'name',
        'area',
        'address',
        'phone',
        'verification_status',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(PharmacyInventory::class, 'pharmacy_id');
    }

    public function scopeVerified($query)
    {
        return $query->where('verification_status', 'verified');
    }

    public function scopeInArea($query, ?string $area)
    {
        if (! $area) {
            return $query;
        }

        return $query->where('area', $area);
    }
}
