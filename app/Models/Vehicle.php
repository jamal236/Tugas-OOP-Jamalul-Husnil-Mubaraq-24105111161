<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'vehicle_code',
        'brand',
        'model',
        'year',
        'license_plate',
        'vehicle_type',
        'color',
        'fuel_type',
        'odometer',
        'status',
        'description',
        'person_in_charge_id',
    ];

    protected $casts = [
        'year' => 'integer',
        'odometer' => 'integer',
    ];

    public function getFullNameAttribute(): string
    {
        return $this->brand . ' ' . $this->model;
    }

    public function isAvailable(): bool
    {
        return $this->status === 'Tersedia';
    }

    public function personInCharge(): BelongsTo
    {
        return $this->belongsTo(PersonInCharge::class);
    }

    /**
     * Satu kendaraan memiliki banyak riwayat perawatan.
     */
public function operationalExpenses(): HasMany
{
    return $this->hasMany(OperationalExpense::class);
}
}
