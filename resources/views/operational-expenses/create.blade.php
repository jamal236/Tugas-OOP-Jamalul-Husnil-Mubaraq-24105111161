@extends('layouts.app')

@section('title', 'Tambah Biaya Operasional')
@section('page_heading', 'Tambah Biaya Operasional')
@section('page_description', 'Catat pengeluaran operasional kendaraan baru.')

@section('content')

<div class="operational-expense-page vehicle-page">

    <div class="vehicle-page-header">
        <div>
            <div class="vehicle-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('operational-expenses.index') }}">Biaya Operasional</a>
                <span>/</span>
                <strong>Tambah Biaya</strong>
            </div>

            <h1>Tambah Biaya Operasional</h1>
            <p>Lengkapi informasi pengeluaran kendaraan.</p>
        </div>
    </div>

    <div class="vehicle-form-card">

        <div class="vehicle-form-card-header">
            <h3>Informasi Transaksi</h3>
            <p>Masukkan detail pengeluaran operasional kendaraan.</p>
        </div>

        <form action="{{ route('operational-expenses.store') }}" method="POST">
            @csrf

            <div class="vehicle-form-grid">

                <div class="form-group">
                    <label for="expense_code">Kode Transaksi <span>*</span></label>
                    <input type="text" id="expense_code" name="expense_code"
                        value="{{ old('expense_code') }}"
                        placeholder="Contoh: OPR-001" required>
                    @error('expense_code')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="vehicle_id">Kendaraan <span>*</span></label>
                    <select id="vehicle_id" name="vehicle_id" required>
                        <option value="">Pilih Kendaraan</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}"
                                {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->full_name }} - {{ $vehicle->license_plate }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="category">Kategori Biaya <span>*</span></label>
                    <select id="category" name="category" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}"
                                {{ old('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('category')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="expense_date">Tanggal Pengeluaran <span>*</span></label>
                    <input type="date" id="expense_date" name="expense_date"
                        value="{{ old('expense_date', now()->format('Y-m-d')) }}"
                        required>
                    @error('expense_date')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="amount">Jumlah Biaya (Rp) <span>*</span></label>
                    <input type="number" id="amount" name="amount"
                        value="{{ old('amount') }}"
                        min="0.01" step="0.01"
                        placeholder="Contoh: 100000" required>
                    @error('amount')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="vendor">Penyedia / Tempat</label>
                    <input type="text" id="vendor" name="vendor"
                        value="{{ old('vendor') }}"
                        placeholder="Contoh: SPBU Pertamina">
                    @error('vendor')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label for="description">Keterangan <span>*</span></label>
                    <input type="text" id="description" name="description"
                        value="{{ old('description') }}"
                        placeholder="Contoh: Pengisian BBM Pertamax" required>
                    @error('description')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="payment_method">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method">
                        <option value="">Pilih Metode Pembayaran</option>
                        <option value="Tunai" {{ old('payment_method') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="Transfer" {{ old('payment_method') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                        <option value="E-Wallet" {{ old('payment_method') == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                        <option value="Kartu" {{ old('payment_method') == 'Kartu' ? 'selected' : '' }}>Kartu</option>
                    </select>
                    @error('payment_method')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label for="notes">Catatan Tambahan</label>
                    <textarea id="notes" name="notes" rows="4"
                        placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes') }}</textarea>
                    @error('notes')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="vehicle-form-actions">
                <a href="{{ route('operational-expenses.index') }}"
                    class="vehicle-reset-button">
                    Batal
                </a>

                <button type="submit" class="vehicle-primary-button">
                    Simpan Biaya
                </button>
            </div>

        </form>

    </div>

    <footer class="dashboard-footer">
        © {{ date('Y') }} VeloTrack. Vehicle Management System.
    </footer>

</div>

@endsection
