@extends('layouts.app')

@section('content')
<div class="maintenance-page">

    <div class="maintenance-page-header">
        <div>
            <div class="maintenance-breadcrumb">
                <span>Dashboard</span>
                <span>/</span>
                <strong>Jadwal Perawatan</strong>
            </div>

            <h1>Jadwal Perawatan</h1>
            <p>Kelola jadwal servis dan riwayat perawatan kendaraan operasional.</p>
        </div>

        <a href="{{ route('maintenances.create') }}" class="maintenance-add-button">
            <span>+</span>
            Tambah Perawatan
        </a>
    </div>

    @if(session('success'))
        <div class="maintenance-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="maintenance-alert error">
            Terdapat kesalahan pada data yang dimasukkan.
        </div>
    @endif

    <!-- SUMMARY -->
    <div class="maintenance-summary">

        <div class="maintenance-summary-card">
            <div class="maintenance-summary-icon blue">M</div>
            <div>
                <span>Total Perawatan</span>
                <h3>{{ \App\Models\Maintenance::count() }}</h3>
            </div>
        </div>

        <div class="maintenance-summary-card">
            <div class="maintenance-summary-icon orange">J</div>
            <div>
                <span>Dijadwalkan</span>
                <h3>{{ \App\Models\Maintenance::where('status', 'Dijadwalkan')->count() }}</h3>
            </div>
        </div>

        <div class="maintenance-summary-card">
            <div class="maintenance-summary-icon purple">P</div>
            <div>
                <span>Dalam Proses</span>
                <h3>{{ \App\Models\Maintenance::where('status', 'Dalam Proses')->count() }}</h3>
            </div>
        </div>

        <div class="maintenance-summary-card">
            <div class="maintenance-summary-icon green">S</div>
            <div>
                <span>Selesai</span>
                <h3>{{ \App\Models\Maintenance::where('status', 'Selesai')->count() }}</h3>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="maintenance-table-card">

        <div class="maintenance-table-header">
            <div>
                <h2>Daftar Perawatan</h2>
                <p>Informasi jadwal dan aktivitas perawatan kendaraan.</p>
            </div>

            <form action="{{ route('maintenances.index') }}" method="GET" class="maintenance-filter-form">

                <div class="maintenance-search">
                    <span>⌕</span>
                    <input
                        type="text"
                        name="search"
                        placeholder="Cari perawatan..."
                        value="{{ request('search') }}"
                    >
                </div>

                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Dijadwalkan" {{ request('status') == 'Dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
                    <option value="Dalam Proses" {{ request('status') == 'Dalam Proses' ? 'selected' : '' }}>Dalam Proses</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>

                <button type="submit" class="maintenance-search-button">
                    Cari
                </button>

            </form>
        </div>

        <div class="maintenance-table-wrapper">

            <table class="maintenance-table">

                <thead>
                    <tr>
                        <th>KODE PERAWATAN</th>
                        <th>KENDARAAN</th>
                        <th>JENIS PERAWATAN</th>
                        <th>TANGGAL JADWAL</th>
                        <th>BENGKEL</th>
                        <th>BIAYA</th>
                        <th>STATUS</th>
                        <th class="action-column">AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($maintenances as $maintenance)

                        <tr>

                            <td>
                                <span class="maintenance-code">
                                    {{ $maintenance->maintenance_code }}
                                </span>
                            </td>

                            <td>
                                @if($maintenance->vehicle)
                                    <div class="maintenance-vehicle">
                                        <strong>{{ $maintenance->vehicle->full_name }}</strong>
                                        <span>{{ $maintenance->vehicle->license_plate }}</span>
                                    </div>
                                @else
                                    <span class="maintenance-empty-text">
                                        Kendaraan tidak tersedia
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $maintenance->maintenance_type }}
                            </td>

                            <td>
                                {{ $maintenance->scheduled_date->format('d M Y') }}
                            </td>

                            <td>
                                {{ $maintenance->workshop ?? 'Belum ditentukan' }}
                            </td>

                            <td>
                                <strong>
                                    Rp {{ number_format((float) $maintenance->cost, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                <span class="maintenance-status status-{{ \Illuminate\Support\Str::slug($maintenance->status) }}">
                                    <span></span>
                                    {{ $maintenance->status }}
                                </span>
                            </td>

                            <td>
                                <div class="maintenance-actions">

                                    <a href="{{ route('maintenances.show', $maintenance) }}">
                                        Lihat
                                    </a>

                                    <a href="{{ route('maintenances.edit', $maintenance) }}">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('maintenances.destroy', $maintenance) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data perawatan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="maintenance-empty">
                                    <div class="maintenance-empty-icon">M</div>

                                    <h3>Belum Ada Jadwal Perawatan</h3>

                                    <p>
                                        Mulai tambahkan jadwal perawatan untuk memantau
                                        kondisi dan riwayat servis kendaraan.
                                    </p>

                                    <a href="{{ route('maintenances.create') }}" class="maintenance-add-button">
                                        + Tambah Perawatan
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($maintenances->hasPages())
            <div class="maintenance-pagination">
                {{ $maintenances->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
