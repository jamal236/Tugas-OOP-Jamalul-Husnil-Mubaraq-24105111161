<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaintenanceController extends Controller
{
    /**
     * Menampilkan daftar perawatan.
     */
    public function index(Request $request)
    {
        $query = Maintenance::with('vehicle');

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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $maintenances = $query->latest()->paginate(10)->withQueryString();

        return view('maintenances.index', compact('maintenances'));
    }

    /**
     * Menampilkan form tambah perawatan.
     */
    public function create()
    {
        $vehicles = Vehicle::orderBy('brand')
            ->orderBy('model')
            ->get();

        return view('maintenances.create', compact('vehicles'));
    }

    /**
     * Menyimpan data perawatan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'maintenance_code' => [
                'required',
                'string',
                'max:255',
                'unique:maintenances,maintenance_code',
            ],
            'vehicle_id' => [
                'required',
                'exists:vehicles,id',
            ],
            'maintenance_type' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'scheduled_date' => [
                'required',
                'date',
            ],
            'completed_date' => [
                'nullable',
                'date',
                'after_or_equal:scheduled_date',
            ],
            'odometer' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'workshop' => [
                'nullable',
                'string',
                'max:255',
            ],
            'cost' => [
                'required',
                'numeric',
                'min:0',
            ],
            'status' => [
                'required',
                Rule::in(['Dijadwalkan', 'Dalam Proses', 'Selesai', 'Dibatalkan']),
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        Maintenance::create($validated);

        return redirect()->route('maintenances.index')
            ->with('success', 'Jadwal perawatan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail perawatan.
     */
    public function show(Maintenance $maintenance)
    {
        $maintenance->load('vehicle');

        return view('maintenances.show', compact('maintenance'));
    }

    /**
     * Menampilkan form edit perawatan.
     */
    public function edit(Maintenance $maintenance)
    {
        $vehicles = Vehicle::orderBy('brand')
            ->orderBy('model')
            ->get();

        return view('maintenances.edit', compact(
            'maintenance',
            'vehicles'
        ));
    }

    /**
     * Memperbarui data perawatan.
     */
    public function update(Request $request, Maintenance $maintenance)
    {
        $validated = $request->validate([
            'maintenance_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('maintenances', 'maintenance_code')
                    ->ignore($maintenance->id),
            ],
            'vehicle_id' => [
                'required',
                'exists:vehicles,id',
            ],
            'maintenance_type' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'scheduled_date' => [
                'required',
                'date',
            ],
            'completed_date' => [
                'nullable',
                'date',
                'after_or_equal:scheduled_date',
            ],
            'odometer' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'workshop' => [
                'nullable',
                'string',
                'max:255',
            ],
            'cost' => [
                'required',
                'numeric',
                'min:0',
            ],
            'status' => [
                'required',
                Rule::in(['Dijadwalkan', 'Dalam Proses', 'Selesai', 'Dibatalkan']),
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        $maintenance->update($validated);

        return redirect()->route('maintenances.index')
            ->with('success', 'Data perawatan berhasil diperbarui.');
    }

    /**
     * Menghapus data perawatan.
     */
    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();

        return redirect()->route('maintenances.index')
            ->with('success', 'Data perawatan berhasil dihapus.');
    }
}
