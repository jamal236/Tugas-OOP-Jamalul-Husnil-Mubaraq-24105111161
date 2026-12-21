@extends('layouts.app')

@section('title', 'Riwayat Servis')
@section('page_heading', 'Riwayat Servis')
@section('page_description', 'Riwayat seluruh perawatan kendaraan yang telah selesai.')

@section('content')

<div class="service-history-page vehicle-page">

    <!-- PAGE HEADER -->
    <div class="vehicle-page-header">
        <div>
            <div class="vehicle-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <strong>Riwayat Servis</strong>
            </div>

            <h1>Riwayat Servis</h1>
            <p>Kelola dan pantau seluruh riwayat servis kendaraan perusahaan.</p>
        </div>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="vehicle-summary">

        <div class="vehicle-summary-card">
            <div>
                <span>Total Servis</span>
                <h2>{{ $totalServices }}</h2>
                <p>Servis telah selesai</p>
            </div>
            <div class="vehicle-summary-icon blue">▤</div>
        </div>

        <div class="vehicle-summary-card">
            <div>
                <span>Total Biaya Servis</span>
                <h2>Rp {{ number_format((float) $totalCost, 0, ',', '.') }}</h2>
                <p>Akumulasi biaya servis selesai</p>
            </div>
            <div class="vehicle-summary-icon green">Rp</div>
        </div>

    </div>

    <!-- TABLE CARD -->
    <div class="vehicle-table-card">

        <div class="vehicle-table-header">
            <div>
                <h2>Daftar Riwayat Servis</h2>
                <p>Data perawatan kendaraan dengan status selesai.</p>
            </div>
        </div>

        <!-- FILTER -->
        <form action="{{ route('service-histories.index') }}" method="GET" class="vehicle-filter-form">

            <div class="vehicle-search">
                <span>⌕</span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode, kendaraan, atau bengkel..."
                >
            </div>

            <select name="maintenance_type">
                <option value="">Semua Jenis Servis</option>

                @foreach($maintenanceTypes as $type)
                    <option
                        value="{{ $type }}"
                        {{ request('maintenance_type') == $type ? 'selected' : '' }}
                    >
                        {{ $type }}
                    </option>
                @endforeach

            </select>

            <button type="submit" class="vehicle-filter-button">
                Cari
            </button>

            @if(request()->hasAny(['search', 'maintenance_type']))
                <a href="{{ route('service-histories.index') }}" class="vehicle-reset-button">
                    Reset
                </a>
            @endif

        </form>

        <!-- TABLE -->
        <div class="vehicle-table-wrapper">

            <table class="vehicle-table">

                <thead>
                    <tr>
                        <th>KODE SERVIS</th>
                        <th>KENDARAAN</th>
                        <th>JENIS SERVIS</th>
                        <th>TANGGAL SELESAI</th>
                        <th>BENGKEL</th>
                        <th>BIAYA</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($serviceHistories as $history)

                        <tr>

                            <td>
                                <strong>{{ $history->maintenance_code }}</strong>
                            </td>

                            <td>
                                <div>
                                    <strong>
                                        {{ $history->vehicle?->full_name ?? 'Kendaraan dihapus' }}
                                    </strong>

                                    <small style="display:block; color:var(--muted); margin-top:4px;">
                                        {{ $history->vehicle?->license_plate ?? '-' }}
                                    </small>
                                </div>
                            </td>

                            <td>{{ $history->maintenance_type }}</td>

                            <td>
                                {{ $history->completed_date?->format('d M Y') ?? '-' }}
                            </td>

                            <td>{{ $history->workshop ?: '-' }}</td>

                            <td>
                                <strong>
                                    Rp {{ number_format((float) $history->cost, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                <span class="vehicle-status available">
                                    Selesai
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('service-histories.show', $history) }}"
                                    class="vehicle-action-button view"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="vehicle-empty">
                                    <div class="vehicle-empty-icon">▤</div>
                                    <strong>Belum ada riwayat servis</strong>
                                    <p>Riwayat akan muncul setelah perawatan kendaraan selesai.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        @if($serviceHistories->hasPages())
            <div class="vehicle-pagination">
                {{ $serviceHistories->links() }}
            </div>
        @endif

    </div>

    <!-- FOOTER -->
    <footer class="dashboard-footer">
        © {{ date('Y') }} VeloTrack. Vehicle Management System.
    </footer>

</div>

@endsection
