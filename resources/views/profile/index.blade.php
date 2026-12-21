@extends('layouts.app')

@section('content')
<div class="profile-page">

    <div class="page-header">
        <div>
            <h1>Pengaturan Akun</h1>
            <p>Kelola informasi profil dan keamanan akun administrator VeloTrack.</p>
        </div>
    </div>

    {{-- PESAN BERHASIL --}}
    @if(session('success'))
        <div class="profile-alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('password_success'))
        <div class="profile-alert">
            {{ session('password_success') }}
        </div>
    @endif

    {{-- PROFIL ADMINISTRATOR --}}
    <div class="profile-card">

        <div class="profile-card-header">
            <h2>Profil Administrator</h2>
            <p>Perbarui nama dan alamat email administrator.</p>
        </div>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="profile-form-grid">

                <div class="profile-form-group">
                    <label for="name">Nama Administrator</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                    >
                    @error('name')
                        <span class="profile-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="profile-form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                    >
                    @error('email')
                        <span class="profile-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="profile-form-actions">
                <button type="submit" class="profile-save-button">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- KEAMANAN AKUN --}}
    <div class="profile-card profile-security-card">

        <div class="profile-card-header">
            <h2>Keamanan Akun</h2>
            <p>Ganti password secara berkala untuk menjaga keamanan akun.</p>
        </div>

        <form action="{{ route('profile.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="profile-form-grid">

                <div class="profile-form-group">
                    <label for="current_password">Password Lama</label>
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        placeholder="Masukkan password lama"
                        required
                    >
                    @error('current_password')
                        <span class="profile-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="profile-form-group">
                    <label for="password">Password Baru</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                    @error('password')
                        <span class="profile-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="profile-form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        required
                    >
                </div>

            </div>

            <div class="profile-form-actions">
                <button type="submit" class="profile-save-button">
                    Perbarui Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
