<?php

namespace App\OOP;

use App\Models\Maintenance;

class MaintenanceCost implements VehicleCost
{
    public function calculateCost(): float
    {
        return (float) Maintenance::where('status', 'Selesai')
            ->sum('cost');
    }
}
