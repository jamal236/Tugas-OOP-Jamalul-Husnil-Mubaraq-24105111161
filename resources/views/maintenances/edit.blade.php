@extends('layouts.app')

@section('title', 'Edit Perawatan')
@section('page_heading', 'Edit Perawatan')
@section('page_description', 'Perbarui informasi jadwal perawatan kendaraan.')

@section('content')

<div class="maintenance-page">

    <div class="maintenance-page-header">
        <div>
            <div class="maintenance-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('maintenances.index') }}">Jadwal Perawatan</a>
                <span>/</span>
                <strong>Edit Perawatan</strong>
            </div>

            <h1>Edit Jadwal Perawatan</h1>
            <p>Perbarui informasi perawatan kendaraan yang sudah tersimpan.</p>
        </div>

        <a href="{{ route('maintenances.index') }}" class="maintenance-back-button">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="maintenance-alert error">
            Terdapat kesalahan pada data yang dimasukkan.
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('maintenances.update', $maintenance->id) }}" method="POST" class="maintenance-form">
        @csrf
        @method('PUT')

        <!-- INFORMASI PERAWATAN -->
        <div class="maintenance-form-card">

            <div class="maintenance-form-card-header">
                <div class="maintenance-form-number">01</div>
                <div>
                    <h2>Informasi Perawatan</h2>
                    <p>Identitas dan jenis pekerjaan perawatan kendaraan.</p>
                </div>
            </div>

            <div class="maintenance-form-grid">

                <div class="maintenance-form-group">
                    <label for="maintenance_code">Kode Perawatan <span>*</span></label>
                    <input
                        type="text"
                        id="maintenance_code"
                        name="maintenance_code"
                        value="{{ old('maintenance_code', $maintenance->maintenance_code) }}"
                        required
                    >
                </div>

                <div class="maintenance-form-group">
                    <label for="maintenance_type">Jenis Perawatan <span>*</span></label>
                    <select id="maintenance_type" name="maintenance_type" required>
                        <option value="">Pilih jenis perawatan</option>

                        @foreach(['Servis Berkala', 'Ganti Oli', 'Perbaikan Mesin', 'Perbaikan Rem', 'Penggantian Ban', 'Perbaikan Kelistrikan', 'Lainnya'] as $type)
                            <option value="{{ $type }}"
                                {{ old('maintenance_type', $maintenance->maintenance_type) == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="maintenance-form-group full-width">
                    <label for="description">Deskripsi Perawatan</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Jelaskan pekerjaan perawatan..."
                    >{{ old('description', $maintenance->description) }}</textarea>
                </div>

            </div>
        </div>

        <!-- INFORMASI KENDARAAN -->
        <div class="maintenance-form-card">

            <div class="maintenance-form-card-header">
                <div class="maintenance-form-number">02</div>
                <div>
                    <h2>Informasi Kendaraan</h2>
                    <p>Pilih kendaraan yang menjalani perawatan.</p>
                </div>
            </div>

            <div class="maintenance-form-grid">

                <div class="maintenance-form-group full-width">
                    <label for="vehicle_id">Kendaraan <span>*</span></label>
                    <select id="vehicle_id" name="vehicle_id" required>
                        <option value="">Pilih kendaraan</option>

                        @foreach($vehicles as $vehicle)
                            <option
                                value="{{ $vehicle->id }}"
                                {{ old('vehicle_id', $maintenance->vehicle_id) == $vehicle->id ? 'selected' : '' }}
                            >
                                {{ $vehicle->vehicle_code }} -
                                {{ $vehicle->full_name }} -
                                {{ $vehicle->license_plate }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="maintenance-form-group">
                    <label for="odometer">Odometer (KM)</label>
                    <input
                        type="number"
                        id="odometer"
                        name="odometer"
                        min="0"
                        value="{{ old('odometer', $maintenance->odometer) }}"
                        placeholder="Contoh: 5500"
                    >
                </div>

                <div class="maintenance-form-group">
                    <label for="workshop">Nama Bengkel</label>
                    <input
                        type="text"
                        id="workshop"
                        name="workshop"
                        value="{{ old('workshop', $maintenance->workshop) }}"
                        placeholder="Masukkan nama bengkel"
                    >
                </div>

            </div>
        </div>

        <!-- JADWAL DAN BIAYA -->
        <div class="maintenance-form-card">

            <div class="maintenance-form-card-header">
                <div class="maintenance-form-number">03</div>
                <div>
                    <h2>Jadwal dan Biaya</h2>
                    <p>Tentukan tanggal perawatan dan biaya kendaraan.</p>
                </div>
            </div>

            <div class="maintenance-form-grid">

                <div class="maintenance-form-group">
                    <label for="scheduled_date">Tanggal Jadwal <span>*</span></label>
                    <input
                        type="date"
                        id="scheduled_date"
                        name="scheduled_date"
                        value="{{ old('scheduled_date', $maintenance->scheduled_date?->format('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="maintenance-form-group">
                    <label for="completed_date">Tanggal Selesai</label>
                    <input
                        type="date"
                        id="completed_date"
                        name="completed_date"
                        value="{{ old('completed_date', $maintenance->completed_date?->format('Y-m-d')) }}"
                    >
                </div>

                <div class="maintenance-form-group">
                    <label for="cost">Biaya Perawatan (Rp) <span>*</span></label>
                    <input
                        type="number"
                        id="cost"
                        name="cost"
                        min="0"
                        step="0.01"
                        value="{{ old('cost', $maintenance->cost) }}"
                        required
                    >
                </div>

                <div class="maintenance-form-group">
                    <label for="status">Status Perawatan <span>*</span></label>
                    <select id="status" name="status" required>
                        <option value="Dijadwalkan" {{ old('status', $maintenance->status) == 'Dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
                        <option value="Dalam Proses" {{ old('status', $maintenance->status) == 'Dalam Proses' ? 'selected' : '' }}>Dalam Proses</option>
                        <option value="Selesai" {{ old('status', $maintenance->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Dibatalkan" {{ old('status', $maintenance->status) == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

            </div>
        </div>

        <!-- CATATAN -->
        <div class="maintenance-form-card">

            <div class="maintenance-form-card-header">
                <div class="maintenance-form-number">04</div>
                <div>
                    <h2>Catatan Tambahan</h2>
                    <p>Informasi tambahan mengenai perawatan kendaraan.</p>
                </div>
            </div>

            <div class="maintenance-form-grid">
                <div class="maintenance-form-group full-width">
                    <label for="notes">Catatan</label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="4"
                        placeholder="Masukkan catatan tambahan..."
                    >{{ old('notes', $maintenance->notes) }}</textarea>
                </div>
            </div>

        </div>

        <!-- ACTIONS -->
        <div class="maintenance-form-actions">
            <a href="{{ route('maintenances.index') }}" class="maintenance-cancel-button">
                Batal
            </a>

            <button type="submit" class="maintenance-submit-button">
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@endsection
