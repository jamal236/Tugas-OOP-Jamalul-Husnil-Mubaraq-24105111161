@extends('layouts.app')

@section('title', 'Detail Riwayat Servis')
@section('page_heading', 'Detail Riwayat Servis')
@section('page_description', 'Informasi lengkap riwayat servis kendaraan.')

@section('content')

<div class="vehicle-page">

    <!-- PAGE HEADER -->
    <div class="vehicle-page-header">
        <div>
            <div class="vehicle-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('service-histories.index') }}">Riwayat Servis</a>
                <span>/</span>
                <strong>Detail Servis</strong>
            </div>

            <h1>Detail Riwayat Servis</h1>
            <p>Informasi lengkap servis {{ $maintenance->maintenance_code }}.</p>
        </div>

<a href="{{ route('service-histories.index') }}" class="service-history-back-button">
    <span>←</span>
    Kembali
</a>
    </div>

    <!-- SERVICE DETAIL CARD -->
    <div class="vehicle-table-card">

        <!-- HEADER -->
        <div class="vehicle-table-header" style="padding: 28px 30px;">
            <div>
                <span style="font-size: 11px; color: var(--muted); font-weight: 700;">
                    KODE SERVIS
                </span>

                <h2 style="font-size: 25px; margin-top: 8px;">
                    {{ $maintenance->maintenance_code }}
                </h2>

                <p style="margin-top: 6px;">
                    {{ $maintenance->maintenance_type }}
                </p>
            </div>

            <span class="vehicle-status available">
                Selesai
            </span>
        </div>

        <div style="padding: 25px 30px;">

            <!-- VEHICLE AND SERVICE INFORMATION -->
            <div style="
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 20px;
            ">

                <!-- VEHICLE -->
                <div class="vehicle-form-card">
                    <div class="vehicle-form-card-header">
                        <h3>Informasi Kendaraan</h3>
                    </div>

                    <div style="padding: 20px;">

                        <div class="detail-row">
                            <span>Kode Kendaraan</span>
                            <strong>{{ $maintenance->vehicle?->vehicle_code ?? '-' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Nama Kendaraan</span>
                            <strong>{{ $maintenance->vehicle?->full_name ?? 'Kendaraan dihapus' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Nomor Polisi</span>
                            <strong>{{ $maintenance->vehicle?->license_plate ?? '-' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Jenis Kendaraan</span>
                            <strong>{{ $maintenance->vehicle?->vehicle_type ?? '-' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Tahun</span>
                            <strong>{{ $maintenance->vehicle?->year ?? '-' }}</strong>
                        </div>

                    </div>
                </div>

                <!-- SERVICE INFORMATION -->
                <div class="vehicle-form-card">
                    <div class="vehicle-form-card-header">
                        <h3>Informasi Servis</h3>
                    </div>

                    <div style="padding: 20px;">

                        <div class="detail-row">
                            <span>Jenis Servis</span>
                            <strong>{{ $maintenance->maintenance_type }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Tanggal Jadwal</span>
                            <strong>{{ $maintenance->scheduled_date?->format('d F Y') ?? '-' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Tanggal Selesai</span>
                            <strong>{{ $maintenance->completed_date?->format('d F Y') ?? '-' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Odometer</span>
                            <strong>{{ number_format($maintenance->odometer ?? 0, 0, ',', '.') }} KM</strong>
                        </div>

                        <div class="detail-row">
                            <span>Bengkel</span>
                            <strong>{{ $maintenance->workshop ?: '-' }}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Biaya Servis</span>
                            <strong>Rp {{ number_format((float) $maintenance->cost, 0, ',', '.') }}</strong>
                        </div>

                    </div>
                </div>

            </div>

            <!-- DESCRIPTION -->
            <div class="vehicle-form-card" style="margin-top: 22px;">

                <div class="vehicle-form-card-header">
                    <h3>Deskripsi Servis</h3>
                </div>

                <div style="padding: 22px;">
                    <p style="color: var(--text); line-height: 1.8;">
                        {{ $maintenance->description ?: 'Tidak ada deskripsi servis.' }}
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
                        {{ $maintenance->notes ?: 'Tidak ada catatan tambahan.' }}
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
                    {{ $maintenance->created_at?->format('d M Y, H:i') }}
                </p>
            </div>

            <div>
                <small style="color: var(--muted);">Terakhir diperbarui</small>
                <p style="font-size: 12px; font-weight: 600; color: var(--text);">
                    {{ $maintenance->updated_at?->format('d M Y, H:i') }}
                </p>
            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <footer class="dashboard-footer">
        © {{ date('Y') }} VeloTrack. Vehicle Management System.
    </footer>

</div>

@endsection
