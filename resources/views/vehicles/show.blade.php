@extends('layouts.app')

@section('title', 'Detail Kendaraan')
@section('page_heading', 'Detail Kendaraan')
@section('page_description', 'Informasi lengkap kendaraan operasional perusahaan.')

@section('content')

<div class="vehicle-page">

    <!-- PAGE HEADER -->
    <div class="vehicle-page-header">
        <div>
            <div class="vehicle-breadcrumb">
                <a href="{{ route('vehicles.index') }}">Data Kendaraan</a>
                <span>/</span>
                <strong>Detail Kendaraan</strong>
            </div>

            <h1>Detail Kendaraan</h1>
            <p>Informasi lengkap kendaraan {{ $vehicle->brand }} {{ $vehicle->model }}.</p>
        </div>

        <div class="vehicle-detail-header-actions">
            <a href="{{ route('vehicles.index') }}" class="vehicle-back-button">
                ← Kembali
            </a>

            <a href="{{ route('vehicles.edit', $vehicle) }}" class="vehicle-add-button">
                Edit Kendaraan
            </a>
        </div>
    </div>

    <!-- VEHICLE PROFILE -->
    <div class="vehicle-detail-profile">

        <div class="vehicle-detail-avatar">
            {{ strtoupper(substr($vehicle->brand, 0, 1)) }}
        </div>

        <div class="vehicle-detail-main">
            <span class="vehicle-detail-label">INFORMASI KENDARAAN</span>

            <h2>{{ $vehicle->brand }} {{ $vehicle->model }}</h2>

            <p>
                {{ $vehicle->vehicle_code }}
                <span>•</span>
                {{ $vehicle->license_plate }}
            </p>
        </div>

        <span class="vehicle-status status-{{ strtolower($vehicle->status) }}">
            <span></span>
            {{ $vehicle->status }}
        </span>

    </div>

    <!-- VEHICLE INFORMATION -->
    <div class="vehicle-detail-grid">

        <!-- IDENTITAS -->
        <section class="vehicle-form-card">

            <div class="vehicle-form-heading">
                <div class="form-heading-icon">01</div>
                <div>
                    <h2>Identitas Kendaraan</h2>
                    <p>Informasi dasar kendaraan.</p>
                </div>
            </div>

            <div class="vehicle-detail-list">

                <div class="vehicle-detail-item">
                    <span>Kode Kendaraan</span>
                    <strong>{{ $vehicle->vehicle_code }}</strong>
                </div>

                <div class="vehicle-detail-item">
                    <span>Merek</span>
                    <strong>{{ $vehicle->brand }}</strong>
                </div>

                <div class="vehicle-detail-item">
                    <span>Model</span>
                    <strong>{{ $vehicle->model }}</strong>
                </div>

                <div class="vehicle-detail-item">
                    <span>Nomor Polisi</span>
                    <strong>{{ $vehicle->license_plate }}</strong>
                </div>

                <div class="vehicle-detail-item">
                    <span>Jenis Kendaraan</span>
                    <strong>{{ $vehicle->vehicle_type }}</strong>
                </div>

                <div class="vehicle-detail-item">
                    <span>Tahun Kendaraan</span>
                    <strong>{{ $vehicle->year }}</strong>
                </div>

            </div>

        </section>

        <!-- SPESIFIKASI -->
        <section class="vehicle-form-card">

            <div class="vehicle-form-heading">
                <div class="form-heading-icon">02</div>
                <div>
                    <h2>Spesifikasi Kendaraan</h2>
                    <p>Detail teknis kendaraan.</p>
                </div>
            </div>

            <div class="vehicle-detail-list">

                <div class="vehicle-detail-item">
                    <span>Warna Kendaraan</span>
                    <strong>{{ $vehicle->color ?: 'Belum diisi' }}</strong>
                </div>

                <div class="vehicle-detail-item">
                    <span>Bahan Bakar</span>
                    <strong>{{ $vehicle->fuel_type ?: 'Belum diisi' }}</strong>
                </div>

                <div class="vehicle-detail-item">
                    <span>Jarak Tempuh</span>
                    <strong>{{ number_format($vehicle->odometer, 0, ',', '.') }} KM</strong>
                </div>

                <div class="vehicle-detail-item">
                    <span>Status Operasional</span>
                    <strong>{{ $vehicle->status }}</strong>
                </div>

                <div class="vehicle-detail-item">
                    <span>Tanggal Ditambahkan</span>
                    <strong>{{ $vehicle->created_at->translatedFormat('d F Y') }}</strong>
                </div>

                <div class="vehicle-detail-item">
                    <span>Terakhir Diperbarui</span>
                    <strong>{{ $vehicle->updated_at->translatedFormat('d F Y') }}</strong>
                </div>

            </div>

        </section>

        <!-- DESCRIPTION -->
        <section class="vehicle-form-card vehicle-description-card">

            <div class="vehicle-form-heading">
                <div class="form-heading-icon">03</div>
                <div>
                    <h2>Keterangan Kendaraan</h2>
                    <p>Catatan tambahan mengenai kendaraan.</p>
                </div>
            </div>

            <p class="vehicle-description-text">
                {{ $vehicle->description ?: 'Belum ada keterangan tambahan untuk kendaraan ini.' }}
            </p>

        </section>

        <!-- PERSON IN CHARGE -->
        <section class="vehicle-form-card vehicle-description-card">

            <div class="vehicle-form-heading">
                <div class="form-heading-icon">04</div>
                <div>
                    <h2>Penanggung Jawab Kendaraan</h2>
                    <p>Informasi pegawai yang bertanggung jawab atas kendaraan ini.</p>
                </div>
            </div>

            @if($vehicle->personInCharge)

                <div class="vehicle-detail-list">

                    <div class="vehicle-detail-item">
                        <span>Kode Pegawai</span>
                        <strong>{{ $vehicle->personInCharge->employee_code }}</strong>
                    </div>

                    <div class="vehicle-detail-item">
                        <span>Nama Pegawai</span>
                        <strong>{{ $vehicle->personInCharge->name }}</strong>
                    </div>

                    <div class="vehicle-detail-item">
                        <span>Jabatan</span>
                        <strong>{{ $vehicle->personInCharge->position }}</strong>
                    </div>

                    <div class="vehicle-detail-item">
                        <span>Departemen</span>
                        <strong>{{ $vehicle->personInCharge->department ?: '-' }}</strong>
                    </div>

                    <div class="vehicle-detail-item">
                        <span>Nomor Telepon</span>
                        <strong>{{ $vehicle->personInCharge->phone }}</strong>
                    </div>

                    <div class="vehicle-detail-item">
                        <span>Status Pegawai</span>
                        <strong>{{ $vehicle->personInCharge->status }}</strong>
                    </div>

                </div>

                <div style="margin-top: 18px;">
                    <a href="{{ route('person-in-charges.show', $vehicle->personInCharge->id) }}"
                       class="vehicle-back-button">
                        Lihat Detail Pegawai
                    </a>
                </div>

            @else

                <p class="vehicle-description-text">
                    Kendaraan ini belum memiliki penanggung jawab.
                </p>

            @endif

        </section>

    </div>

    <!-- DELETE ACTION -->
    <div class="vehicle-detail-footer">

        <div>
            <strong>Ingin menghapus kendaraan ini?</strong>
            <p>Data yang sudah dihapus tidak dapat ditampilkan kembali.</p>
        </div>

        <form
            action="{{ route('vehicles.destroy', $vehicle) }}"
            method="POST"
            onsubmit="return confirm('Apakah kamu yakin ingin menghapus kendaraan ini?')"
        >
            @csrf
            @method('DELETE')

            <button type="submit" class="vehicle-delete-button">
                Hapus Kendaraan
            </button>
        </form>

    </div>

</div>

@endsection
