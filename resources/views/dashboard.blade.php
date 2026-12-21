@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_heading', 'Dashboard')
@section('page_description', 'Ringkasan pengelolaan kendaraan perusahaan.')

@section('content')

    <!-- WELCOME SECTION -->
    <div class="welcome-section">
        <div>
            <span class="welcome-label">OVERVIEW</span>
            <h1>Selamat Datang, {{ auth()->user()->name }}</h1>
            <p>Berikut ringkasan aktivitas armada kendaraan perusahaan.</p>
        </div>

        <div class="welcome-status">
            <span class="status-indicator"></span>
            Sistem Aktif
        </div>
    </div>

    <!-- STATISTIC CARDS -->
    <div class="stats-grid">

        <article class="stat-card">
            <div class="stat-top">
                <span>Total Kendaraan</span>
                <div class="stat-icon blue">▣</div>
            </div>
            <h2>{{ $totalVehicles }}</h2>
            <p>Unit terdaftar</p>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span>Kendaraan Aktif</span>
                <div class="stat-icon green">✓</div>
            </div>
            <h2>{{ $availableVehicles }}</h2>
            <p>Siap beroperasi</p>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span>Perlu Perawatan</span>
                <div class="stat-icon orange">◷</div>
            </div>
            <h2>{{ $maintenanceVehicles }}</h2>
            <p>Perlu pemeriksaan</p>
        </article>

        <article class="stat-card">
            <div class="stat-top">
                <span>Total Biaya</span>
                <div class="stat-icon purple">Rp</div>
            </div>
            <h2>Rp {{ number_format((float) $totalCost, 0, ',', '.') }}</h2>
            <p>Total biaya perawatan dan operasional</p>
        </article>

    </div>

    <!-- CONTENT GRID -->
    <div class="dashboard-grid">

        <!-- RINGKASAN ARMADA -->
        <section class="dashboard-card fleet-card">

            <div class="card-heading">
                <div>
                    <h3>Ringkasan Armada</h3>
                    <p>Informasi status kendaraan</p>
                </div>

                <span class="card-badge">Statistik</span>
            </div>

            @if($totalVehicles > 0)

                <div style="padding: 24px 10px;">

                    @foreach($vehicleStatusCounts as $status => $count)

                        @php
                            $percentage = $totalVehicles > 0
                                ? ($count / $totalVehicles) * 100
                                : 0;

                            $barColor = match($status) {
                                'Tersedia' => '#16a36a',
                                'Digunakan' => '#347fe8',
                                'Perawatan' => '#e69a35',
                                default => '#8491a4',
                            };
                        @endphp

                        <div style="margin-bottom: 24px;">

                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <span style="font-size: 13px; color: var(--text); font-weight: 600;">
                                    {{ $status }}
                                </span>

                                <strong style="font-size: 13px; color: var(--text);">
                                    {{ $count }} unit
                                </strong>
                            </div>

                            <div style="width: 100%; height: 9px; background: var(--surface-soft); border-radius: 20px; overflow: hidden;">
                                <div style="
                                    width: {{ $percentage }}%;
                                    height: 100%;
                                    background: {{ $barColor }};
                                    border-radius: 20px;
                                    transition: width .3s ease;
                                "></div>
                            </div>

                            <p style="font-size: 11px; color: var(--muted); margin-top: 6px;">
                                {{ number_format($percentage, 1) }}% dari seluruh kendaraan
                            </p>

                        </div>

                    @endforeach

                    <div style="border-top: 1px solid var(--border); padding-top: 16px; display: flex; justify-content: space-between;">
                        <span style="font-size: 12px; color: var(--muted);">
                            Total armada
                        </span>

                        <strong style="font-size: 14px; color: var(--text);">
                            {{ $totalVehicles }} kendaraan
                        </strong>
                    </div>

                </div>

            @else

                <div class="empty-chart">
                    <div class="empty-chart-icon">▥</div>
                    <strong>Belum ada data kendaraan</strong>
                    <p>Grafik akan ditampilkan setelah data kendaraan ditambahkan.</p>
                </div>

            @endif

        </section>

        <!-- JADWAL PERAWATAN -->
        <section class="dashboard-card maintenance-card">

            <div class="card-heading">
                <div>
                    <h3>Jadwal Perawatan</h3>
                    <p>Agenda pemeliharaan kendaraan</p>
                </div>

                <a href="{{ route('maintenances.index') }}" class="card-badge">
                    Lihat Semua
                </a>
            </div>

            @if($recentMaintenances->isNotEmpty())

                <div style="padding: 12px 4px;">

                    @foreach($recentMaintenances as $maintenance)

                        @php
                            $statusClass = match($maintenance->status) {
                                'Selesai' => 'success',
                                'Dalam Proses' => 'process',
                                'Dibatalkan' => 'cancelled',
                                default => 'scheduled',
                            };
                        @endphp

                        <div style="
                            padding: 16px 10px;
                            border-bottom: 1px solid var(--border);
                        ">

                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 10px;">

                                <strong style="font-size: 13px; color: var(--text);">
                                    {{ $maintenance->maintenance_code }}
                                </strong>

                                <span class="maintenance-status {{ $statusClass }}">
                                    {{ $maintenance->status }}
                                </span>

                            </div>

                            <div style="font-size: 13px; font-weight: 600; color: var(--text);">
                                {{ $maintenance->vehicle?->full_name ?? 'Kendaraan tidak tersedia' }}
                            </div>

                            <div style="font-size: 11px; color: var(--muted); margin-top: 5px;">
                                {{ $maintenance->maintenance_type }}
                                <span> · </span>
                                {{ $maintenance->scheduled_date?->format('d M Y') }}
                            </div>

                            <div style="margin-top: 12px; display: flex; justify-content: space-between; align-items: center;">

                                <span style="font-size: 11px; color: var(--muted);">
                                    {{ $maintenance->workshop ?: 'Bengkel belum ditentukan' }}
                                </span>

                                <a href="{{ route('maintenances.show', $maintenance) }}"
                                   style="font-size: 11px; color: var(--primary); font-weight: 700; text-decoration: none;">
                                    Detail
                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty-state">
                    <div class="empty-state-icon">◷</div>
                    <strong>Belum ada jadwal</strong>
                    <p>Jadwal perawatan kendaraan akan muncul di sini.</p>
                </div>

            @endif

        </section>

    </div>

    <!-- RECENT ACTIVITY -->
    <section class="dashboard-card activity-card">

        <div class="card-heading">
            <div>
                <h3>Aktivitas Terbaru</h3>
                <p>Informasi perawatan kendaraan terbaru</p>
            </div>

            <span class="card-badge">Terbaru</span>
        </div>

        @if($recentMaintenances->isNotEmpty())

            <div style="padding: 10px 5px;">

                @foreach($recentMaintenances as $maintenance)

                    <div style="
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: 16px;
                        padding: 15px 10px;
                        border-bottom: 1px solid var(--border);
                    ">

                        <div style="display: flex; align-items: center; gap: 14px;">

                            <div style="
                                width: 38px;
                                height: 38px;
                                min-width: 38px;
                                border-radius: 12px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                background: rgba(52, 127, 232, .13);
                                color: var(--primary);
                                font-weight: 700;
                            ">
                                M
                            </div>

                            <div>
                                <strong style="font-size: 13px; color: var(--text);">
                                    {{ $maintenance->maintenance_code }}
                                </strong>

                                <p style="font-size: 11px; color: var(--muted); margin-top: 4px;">
                                    {{ $maintenance->maintenance_type }}
                                    -
                                    {{ $maintenance->vehicle?->full_name ?? 'Kendaraan tidak tersedia' }}
                                </p>
                            </div>

                        </div>

                        <div style="text-align: right;">

                            <strong style="font-size: 12px; color: var(--text);">
                                {{ $maintenance->status }}
                            </strong>

                            <p style="font-size: 10px; color: var(--muted); margin-top: 4px;">
                                {{ $maintenance->updated_at?->format('d M Y, H:i') }}
                            </p>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="activity-empty">
                Belum ada aktivitas perawatan yang tercatat.
            </div>

        @endif

    </section>

    <!-- FOOTER -->
    <footer class="dashboard-footer">
        © {{ date('Y') }} VeloTrack. Vehicle Management System.
    </footer>

@endsection
