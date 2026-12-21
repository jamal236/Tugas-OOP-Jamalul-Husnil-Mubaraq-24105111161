<?php

namespace App\Http\Controllers;

use App\Models\PersonInCharge;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PersonInChargeController extends Controller
{
    // Menampilkan daftar penanggung jawab
    public function index(Request $request)
    {
        $query = PersonInCharge::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $personInCharges = $query->latest()->paginate(10)->withQueryString();

        return view('person-in-charges.index', compact('personInCharges'));
    }

    // Menampilkan formulir tambah data
    public function create()
    {
        return view('person-in-charges.create');
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_code' => ['required', 'string', 'max:255', 'unique:person_in_charges,employee_code'],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', 'unique:person_in_charges,email'],
            'address' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
            'notes' => ['nullable', 'string'],
        ]);

        PersonInCharge::create($validated);

        return redirect()
            ->route('person-in-charges.index')
            ->with('success', 'Data penanggung jawab berhasil ditambahkan.');
    }

    // Menampilkan detail penanggung jawab
    public function show(PersonInCharge $personInCharge)
    {
        $personInCharge->load('vehicles');

        return view('person-in-charges.show', compact('personInCharge'));
    }

    // Menampilkan formulir edit
    public function edit(PersonInCharge $personInCharge)
    {
        return view('person-in-charges.edit', compact('personInCharge'));
    }

    // Memperbarui data
    public function update(Request $request, PersonInCharge $personInCharge)
    {
        $validated = $request->validate([
            'employee_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('person_in_charges', 'employee_code')->ignore($personInCharge->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('person_in_charges', 'email')->ignore($personInCharge->id),
            ],
            'address' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
            'notes' => ['nullable', 'string'],
        ]);

        $personInCharge->update($validated);

        return redirect()
            ->route('person-in-charges.index')
            ->with('success', 'Data penanggung jawab berhasil diperbarui.');
    }

    // Menghapus data
    public function destroy(PersonInCharge $personInCharge)
    {
        $personInCharge->delete();

        return redirect()
            ->route('person-in-charges.index')
            ->with('success', 'Data penanggung jawab berhasil dihapus.');
    }
}
