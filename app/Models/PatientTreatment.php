<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientTreatment extends Model
{
    protected $table = 'patient_treatments';

    const UPDATED_AT = null;

    protected $fillable = [
        'patient_id',
        'medicine_id',
        'dosage_instructions',
        'daily_units',
        'start_date',
        'estimated_end_date',
        'reminder_enabled',
    ];

    protected $casts = [
        'daily_units' => 'decimal:2',
        'start_date' => 'date',
        'estimated_end_date' => 'date',
        'reminder_enabled' => 'boolean',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function scopeDueForRenewal($query, int $days = 3)
    {
        return $query->where('reminder_enabled', true)
                     ->whereNotNull('estimated_end_date')
                     ->whereDate('estimated_end_date', '<=', now()->addDays($days));
    }
}