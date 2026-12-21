@extends('layouts.app')

@section('title', 'Detail Biaya Operasional')
@section('page_heading', 'Detail Biaya Operasional')
@section('page_description', 'Informasi lengkap transaksi pengeluaran kendaraan.')

@section('content')

<div class="operational-expense-page vehicle-page">

    <!-- PAGE HEADER -->
    <div class="vehicle-page-header">
        <div>
            <div class="vehicle-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('operational-expenses.index') }}">Biaya Operasional</a>
                <span>/</span>
                <strong>Detail Transaksi</strong>
            </div>

            <h1>Detail Biaya Operasional</h1>
            <p>Informasi lengkap transaksi {{ $operationalExpense->expense_code }}.</p>
        </div>

<a href="{{ route('operational-expenses.index') }}"
   class="operational-back-button">
    <span>←</span>
    Kembali ke Daftar Biaya
</a>
    </div>

    <!-- DETAIL CARD -->
    <div class="vehicle-table-card">

        <div class="vehicle-table-header" style="padding: 28px 30px;">
            <div>
                <span style="font-size: 11px; color: var(--muted); font-weight: 700;">
                    KODE TRANSAKSI
                </span>

                <h2 style="font-size: 25px; margin-top: 8px;">
                    {{ $operationalExpense->expense_code }}
                </h2>

                <p style="margin-top: 6px;">
                    {{ $operationalExpense->category }}
                </p>
            </div>
        </div>

        <div style="padding: 25px 30px;">

            <div style="
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 20px;
            ">

                <!-- VEHICLE INFORMATION -->
                <div class="vehicle-form-card">
                    <div class="vehicle-form-card-header">
                        <h3>Informasi Kendaraan</h3>
                    </div>

                    <div style="padding: 20px;">

                        <div class="detail-row">
                            <span>Kode Kendaraan</span>
                            <strong>{{ $operationalExpense->vehicle?->vehicle_code ?? '-' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Nama Kendaraan</span>
                            <strong>{{ $operationalExpense->vehicle?->full_name ?? 'Kendaraan dihapus' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Nomor Polisi</span>
                            <strong>{{ $operationalExpense->vehicle?->license_plate ?? '-' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Jenis Kendaraan</span>
                            <strong>{{ $operationalExpense->vehicle?->vehicle_type ?? '-' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Tahun</span>
                            <strong>{{ $operationalExpense->vehicle?->year ?? '-' }}</strong>
                        </div>

                    </div>
                </div>

                <!-- EXPENSE INFORMATION -->
                <div class="vehicle-form-card">
                    <div class="vehicle-form-card-header">
                        <h3>Informasi Pengeluaran</h3>
                    </div>

                    <div style="padding: 20px;">

                        <div class="detail-row">
                            <span>Kategori</span>
                            <strong>{{ $operationalExpense->category }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Tanggal Pengeluaran</span>
                            <strong>{{ $operationalExpense->expense_date?->format('d F Y') ?? '-' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Jumlah Biaya</span>
                            <strong>
                                Rp {{ number_format((float) $operationalExpense->amount, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="detail-row">
                            <span>Penyedia / Tempat</span>
                            <strong>{{ $operationalExpense->vendor ?: '-' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Metode Pembayaran</span>
                            <strong>{{ $operationalExpense->payment_method ?: '-' }}</strong>
                        </div>

                    </div>
                </div>

            </div>

            <!-- DESCRIPTION -->
            <div class="vehicle-form-card" style="margin-top: 22px;">
                <div class="vehicle-form-card-header">
                    <h3>Keterangan Pengeluaran</h3>
                </div>

                <div style="padding: 22px;">
                    <p style="color: var(--text); line-height: 1.8;">
                        {{ $operationalExpense->description ?: 'Tidak ada keterangan.' }}
                    </p>
                </div>
            </div>

            <!-- NOTES -->
            <div class="vehicle-form-card" style="margin-top: 22px;">
                <div class="vehicle-form-card-header">
                    <h3>Catatan Tambahan</h3>
                </div>

                <div style="padding: 22px;">
                    <p style="color: var(--text); line-height: 1.8;">
                        {{ $operationalExpense->notes ?: 'Tidak ada catatan tambahan.' }}
                    </p>
                </div>
            </div>

        </div>

        <!-- FOOTER -->
        <div style="
            padding: 20px 30px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        ">

            <div>
                <small style="color: var(--muted);">Data dibuat pada</small>
                <p style="font-size: 12px; font-weight: 600; color: var(--text);">
                    {{ $operationalExpense->created_at?->format('d M Y, H:i') }}
                </p>
            </div>

            <div>
                <small style="color: var(--muted);">Terakhir diperbarui</small>
                <p style="font-size: 12px; font-weight: 600; color: var(--text);">
                    {{ $operationalExpense->updated_at?->format('d M Y, H:i') }}
                </p>
            </div>

        </div>

    </div>

    <footer class="dashboard-footer">
        © {{ date('Y') }} VeloTrack. Vehicle Management System.
    </footer>

</div>

@endsection
