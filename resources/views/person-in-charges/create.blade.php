@extends('layouts.app')

@section('title', 'Tambah Penanggung Jawab')
@section('page_heading', 'Tambah Penanggung Jawab')
@section('page_description', 'Tambahkan data pegawai penanggung jawab kendaraan operasional.')

@section('content')

<div class="person-page">

    <div class="person-page-header">
        <div>
            <div class="person-breadcrumb">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <span>/</span>
                <a href="{{ route('person-in-charges.index') }}">Penanggung Jawab</a>
                <span>/</span>
                <strong>Tambah Data</strong>
            </div>

            <h1>Tambah Penanggung Jawab</h1>
            <p>Lengkapi informasi pegawai yang akan didaftarkan.</p>
        </div>
    </div>

    <div class="person-table-card" style="padding: 25px;">

        <form action="{{ route('person-in-charges.store') }}" method="POST">
            @csrf

            <div class="person-form-grid">

                <div class="person-form-group">
                    <label>Kode Pegawai *</label>
                    <input type="text" name="employee_code"
                        value="{{ old('employee_code') }}"
                        placeholder="Contoh: EMP-001" required>
                    @error('employee_code') <small>{{ $message }}</small> @enderror
                </div>

                <div class="person-form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap" required>
                    @error('name') <small>{{ $message }}</small> @enderror
                </div>

                <div class="person-form-group">
                    <label>Jabatan *</label>
                    <input type="text" name="position"
                        value="{{ old('position') }}"
                        placeholder="Contoh: Staff Operasional" required>
                    @error('position') <small>{{ $message }}</small> @enderror
                </div>

                <div class="person-form-group">
                    <label>Departemen</label>
                    <input type="text" name="department"
                        value="{{ old('department') }}"
                        placeholder="Contoh: Operasional">
                </div>

                <div class="person-form-group">
                    <label>Nomor Telepon *</label>
                    <input type="text" name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Masukkan nomor telepon" required>
                    @error('phone') <small>{{ $message }}</small> @enderror
                </div>

                <div class="person-form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com">
                    @error('email') <small>{{ $message }}</small> @enderror
                </div>

                <div class="person-form-group full">
                    <label>Alamat</label>
                    <textarea name="address" rows="3"
                        placeholder="Masukkan alamat lengkap">{{ old('address') }}</textarea>
                </div>

                <div class="person-form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="person-form-group full">
                    <label>Catatan</label>
                    <textarea name="notes" rows="3"
                        placeholder="Tambahkan catatan jika diperlukan">{{ old('notes') }}</textarea>
                </div>

            </div>

            <div class="person-form-actions">
                <a href="{{ route('person-in-charges.index') }}">Batal</a>
                <button type="submit">Simpan Data Pegawai</button>
            </div>

        </form>

    </div>

</div>

@endsection
