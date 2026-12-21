@extends('layouts.app')

@section('title', 'Detail Penanggung Jawab')
@section('page_heading', 'Detail Penanggung Jawab')
@section('page_description', 'Informasi lengkap pegawai penanggung jawab kendaraan operasional.')

@section('content')

<div class="person-page">

    {{-- PAGE HEADER --}}
    <div class="person-page-header">
        <div>
            <div class="person-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('person-in-charges.index') }}">Penanggung Jawab</a>
                <span>/</span>
                <strong>Detail Pegawai</strong>
            </div>

            <h1>Detail Penanggung Jawab</h1>
            <p>Informasi lengkap pegawai yang terdaftar dalam sistem.</p>
        </div>

        <a href="{{ route('person-in-charges.edit', $personInCharge->id) }}"
           class="person-add-button">
            Edit Data
        </a>
    </div>

    {{-- EMPLOYEE PROFILE --}}
    <div class="person-table-card person-detail-card">

        <div class="person-detail-header">
            <div class="person-detail-avatar">
                {{ strtoupper(substr($personInCharge->name, 0, 1)) }}
            </div>

            <div class="person-detail-identity">
                <h2>{{ $personInCharge->name }}</h2>
                <p>{{ $personInCharge->position }}</p>

                <span class="person-status {{ $personInCharge->status == 'Aktif' ? 'active' : 'inactive' }}">
                    {{ $personInCharge->status }}
                </span>
            </div>
        </div>

        <div class="person-detail-section">
            <h3>Informasi Pegawai</h3>

            <div class="person-detail-grid">

                <div class="person-detail-item">
                    <span>Kode Pegawai</span>
                    <strong>{{ $personInCharge->employee_code }}</strong>
                </div>

                <div class="person-detail-item">
                    <span>Nama Lengkap</span>
                    <strong>{{ $personInCharge->name }}</strong>
                </div>

                <div class="person-detail-item">
                    <span>Jabatan</span>
                    <strong>{{ $personInCharge->position }}</strong>
                </div>

                <div class="person-detail-item">
                    <span>Departemen</span>
                    <strong>{{ $personInCharge->department ?? '-' }}</strong>
                </div>

                <div class="person-detail-item">
                    <span>Nomor Telepon</span>
                    <strong>{{ $personInCharge->phone }}</strong>
                </div>

                <div class="person-detail-item">
                    <span>Email</span>
                    <strong>{{ $personInCharge->email ?? '-' }}</strong>
                </div>

                <div class="person-detail-item full">
                    <span>Alamat</span>
                    <strong>{{ $personInCharge->address ?? '-' }}</strong>
                </div>

                <div class="person-detail-item full">
                    <span>Catatan</span>
                    <strong>{{ $personInCharge->notes ?? '-' }}</strong>
                </div>

            </div>
        </div>

        {{-- VEHICLE RESPONSIBILITY --}}
        <div class="person-detail-section">
            <h3>Kendaraan yang Menjadi Tanggung Jawab</h3>

            @if($personInCharge->vehicles->count() > 0)

                <div class="person-table-wrapper">
                    <table class="person-table">
                        <thead>
                            <tr>
                                <th>KODE KENDARAAN</th>
                                <th>MEREK DAN MODEL</th>
                                <th>NOMOR POLISI</th>
                                <th>JENIS</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($personInCharge->vehicles as $vehicle)
                                <tr>
                                    <td>
                                        <span class="person-code">
                                            {{ $vehicle->vehicle_code }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $vehicle->brand }} {{ $vehicle->model }}
                                    </td>

                                    <td>{{ $vehicle->license_plate }}</td>
                                    <td>{{ $vehicle->vehicle_type }}</td>
                                    <td>{{ $vehicle->status }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="person-detail-empty">
                    Pegawai ini belum memiliki kendaraan yang ditugaskan.
                </div>

            @endif
        </div>

        {{-- FOOTER --}}
        <div class="person-detail-footer">
            <a href="{{ route('person-in-charges.index') }}"
               class="person-detail-back">
                Kembali ke Daftar
            </a>
        </div>

    </div>

</div>

@endsection
