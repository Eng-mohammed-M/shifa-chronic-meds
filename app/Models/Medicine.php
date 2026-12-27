<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    protected $table = 'medicines';

    const UPDATED_AT = null;

    protected $fillable = [
        'brand_name',
        'active_ingredient',
        'dosage_form',
        'strength',
        'is_chronic',
        'alternative_group_id',
    ];

    protected $casts = [
        'is_chronic' => 'boolean',
    ];

    public function inventories(): HasMany
    {
        return $this->hasMany(PharmacyInventory::class, 'medicine_id');
    }

    public function treatments(): HasMany
    {
        return $this->hasMany(PatientTreatment::class, 'medicine_id');
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('brand_name', 'like', "%{$term}%")
              ->orWhere('active_ingredient', 'like', "%{$term}%");
        });
    }

    public function scopeChronic($query)
    {
        return $query->where('is_chronic', true);
    }
}
