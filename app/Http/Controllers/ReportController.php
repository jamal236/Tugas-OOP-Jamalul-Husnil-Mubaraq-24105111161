<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Maintenance;
use App\Models\OperationalExpense;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input(
            'start_date',
            Carbon::now()->startOfMonth()->format('Y-m-d')
        );

        $endDate = $request->input(
            'end_date',
            Carbon::now()->format('Y-m-d')
        );

        // Laporan kendaraan
        $totalVehicles = Vehicle::count();

        $vehicleStatusCounts = [
            'Tersedia' => Vehicle::where('status', 'Tersedia')->count(),
            'Digunakan' => Vehicle::where('status', 'Digunakan')->count(),
            'Perawatan' => Vehicle::where('status', 'Perawatan')->count(),
        ];

        // Laporan perawatan
$maintenances = Maintenance::with('vehicle')
    ->where(function ($query) use ($startDate, $endDate) {
        $query->where(function ($q) use ($startDate, $endDate) {
            $q->where('status', 'Selesai')
                ->whereDate('completed_date', '>=', $startDate)
                ->whereDate('completed_date', '<=', $endDate);
        })->orWhere(function ($q) use ($startDate, $endDate) {
            $q->where('status', '!=', 'Selesai')
                ->whereDate('scheduled_date', '>=', $startDate)
                ->whereDate('scheduled_date', '<=', $endDate);
        });
    })
    ->latest('scheduled_date')
    ->get();
    
        $totalMaintenanceCost = $maintenances
            ->where('status', 'Selesai')
            ->sum('cost');

        // Laporan biaya operasional
        $operationalExpenses = OperationalExpense::with('vehicle')
            ->whereDate('expense_date', '>=', $startDate)
            ->whereDate('expense_date', '<=', $endDate)
            ->latest('expense_date')
            ->get();

        $totalOperationalExpense = $operationalExpenses->sum('amount');

        // Total keseluruhan
        $totalCost = $totalMaintenanceCost + $totalOperationalExpense;

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'totalVehicles',
            'vehicleStatusCounts',
            'maintenances',
            'totalMaintenanceCost',
            'operationalExpenses',
            'totalOperationalExpense',
            'totalCost'
        ));
    }
}
