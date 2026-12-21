@extends('layouts.app')

@section('title', 'Tambah Kendaraan')
@section('page_heading', 'Tambah Kendaraan')
@section('page_description', 'Daftarkan kendaraan baru ke dalam sistem VeloTrack.')

@section('content')

<div class="vehicle-page">

    <!-- PAGE HEADER -->
    <div class="vehicle-page-header">
        <div>
            <div class="vehicle-breadcrumb">
                <a href="{{ route('vehicles.index') }}">Data Kendaraan</a>
                <span>/</span>
                <strong>Tambah Kendaraan</strong>
            </div>

            <h1>Tambah Kendaraan Baru</h1>
            <p>Lengkapi informasi kendaraan untuk menambahkannya ke dalam armada perusahaan.</p>
        </div>

        <a href="{{ route('vehicles.index') }}" class="vehicle-back-button">
            ← Kembali
        </a>
    </div>

    <!-- VALIDATION ERRORS -->
    @if($errors->any())
        <div class="vehicle-alert error">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM CARD -->
    <form action="{{ route('vehicles.store') }}" method="POST" class="vehicle-form">

        @csrf

        <!-- IDENTITAS KENDARAAN -->
        <div class="vehicle-form-card">
            <div class="vehicle-form-heading">
                <div class="form-heading-icon">01</div>
                <div>
                    <h2>Identitas Kendaraan</h2>
                    <p>Masukkan informasi dasar kendaraan.</p>
                </div>
            </div>

            <div class="vehicle-form-grid">

                <div class="vehicle-form-group">
                    <label for="vehicle_code">Kode Kendaraan <span>*</span></label>
                    <input type="text" id="vehicle_code" name="vehicle_code"
                        value="{{ old('vehicle_code') }}"
                        placeholder="Contoh: VHC-001" required>
                </div>

                <div class="vehicle-form-group">
                    <label for="license_plate">Nomor Polisi <span>*</span></label>
                    <input type="text" id="license_plate" name="license_plate"
                        value="{{ old('license_plate') }}"
                        placeholder="Contoh: BL 1234 AB" required>
                </div>

                <div class="vehicle-form-group">
                    <label for="brand">Merek Kendaraan <span>*</span></label>
                    <input type="text" id="brand" name="brand"
                        value="{{ old('brand') }}"
                        placeholder="Contoh: Toyota" required>
                </div>

                <div class="vehicle-form-group">
                    <label for="model">Model Kendaraan <span>*</span></label>
                    <input type="text" id="model" name="model"
                        value="{{ old('model') }}"
                        placeholder="Contoh: Avanza" required>
                </div>

                <div class="vehicle-form-group">
                    <label for="vehicle_type">Jenis Kendaraan <span>*</span></label>
                    <select id="vehicle_type" name="vehicle_type" required>
                        <option value="">Pilih jenis kendaraan</option>
                        <option value="Mobil" {{ old('vehicle_type') == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                        <option value="Motor" {{ old('vehicle_type') == 'Motor' ? 'selected' : '' }}>Motor</option>
                    </select>
                </div>

                <div class="vehicle-form-group">
                    <label for="year">Tahun Kendaraan <span>*</span></label>
                    <input type="number" id="year" name="year"
                        value="{{ old('year') }}"
                        min="1900" max="{{ date('Y') }}"
                        placeholder="Contoh: 2024" required>
                </div>

            </div>
        </div>

        <!-- SPESIFIKASI KENDARAAN -->
        <div class="vehicle-form-card">
            <div class="vehicle-form-heading">
                <div class="form-heading-icon">02</div>
                <div>
                    <h2>Spesifikasi Kendaraan</h2>
                    <p>Lengkapi detail teknis kendaraan.</p>
                </div>
            </div>

            <div class="vehicle-form-grid">

                <div class="vehicle-form-group">
                    <label for="color">Warna Kendaraan</label>
                    <input type="text" id="color" name="color"
                        value="{{ old('color') }}"
                        placeholder="Contoh: Hitam">
                </div>

                <div class="vehicle-form-group">
                    <label for="fuel_type">Jenis Bahan Bakar</label>
                    <select id="fuel_type" name="fuel_type">
                        <option value="">Pilih bahan bakar</option>
                        <option value="Bensin" {{ old('fuel_type') == 'Bensin' ? 'selected' : '' }}>Bensin</option>
                        <option value="Solar" {{ old('fuel_type') == 'Solar' ? 'selected' : '' }}>Solar</option>
                        <option value="Listrik" {{ old('fuel_type') == 'Listrik' ? 'selected' : '' }}>Listrik</option>
                        <option value="Hybrid" {{ old('fuel_type') == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                    </select>
                </div>

                <div class="vehicle-form-group">
                    <label for="odometer">Jarak Tempuh (KM) <span>*</span></label>
                    <input type="number" id="odometer" name="odometer"
                        value="{{ old('odometer', 0) }}"
                        min="0" placeholder="Contoh: 15000" required>
                </div>

            </div>
        </div>

        <!-- STATUS OPERASIONAL -->
        <div class="vehicle-form-card">
            <div class="vehicle-form-heading">
                <div class="form-heading-icon">03</div>
                <div>
                    <h2>Status Operasional</h2>
                    <p>Tentukan kondisi kendaraan saat didaftarkan.</p>
                </div>
            </div>

            <div class="vehicle-form-grid">

                <div class="vehicle-form-group">
                    <label for="status">Status Kendaraan <span>*</span></label>
                    <select id="status" name="status" required>
                        <option value="Tersedia" {{ old('status', 'Tersedia') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Digunakan" {{ old('status') == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                        <option value="Perawatan" {{ old('status') == 'Perawatan' ? 'selected' : '' }}>Perawatan</option>
                    </select>
                </div>

                <div class="vehicle-form-group full-width">
                    <label for="description">Keterangan Kendaraan</label>
                    <textarea id="description" name="description" rows="4"
                        placeholder="Tambahkan informasi atau catatan mengenai kendaraan...">{{ old('description') }}</textarea>
                </div>

            </div>
        </div>

        <!-- PENANGGUNG JAWAB -->
        <div class="vehicle-form-card">
            <div class="vehicle-form-heading">
                <div class="form-heading-icon">04</div>
                <div>
                    <h2>Penanggung Jawab Kendaraan</h2>
                    <p>Tentukan pegawai yang bertanggung jawab atas kendaraan ini.</p>
                </div>
            </div>

            <div class="vehicle-form-grid">

                <div class="vehicle-form-group full-width">
                    <label for="person_in_charge_id">Pilih Penanggung Jawab</label>

                    <select id="person_in_charge_id" name="person_in_charge_id">
                        <option value="">Belum ditentukan</option>

                        @foreach($personInCharges as $person)
                            <option value="{{ $person->id }}"
                                {{ old('person_in_charge_id') == $person->id ? 'selected' : '' }}>
                                {{ $person->employee_code }} - {{ $person->name }}
                                ({{ $person->position }})
                            </option>
                        @endforeach
                    </select>

                    @error('person_in_charge_id')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </div>

        <!-- FORM ACTIONS -->
        <div class="vehicle-form-actions">
            <a href="{{ route('vehicles.index') }}" class="vehicle-cancel-button">
                Batal
            </a>

            <button type="submit" class="vehicle-submit-button">
                Simpan Kendaraan
            </button>
        </div>

    </form>

</div>

@endsection
