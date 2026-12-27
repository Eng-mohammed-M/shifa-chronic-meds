<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'password_hash',
        'role',
        'status',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function pharmacy(): HasOne
    {
        return $this->hasOne(Pharmacy::class, 'owner_user_id');
    }

    public function treatments(): HasMany
    {
        return $this->hasMany(PatientTreatment::class, 'patient_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'patient_id');
    }

    public function stockReports(): HasMany
    {
        return $this->hasMany(StockReport::class, 'reporter_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
