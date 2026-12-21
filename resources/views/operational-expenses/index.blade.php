@extends('layouts.app')

@section('title', 'Biaya Operasional')
@section('page_heading', 'Biaya Operasional')
@section('page_description', 'Kelola dan pantau seluruh pengeluaran operasional kendaraan.')

@section('content')

<div class="operational-expense-page vehicle-page">

    <!-- PAGE HEADER -->
    <div class="vehicle-page-header">
        <div>
            <div class="vehicle-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <strong>Biaya Operasional</strong>
            </div>

            <h1>Biaya Operasional</h1>
            <p>Kelola seluruh pengeluaran operasional kendaraan perusahaan.</p>
        </div>

<a href="{{ route('operational-expenses.create') }}" class="operational-add-button">
    <span>+</span>
    Tambah Biaya
</a>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="vehicle-summary">

        <div class="vehicle-summary-card">
            <div>
                <span>Total Transaksi</span>
                <h2>{{ number_format($totalExpenses) }}</h2>
                <p>Seluruh transaksi tercatat</p>
            </div>
            <div class="vehicle-summary-icon blue">▤</div>
        </div>

        <div class="vehicle-summary-card">
            <div>
                <span>Total Pengeluaran</span>
                <h2>Rp {{ number_format((float) $totalAmount, 0, ',', '.') }}</h2>
                <p>Akumulasi seluruh biaya</p>
            </div>
            <div class="vehicle-summary-icon green">Rp</div>
        </div>

        <div class="vehicle-summary-card">
            <div>
                <span>Pengeluaran Bulan Ini</span>
                <h2>Rp {{ number_format((float) $monthlyAmount, 0, ',', '.') }}</h2>
                <p>{{ now()->translatedFormat('F Y') }}</p>
            </div>
            <div class="vehicle-summary-icon orange">↗</div>
        </div>

    </div>

    <!-- TABLE CARD -->
    <div class="vehicle-table-card">

        <div class="vehicle-table-header">
            <div>
                <h2>Daftar Biaya Operasional</h2>
                <p>Seluruh transaksi pengeluaran kendaraan.</p>
            </div>
        </div>

        <!-- FILTER -->
        <form action="{{ route('operational-expenses.index') }}"
              method="GET"
              class="vehicle-filter-form">

            <div class="vehicle-search">
                <span>⌕</span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kode, kendaraan, atau keterangan..."
                >
            </div>

            <select name="category">
                <option value="">Semua Kategori</option>

                @foreach($categories as $category)
                    <option value="{{ $category }}"
                        {{ request('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            <select name="vehicle_id">
                <option value="">Semua Kendaraan</option>

                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}"
                        {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                        {{ $vehicle->full_name }} - {{ $vehicle->license_plate }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="vehicle-filter-button">
                Cari
            </button>

            @if(request()->hasAny(['search', 'category', 'vehicle_id']))

<a href="{{ route('operational-expenses.index') }}"
   class="vehicle-reset-button">
    Reset
</a>
            @endif

        </form>

        <!-- TABLE -->
        <div class="vehicle-table-wrapper">

            <table class="vehicle-table">

                <thead>
                    <tr>
                        <th>KODE TRANSAKSI</th>
                        <th>KENDARAAN</th>
                        <th>KATEGORI</th>
                        <th>TANGGAL</th>
                        <th>KETERANGAN</th>
                        <th>JUMLAH BIAYA</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($expenses as $expense)

                        <tr>
                            <td>
                                <strong>{{ $expense->expense_code }}</strong>
                            </td>

                            <td>
                                <div>
                                    <strong>
                                        {{ $expense->vehicle?->full_name ?? 'Kendaraan dihapus' }}
                                    </strong>

                                    <small style="display:block; color:var(--muted); margin-top:4px;">
                                        {{ $expense->vehicle?->license_plate ?? '-' }}
                                    </small>
                                </div>
                            </td>

                            <td>{{ $expense->category }}</td>

                            <td>{{ $expense->expense_date?->format('d M Y') ?? '-' }}</td>

                            <td>{{ $expense->description }}</td>

                            <td>
                                <strong>
                                    Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                <div class="vehicle-action-group">

                                    <a href="{{ route('operational-expenses.show', $expense) }}"
                                       class="vehicle-action-button view">
                                        Detail
                                    </a>

                                    <a href="{{ route('operational-expenses.edit', $expense) }}"
                                       class="vehicle-action-button edit">
                                        Edit
                                    </a>

<form action="{{ route('operational-expenses.destroy', $expense) }}"
      method="POST"
      onsubmit="return confirm('Apakah kamu yakin ingin menghapus transaksi {{ $expense->expense_code }}?')">

    @csrf
    @method('DELETE')

    <button type="submit" class="vehicle-action-button delete">
        Hapus
    </button>

</form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="vehicle-empty">
                                    <div class="vehicle-empty-icon">▤</div>
                                    <strong>Belum ada biaya operasional</strong>
                                    <p>Silakan tambahkan transaksi pengeluaran kendaraan pertama.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        @if($expenses->hasPages())
            <div class="vehicle-pagination">
                {{ $expenses->links() }}
            </div>
        @endif

    </div>

    <footer class="dashboard-footer">
        © {{ date('Y') }} VeloTrack. Vehicle Management System.
    </footer>

</div>

@endsection
