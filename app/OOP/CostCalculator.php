<?php

namespace App\OOP;

class CostCalculator
{
    public function calculateTotal(array $costs): float
    {
        $total = 0;

        foreach ($costs as $cost) {
            $total += $cost->calculateCost();
        }

        return $total;
    }
}
