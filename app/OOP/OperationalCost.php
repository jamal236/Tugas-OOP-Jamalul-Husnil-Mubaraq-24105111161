<?php

namespace App\OOP;

use App\Models\OperationalExpense;

class OperationalCost implements VehicleCost
{
    public function calculateCost(): float
    {
        return (float) OperationalExpense::sum('amount');
    }
}
