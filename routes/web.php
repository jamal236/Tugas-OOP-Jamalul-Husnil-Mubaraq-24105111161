<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\PersonInChargeController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ServiceHistoryController;
use App\Http\Controllers\OperationalExpenseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;

use App\Models\Vehicle;
use App\Models\Maintenance;
use App\Models\OperationalExpense;

// Halaman utama
Route::view('/', 'welcome')->name('home');

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Route khusus pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {

        $totalVehicles = Vehicle::count();

        $availableVehicles = Vehicle::where('status', 'Tersedia')->count();

        $usedVehicles = Vehicle::where('status', 'Digunakan')->count();

        $maintenanceVehicles = Vehicle::where('status', 'Perawatan')->count();

        // Total biaya perawatan selesai
        $totalMaintenanceCost = Maintenance::where('status', 'Selesai')
            ->sum('cost');


        // Total biaya operasional
        $totalOperationalExpense = OperationalExpense::sum('amount');

        // Total seluruh biaya
        $totalCost = $totalMaintenanceCost + $totalOperationalExpense;

        // Statistik armada
        $vehicleStatusCounts = [
            'Tersedia' => $availableVehicles,
            'Digunakan' => $usedVehicles,
            'Perawatan' => $maintenanceVehicles,
        ];

        // Data perawatan terbaru
        $recentMaintenances = Maintenance::with('vehicle')
            ->latest('scheduled_date')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalVehicles',
            'availableVehicles',
            'usedVehicles',
            'maintenanceVehicles',
            'totalMaintenanceCost',
            'totalOperationalExpense',
            'totalCost',
            'vehicleStatusCounts',
            'recentMaintenances'
        ));

    })->name('dashboard');

    // Manajemen Data Kendaraan
    Route::resource('vehicles', VehicleController::class);

    // Manajemen Penanggung Jawab
    Route::resource('person-in-charges', PersonInChargeController::class);

    // Manajemen Jadwal Perawatan
    Route::resource('maintenances', MaintenanceController::class);

    // Manajemen Riwayat Servis
    Route::get('/service-histories', [ServiceHistoryController::class, 'index'])
        ->name('service-histories.index');

    Route::get('/service-histories/{maintenance}', [ServiceHistoryController::class, 'show'])
        ->name('service-histories.show');

    // Manajemen Biaya Operasional
    Route::resource('operational-expenses', OperationalExpenseController::class);

    // Manajemen Laporan
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

        // Profil Administrator
Route::get('/profile', [ProfileController::class, 'index'])
    ->name('profile.index');

Route::put('/profile', [ProfileController::class, 'update'])
    ->name('profile.update');

    // Ubah Password Administrator
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
    ->name('profile.password.update');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
