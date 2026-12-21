@extends('layouts.app')

@section('title', 'Data Kendaraan')
@section('page_heading', 'Data Kendaraan')
@section('page_description', 'Kelola dan pantau seluruh kendaraan operasional perusahaan.')

@section('content')

<div class="vehicle-page">

    <div class="vehicle-page-header">
        <div>
            <div class="vehicle-breadcrumb">
                <span>Dashboard</span>
                <span>/</span>
                <strong>Data Kendaraan</strong>
            </div>

            <h1>Data Kendaraan</h1>
            <p>Kelola dan pantau seluruh kendaraan operasional perusahaan.</p>
        </div>

        <a href="{{ route('vehicles.create') }}" class="vehicle-add-button">
            <span>+</span>
            Tambah Kendaraan
        </a>
    </div>

    @if(session('success'))
        <div class="vehicle-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="vehicle-alert error">
            Terdapat kesalahan pada data yang dimasukkan.
        </div>
    @endif

    <!-- SUMMARY -->
    <div class="vehicle-summary">

        <div class="vehicle-summary-card">
            <div class="summary-icon blue">V</div>
            <div>
                <span>Total Kendaraan</span>
                <h3>{{ $vehicles->total() }}</h3>
            </div>
        </div>

        <div class="vehicle-summary-card">
            <div class="summary-icon green">A</div>
            <div>
                <span>Kendaraan Tersedia</span>
                <h3>{{ \App\Models\Vehicle::where('status', 'Tersedia')->count() }}</h3>
            </div>
        </div>

        <div class="vehicle-summary-card">
            <div class="summary-icon orange">U</div>
            <div>
                <span>Sedang Digunakan</span>
                <h3>{{ \App\Models\Vehicle::where('status', 'Digunakan')->count() }}</h3>
            </div>
        </div>

        <div class="vehicle-summary-card">
            <div class="summary-icon red">P</div>
            <div>
                <span>Dalam Perawatan</span>
                <h3>{{ \App\Models\Vehicle::where('status', 'Perawatan')->count() }}</h3>
            </div>
        </div>

    </div>

    <!-- TABLE CARD -->
    <div class="vehicle-table-card">

        <div class="vehicle-table-header">
            <div>
                <h2>Daftar Armada</h2>
                <p>Informasi seluruh kendaraan yang terdaftar.</p>
            </div>

            <form action="{{ route('vehicles.index') }}" method="GET" class="vehicle-filter-form">

                <div class="vehicle-search">
                    <span>⌕</span>
                    <input
                        type="text"
                        name="search"
                        placeholder="Cari kendaraan..."
                        value="{{ request('search') }}"
                    >
                </div>

                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Tersedia" {{ request('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Digunakan" {{ request('status') == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                    <option value="Perawatan" {{ request('status') == 'Perawatan' ? 'selected' : '' }}>Perawatan</option>
                </select>

                <select name="vehicle_type" onchange="this.form.submit()">
                    <option value="">Semua Jenis</option>
                    <option value="Mobil" {{ request('vehicle_type') == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                    <option value="Motor" {{ request('vehicle_type') == 'Motor' ? 'selected' : '' }}>Motor</option>
                </select>

                <button type="submit" class="vehicle-search-button">Cari</button>
            </form>
        </div>

        <!-- VEHICLE TABLE -->
        <div class="vehicle-table-wrapper">

            <table class="vehicle-table">

                <thead>
                    <tr>
                        <th>KENDARAAN</th>
                        <th>KODE UNIT</th>
                        <th>NOMOR POLISI</th>
                        <th>JENIS</th>
                        <th>PENANGGUNG JAWAB</th>
                        <th>TAHUN</th>
                        <th>STATUS</th>
                        <th class="action-column">AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($vehicles as $vehicle)

                        <tr>

                            <td>
                                <div class="vehicle-name">
                                    <div class="vehicle-avatar">
                                        {{ strtoupper(substr($vehicle->brand, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $vehicle->full_name }}</strong>
                                        <span>{{ $vehicle->color ?? 'Warna belum diisi' }}</span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="vehicle-code">
                                    {{ $vehicle->vehicle_code }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $vehicle->license_plate }}</strong>
                            </td>

                            <td>{{ $vehicle->vehicle_type }}</td>

                            <!-- PERSON IN CHARGE -->
                            <td>
                                @if($vehicle->personInCharge)
                                    <div class="vehicle-person-identity">
                                        <strong>{{ $vehicle->personInCharge->name }}</strong>
                                        <span>{{ $vehicle->personInCharge->employee_code }}</span>
                                    </div>
                                @else
                                    <span class="vehicle-person-empty">
                                        Belum ditentukan
                                    </span>
                                @endif
                            </td>

                            <td>{{ $vehicle->year }}</td>

                            <td>
                                <span class="vehicle-status status-{{ strtolower($vehicle->status) }}">
                                    <span></span>
                                    {{ $vehicle->status }}
                                </span>
                            </td>

                            <td>
                                <div class="vehicle-actions">

                                    <a href="{{ route('vehicles.show', $vehicle) }}" title="Detail">Lihat</a>

                                    <a href="{{ route('vehicles.edit', $vehicle) }}" title="Edit">Edit</a>

                                    <form
                                        action="{{ route('vehicles.destroy', $vehicle) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus">Hapus</button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="vehicle-empty">
                                    <div class="empty-icon">V</div>
                                    <h3>Belum Ada Data Kendaraan</h3>
                                    <p>Mulai tambahkan kendaraan operasional untuk mengelola armada perusahaan.</p>

                                    <a href="{{ route('vehicles.create') }}" class="vehicle-add-button">
                                        + Tambah Kendaraan
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($vehicles->hasPages())
            <div class="vehicle-pagination">
                {{ $vehicles->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
