@extends('layouts.app')

@section('title', 'Detail Perawatan')
@section('page_heading', 'Detail Perawatan')
@section('page_description', 'Informasi lengkap jadwal dan riwayat perawatan kendaraan.')

@section('content')

<div class="maintenance-page">

    <div class="maintenance-page-header">
        <div>
            <div class="maintenance-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('maintenances.index') }}">Jadwal Perawatan</a>
                <span>/</span>
                <strong>Detail Perawatan</strong>
            </div>

            <h1>Detail Perawatan</h1>
            <p>Informasi lengkap {{ $maintenance->maintenance_code }}.</p>
        </div>

        <a href="{{ route('maintenances.index') }}" class="maintenance-back-button">
            Kembali
        </a>
    </div>

    <!-- DETAIL HEADER -->
    <div class="maintenance-detail-card">

        <div class="maintenance-detail-header">

            <div>
                <span class="maintenance-detail-label">KODE PERAWATAN</span>
                <h2>{{ $maintenance->maintenance_code }}</h2>
                <p>{{ $maintenance->maintenance_type }}</p>
            </div>

            <span class="maintenance-status status-{{ \Illuminate\Support\Str::slug($maintenance->status) }}">
                <span></span>
                {{ $maintenance->status }}
            </span>

        </div>

        <div class="maintenance-detail-grid">

            <!-- KENDARAAN -->
            <div class="maintenance-detail-section">
                <div class="maintenance-detail-section-title">
                    <span>01</span>
                    Informasi Kendaraan
                </div>

                @if($maintenance->vehicle)

                    <div class="maintenance-detail-item">
                        <span>Kode Kendaraan</span>
                        <strong>{{ $maintenance->vehicle->vehicle_code }}</strong>
                    </div>

                    <div class="maintenance-detail-item">
                        <span>Nama Kendaraan</span>
                        <strong>{{ $maintenance->vehicle->full_name }}</strong>
                    </div>

                    <div class="maintenance-detail-item">
                        <span>Nomor Polisi</span>
                        <strong>{{ $maintenance->vehicle->license_plate }}</strong>
                    </div>

                    <div class="maintenance-detail-item">
                        <span>Jenis Kendaraan</span>
                        <strong>{{ $maintenance->vehicle->vehicle_type }}</strong>
                    </div>

                    <div class="maintenance-detail-item">
                        <span>Tahun</span>
                        <strong>{{ $maintenance->vehicle->year }}</strong>
                    </div>

                @else

                    <p class="maintenance-detail-empty">
                        Data kendaraan sudah tidak tersedia.
                    </p>

                @endif

            </div>

            <!-- JADWAL -->
            <div class="maintenance-detail-section">
                <div class="maintenance-detail-section-title">
                    <span>02</span>
                    Informasi Jadwal
                </div>

                <div class="maintenance-detail-item">
                    <span>Tanggal Jadwal</span>
                    <strong>{{ $maintenance->scheduled_date->format('d F Y') }}</strong>
                </div>

                <div class="maintenance-detail-item">
                    <span>Tanggal Selesai</span>
                    <strong>
                        {{ $maintenance->completed_date?->format('d F Y') ?? 'Belum selesai' }}
                    </strong>
                </div>

                <div class="maintenance-detail-item">
                    <span>Odometer</span>
                    <strong>
                        {{ $maintenance->odometer !== null ? number_format($maintenance->odometer, 0, ',', '.') . ' KM' : 'Belum diisi' }}
                    </strong>
                </div>

                <div class="maintenance-detail-item">
                    <span>Bengkel</span>
                    <strong>{{ $maintenance->workshop ?? 'Belum ditentukan' }}</strong>
                </div>

                <div class="maintenance-detail-item">
                    <span>Biaya Perawatan</span>
                    <strong>Rp {{ number_format((float) $maintenance->cost, 0, ',', '.') }}</strong>
                </div>

            </div>

            <!-- DESKRIPSI -->
            <div class="maintenance-detail-section full-width">
                <div class="maintenance-detail-section-title">
                    <span>03</span>
                    Deskripsi Perawatan
                </div>

                <p class="maintenance-detail-description">
                    {{ $maintenance->description ?? 'Tidak ada deskripsi perawatan.' }}
                </p>
            </div>

            <!-- CATATAN -->
            <div class="maintenance-detail-section full-width">
                <div class="maintenance-detail-section-title">
                    <span>04</span>
                    Catatan Tambahan
                </div>

                <p class="maintenance-detail-description">
                    {{ $maintenance->notes ?? 'Tidak ada catatan tambahan.' }}
                </p>
            </div>

        </div>

        <div class="maintenance-detail-footer">

            <div>
                <span>Dibuat pada</span>
                <strong>{{ $maintenance->created_at->format('d M Y, H:i') }}</strong>
            </div>

            <div>
                <span>Terakhir diperbarui</span>
                <strong>{{ $maintenance->updated_at->format('d M Y, H:i') }}</strong>
            </div>

            <div class="maintenance-detail-actions">
                <a
                    href="{{ route('maintenances.edit', $maintenance) }}"
                    class="maintenance-submit-button"
                >
                    Edit Perawatan
                </a>
            </div>

        </div>

    </div>

</div>

@endsection
