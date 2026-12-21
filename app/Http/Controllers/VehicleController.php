<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\PersonInCharge;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    // Menampilkan seluruh data kendaraan
    public function index(Request $request)
    {
        $query = Vehicle::with('personInCharge');

        // Pencarian kendaraan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('vehicle_code', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('license_plate', 'like', "%{$search}%");
            });
        }

        // Filter status kendaraan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter jenis kendaraan
        if ($request->filled('vehicle_type')) {
            $query->where('vehicle_type', $request->vehicle_type);
        }

        $vehicles = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('vehicles.index', compact('vehicles'));
    }

    // Menampilkan halaman tambah kendaraan
    public function create()
    {
        $personInCharges = PersonInCharge::where('status', 'Aktif')
            ->orderBy('name')
            ->get();

        return view('vehicles.create', compact('personInCharges'));
    }

    // Menyimpan kendaraan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_code' => [
                'required', 'string', 'max:255',
                'unique:vehicles,vehicle_code'
            ],
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => [
                'required', 'integer', 'min:1900',
                'max:' . date('Y')
            ],
            'license_plate' => [
                'required', 'string', 'max:255',
                'unique:vehicles,license_plate'
            ],
            'vehicle_type' => [
                'required', Rule::in(['Mobil', 'Motor'])
            ],
            'color' => ['nullable', 'string', 'max:255'],
            'fuel_type' => ['nullable', 'string', 'max:255'],
            'odometer' => ['required', 'integer', 'min:0'],
            'status' => [
                'required',
                Rule::in(['Tersedia', 'Digunakan', 'Perawatan'])
            ],
            'person_in_charge_id' => [
                'nullable',
                'exists:person_in_charges,id'
            ],
            'description' => ['nullable', 'string'],
        ]);

        Vehicle::create($validated);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    // Menampilkan detail kendaraan
    public function show(Vehicle $vehicle)
    {
        $vehicle->load('personInCharge');

        return view('vehicles.show', compact('vehicle'));
    }

    // Menampilkan halaman edit
    public function edit(Vehicle $vehicle)
    {
        $personInCharges = PersonInCharge::where('status', 'Aktif')
            ->orWhere('id', $vehicle->person_in_charge_id)
            ->orderBy('name')
            ->get();

        return view('vehicles.edit', compact(
            'vehicle',
            'personInCharges'
        ));
    }

    // Memperbarui data kendaraan
    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'vehicle_code' => [
                'required', 'string', 'max:255',
                Rule::unique('vehicles', 'vehicle_code')
                    ->ignore($vehicle->id),
            ],
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => [
                'required', 'integer', 'min:1900',
                'max:' . date('Y')
            ],
            'license_plate' => [
                'required', 'string', 'max:255',
                Rule::unique('vehicles', 'license_plate')
                    ->ignore($vehicle->id),
            ],
            'vehicle_type' => [
                'required', Rule::in(['Mobil', 'Motor'])
            ],
            'color' => ['nullable', 'string', 'max:255'],
            'fuel_type' => ['nullable', 'string', 'max:255'],
            'odometer' => ['required', 'integer', 'min:0'],
            'status' => [
                'required',
                Rule::in(['Tersedia', 'Digunakan', 'Perawatan'])
            ],
            'person_in_charge_id' => [
                'nullable',
                'exists:person_in_charges,id'
            ],
            'description' => ['nullable', 'string'],
        ]);

        $vehicle->update($validated);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    // Menghapus kendaraan
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }
}
