<?php

namespace App\Http\Controllers;

use App\Models\OperationalExpense;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OperationalExpenseController extends Controller
{
    private array $categories = [
        'BBM',
        'Tol',
        'Parkir',
        'Cuci Kendaraan',
        'Lainnya',
    ];

    public function index(Request $request)
    {
        $query = OperationalExpense::with('vehicle');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('expense_code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('vendor', 'like', "%{$search}%")
                    ->orWhereHas('vehicle', function ($vehicleQuery) use ($search) {
                        $vehicleQuery->where('brand', 'like', "%{$search}%")
                            ->orWhere('model', 'like', "%{$search}%")
                            ->orWhere('license_plate', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        $expenses = $query
            ->latest('expense_date')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalExpenses = OperationalExpense::count();
        $totalAmount = OperationalExpense::sum('amount');
        $monthlyAmount = OperationalExpense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        $vehicles = Vehicle::orderBy('brand')
            ->orderBy('model')
            ->get();

        return view('operational-expenses.index', compact(
            'expenses',
            'totalExpenses',
            'totalAmount',
            'monthlyAmount',
            'vehicles'
        ))->with('categories', $this->categories);
    }

    public function create()
    {
        $vehicles = Vehicle::orderBy('brand')
            ->orderBy('model')
            ->get();

        return view('operational-expenses.create', [
            'vehicles' => $vehicles,
            'categories' => $this->categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_code' => ['required', 'string', 'max:255', 'unique:operational_expenses,expense_code'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'category' => ['required', Rule::in($this->categories)],
            'description' => ['required', 'string', 'max:255'],
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'vendor' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        OperationalExpense::create($validated);

        return redirect()
            ->route('operational-expenses.index')
            ->with('success', 'Biaya operasional berhasil ditambahkan.');
    }

    public function show(OperationalExpense $operationalExpense)
    {
        $operationalExpense->load('vehicle');

        return view('operational-expenses.show', compact('operationalExpense'));
    }

    public function edit(OperationalExpense $operationalExpense)
    {
        $vehicles = Vehicle::orderBy('brand')
            ->orderBy('model')
            ->get();

        return view('operational-expenses.edit', [
            'operationalExpense' => $operationalExpense,
            'vehicles' => $vehicles,
            'categories' => $this->categories,
        ]);
    }

    public function update(Request $request, OperationalExpense $operationalExpense)
    {
        $validated = $request->validate([
            'expense_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('operational_expenses', 'expense_code')->ignore($operationalExpense->id),
            ],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'category' => ['required', Rule::in($this->categories)],
            'description' => ['required', 'string', 'max:255'],
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'vendor' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $operationalExpense->update($validated);

        return redirect()
            ->route('operational-expenses.index')
            ->with('success', 'Biaya operasional berhasil diperbarui.');
    }

    public function destroy(OperationalExpense $operationalExpense)
    {
        $operationalExpense->delete();

        return redirect()
            ->route('operational-expenses.index')
            ->with('success', 'Biaya operasional berhasil dihapus.');
    }
}
