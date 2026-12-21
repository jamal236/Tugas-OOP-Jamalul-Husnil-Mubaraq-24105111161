<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Maintenance extends Model
{
    protected $fillable = [
        'maintenance_code',
        'vehicle_id',
        'maintenance_type',
        'description',
        'scheduled_date',
        'completed_date',
        'odometer',
        'workshop',
        'cost',
        'status',
        'notes',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'completed_date' => 'date',
        'cost' => 'decimal:2',
        'odometer' => 'integer',
    ];

    /**
     * Relasi: satu data perawatan dimiliki oleh satu kendaraan.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Memeriksa apakah perawatan sudah selesai.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'Selesai';
    }
}
