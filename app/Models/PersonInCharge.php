<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PersonInCharge extends Model
{
    protected $fillable = [
        'employee_code',
        'name',
        'position',
        'department',
        'phone',
        'email',
        'address',
        'status',
        'notes',
    ];

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'Aktif';
    }
}
