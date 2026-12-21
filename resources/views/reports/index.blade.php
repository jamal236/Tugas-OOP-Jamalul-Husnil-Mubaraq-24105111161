@extends('layouts.app')

@section('title', 'Laporan')

@section('content')


{{-- KOP LAPORAN KHUSUS CETAK --}}
<div class="report-print-header">
    <div class="report-print-brand">
        <div class="report-print-logo">V</div>

        <div>
            <h2>VeloTrack</h2>
            <p>Vehicle Management System</p>
        </div>
    </div>

    <div class="report-print-information">
        <h1>LAPORAN MANAJEMEN KENDARAAN</h1>
        <p>
            Periode:
            {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
            -
            {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
        </p>
        <p>
            Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}
        </p>
    </div>
</div>



<div class="page-header report-page-header">
    <div>
        <h1>Laporan</h1>
        <p>Ringkasan data kendaraan, perawatan, dan biaya operasional.</p>
    </div>

    <button type="button"
            class="report-print-button"
            onclick="window.print()">
        Cetak Laporan
    </button>
</div>


{{-- Filter Periode --}}
<div class="vehicle-form-card report-filter-card">
    <form action="{{ route('reports.index') }}" method="GET">
        <div class="report-filter-grid">

            <div class="form-group">
                <label for="start_date">Tanggal Mulai</label>
                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ $startDate }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="end_date">Tanggal Akhir</label>
                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ $endDate }}"
                    required
                >
            </div>

            <div class="report-filter-actions">
                <button type="submit" class="vehicle-primary-button">
                    Tampilkan Laporan
                </button>

                <a href="{{ route('reports.index') }}" class="vehicle-reset-button">
                    Reset
                </a>
            </div>

        </div>
    </form>
</div>

{{-- Ringkasan Kendaraan --}}
<div class="report-section">
    <div class="report-section-heading">
        <div>
            <h2>Ringkasan Kendaraan</h2>
            <p>Statistik seluruh kendaraan yang terdaftar.</p>
        </div>
    </div>

    <div class="report-summary-grid">

        <div class="report-summary-card">
            <span class="report-card-label">Total Kendaraan</span>
            <h3>{{ $totalVehicles }}</h3>
            <span class="report-card-description">Kendaraan terdaftar</span>
        </div>

        <div class="report-summary-card">
            <span class="report-card-label">Tersedia</span>
            <h3>{{ $vehicleStatusCounts['Tersedia'] }}</h3>
            <span class="report-card-description">Siap digunakan</span>
        </div>

        <div class="report-summary-card">
            <span class="report-card-label">Digunakan</span>
            <h3>{{ $vehicleStatusCounts['Digunakan'] }}</h3>
            <span class="report-card-description">Sedang beroperasi</span>
        </div>

        <div class="report-summary-card">
            <span class="report-card-label">Perawatan</span>
            <h3>{{ $vehicleStatusCounts['Perawatan'] }}</h3>
            <span class="report-card-description">Dalam perawatan</span>
        </div>

    </div>
</div>

{{-- Ringkasan Keuangan --}}
<div class="report-section">
    <div class="report-section-heading">
        <div>
            <h2>Ringkasan Keuangan</h2>
            <p>Total pengeluaran berdasarkan periode yang dipilih.</p>
        </div>
    </div>

    <div class="report-summary-grid report-finance-grid">

        <div class="report-summary-card">
            <span class="report-card-label">Biaya Perawatan</span>
            <h3>Rp {{ number_format($totalMaintenanceCost, 0, ',', '.') }}</h3>
            <span class="report-card-description">Perawatan selesai</span>
        </div>

        <div class="report-summary-card">
            <span class="report-card-label">Biaya Operasional</span>
            <h3>Rp {{ number_format($totalOperationalExpense, 0, ',', '.') }}</h3>
            <span class="report-card-description">Pengeluaran operasional</span>
        </div>

        <div class="report-summary-card report-total-card">
            <span class="report-card-label">Total Pengeluaran</span>
            <h3>Rp {{ number_format($totalCost, 0, ',', '.') }}</h3>
            <span class="report-card-description">Gabungan seluruh biaya</span>
        </div>

    </div>
</div>

{{-- Tabel Perawatan --}}
<div class="report-section">
    <div class="report-section-heading">
        <div>
            <h2>Laporan Perawatan</h2>
            <p>Daftar perawatan kendaraan sesuai periode.</p>
        </div>
    </div>

    <div class="vehicle-table-card">
        <div class="vehicle-table-wrapper">
            <table class="vehicle-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Kendaraan</th>
                        <th>Jenis Perawatan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Biaya</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($maintenances as $maintenance)
                        <tr>
                            <td>{{ $maintenance->maintenance_code }}</td>
                            <td>
                                {{ $maintenance->vehicle?->brand }}
                                {{ $maintenance->vehicle?->model }}
                            </td>
                            <td>{{ $maintenance->maintenance_type }}</td>
                            <td>{{ $maintenance->scheduled_date?->format('d/m/Y') }}</td>
                            <td>{{ $maintenance->status }}</td>
                            <td>Rp {{ number_format($maintenance->cost, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="vehicle-empty-state">
                                Tidak ada data perawatan pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Tabel Biaya Operasional --}}
<div class="report-section">
    <div class="report-section-heading">
        <div>
            <h2>Laporan Biaya Operasional</h2>
            <p>Daftar pengeluaran operasional sesuai periode.</p>
        </div>
    </div>

    <div class="vehicle-table-card">
        <div class="vehicle-table-wrapper">
            <table class="vehicle-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Kendaraan</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Vendor</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($operationalExpenses as $expense)
                        <tr>
                            <td>{{ $expense->expense_code }}</td>
                            <td>
                                {{ $expense->vehicle?->brand }}
                                {{ $expense->vehicle?->model }}
                            </td>
                            <td>{{ $expense->category }}</td>
                            <td>{{ $expense->expense_date?->format('d/m/Y') }}</td>
                            <td>{{ $expense->vendor ?? '-' }}</td>
                            <td>Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="vehicle-empty-state">
                                Tidak ada biaya operasional pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
