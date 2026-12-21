@extends('layouts.app')

@section('title', 'Penanggung Jawab')

@section('page_heading', 'Penanggung Jawab')

@section('page_description', 'Kelola data pegawai yang bertanggung jawab atas kendaraan operasional.')

@section('content')

<div class="person-page">

    {{-- PAGE HEADER --}}
    <div class="person-page-header">

        <div>
            <div class="person-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <strong>Penanggung Jawab</strong>
            </div>

            <h1>Data Penanggung Jawab</h1>
            <p>Kelola dan pantau seluruh pegawai penanggung jawab kendaraan operasional.</p>
        </div>

        <a href="{{ route('person-in-charges.create') }}" class="person-add-button">
            <span>+</span>
            Tambah Penanggung Jawab
        </a>

    </div>

    {{-- NOTIFICATION --}}
    @if(session('success'))
        <div class="person-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="person-alert error">
            Terdapat kesalahan pada data yang dimasukkan.
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

{{-- SUMMARY CARDS --}}
<div class="person-summary">

    <div class="person-summary-card">
        <div class="person-summary-icon blue">P</div>
        <div>
            <span>Total Penanggung Jawab</span>
            <h3>{{ $personInCharges->total() }}</h3>
        </div>
    </div>

    <div class="person-summary-card">
        <div class="person-summary-icon green">A</div>
        <div>
            <span>Pegawai Aktif</span>
            <h3>{{ \App\Models\PersonInCharge::where('status', 'Aktif')->count() }}</h3>
        </div>
    </div>

    <div class="person-summary-card">
        <div class="person-summary-icon orange">N</div>
        <div>
            <span>Pegawai Tidak Aktif</span>
            <h3>{{ \App\Models\PersonInCharge::where('status', 'Tidak Aktif')->count() }}</h3>
        </div>
    </div>

</div>

    {{-- TABLE CARD --}}
    <div class="person-table-card">

        <div class="person-table-header">

            <div>
                <h2>Daftar Penanggung Jawab</h2>
                <p>Informasi seluruh pegawai yang terdaftar dalam sistem.</p>
            </div>

            {{-- SEARCH & FILTER --}}
            <form action="{{ route('person-in-charges.index') }}"
                  method="GET"
                  class="person-filter-form">

                <div class="person-search">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari pegawai..."
                        value="{{ request('search') }}"
                    >
                </div>

                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>

                <button type="submit" class="person-filter-button">
                    Cari
                </button>

                <a href="{{ route('person-in-charges.index') }}"
                   class="person-reset-button">
                    Reset
                </a>

            </form>

        </div>

        {{-- TABLE --}}
        <div class="person-table-wrapper">

            <table class="person-table">

                <thead>
                    <tr>
                        <th>PEGAWAI</th>
                        <th>KODE PEGAWAI</th>
                        <th>JABATAN</th>
                        <th>DEPARTEMEN</th>
                        <th>TELEPON</th>
                        <th>STATUS</th>
                        <th class="action-column">AKSI</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($personInCharges as $person)

                        <tr>

                            <td>
                                <div class="person-identity">

                                    <div class="person-avatar">
                                        {{ strtoupper(substr($person->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $person->name }}</strong>
                                        <span>{{ $person->email ?? 'Email belum tersedia' }}</span>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <span class="person-code">
                                    {{ $person->employee_code }}
                                </span>
                            </td>

                            <td>{{ $person->position }}</td>

                            <td>{{ $person->department ?? '-' }}</td>

                            <td>{{ $person->phone }}</td>

                            <td>
                                <span class="person-status {{ $person->status == 'Aktif' ? 'active' : 'inactive' }}">
                                    {{ $person->status }}
                                </span>
                            </td>

                            <td>
                                <div class="person-actions">

                                    <a href="{{ route('person-in-charges.show', $person->id) }}">
                                        Lihat
                                    </a>

                                    <a href="{{ route('person-in-charges.edit', $person->id) }}">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('person-in-charges.destroy', $person->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pegawai ini?')"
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
                            <td colspan="7">

                                <div class="person-empty">

<div class="person-empty-icon">P</div>

                                    <h3>Belum Ada Data Penanggung Jawab</h3>

                                    <p>
                                        Tambahkan data pegawai untuk mulai mengelola
                                        penanggung jawab kendaraan operasional.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="person-pagination">
            {{ $personInCharges->links() }}
        </div>

    </div>

</div>

@endsection
