<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use Illuminate\Http\Request;

class ServiceHistoryController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil data perawatan yang sudah selesai
        $query = Maintenance::with('vehicle')
            ->where('status', 'Selesai');

        // Pencarian data
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('maintenance_code', 'like', "%{$search}%")
                    ->orWhere('maintenance_type', 'like', "%{$search}%")
                    ->orWhere('workshop', 'like', "%{$search}%")
                    ->orWhereHas('vehicle', function ($vehicleQuery) use ($search) {
                        $vehicleQuery->where('brand', 'like', "%{$search}%")
                            ->orWhere('model', 'like', "%{$search}%")
                            ->orWhere('license_plate', 'like', "%{$search}%");
                    });
            });
        }

        // Filter jenis perawatan
        if ($request->filled('maintenance_type')) {
            $query->where('maintenance_type', $request->maintenance_type);
        }

        // Ringkasan riwayat servis
        $totalServices = Maintenance::where('status', 'Selesai')->count();

        $totalCost = Maintenance::where('status', 'Selesai')->sum('cost');

        // Daftar jenis perawatan
        $maintenanceTypes = Maintenance::where('status', 'Selesai')
            ->whereNotNull('maintenance_type')
            ->distinct()
            ->orderBy('maintenance_type')
            ->pluck('maintenance_type');

        // Data riwayat dengan pagination
        $serviceHistories = $query
            ->latest('completed_date')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('service-histories.index', compact(
            'serviceHistories',
            'totalServices',
            'totalCost',
            'maintenanceTypes'
        ));
    }

    public function show(Maintenance $maintenance)
    {
        // Hanya menampilkan perawatan yang sudah selesai
        abort_unless($maintenance->status === 'Selesai', 404);

        $maintenance->load('vehicle');

        return view('service-histories.show', compact('maintenance'));
    }
}
