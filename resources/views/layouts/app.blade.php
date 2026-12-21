<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - VeloTrack</title>

@vite([
    'resources/css/dashboard.css',
    'resources/css/person-in-charges.css',
    'resources/js/app.js',
    'resources/js/dashboard.js'
])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

@if(request()->routeIs('vehicles.*'))
    @vite('resources/css/vehicles.css')
@endif

@if(request()->routeIs('service-histories.*'))
    @vite('resources/css/vehicles.css')
@endif

@if(request()->routeIs('maintenances.*'))
    @vite('resources/css/maintenances.css')
@endif

@if(request()->routeIs('service-histories.*'))
    @vite('resources/css/service-histories.css')
@endif

@if(request()->routeIs('operational-expenses.*'))
    @vite('resources/css/vehicles.css')
    @vite('resources/css/operational-expenses.css')
@endif

@if(request()->routeIs('reports.*'))
    @vite('resources/css/vehicles.css')
    @vite('resources/css/reports.css')
@endif

@if(request()->routeIs('profile.*'))
    @vite('resources/css/profile.css')
@endif

    @stack('styles')
</head>

<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">V</div>
            <span>VeloTrack</span>
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

        <nav class="sidebar-nav">

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('vehicles.index') }}"
               class="sidebar-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
                <span class="nav-icon">▣</span>
                <span>Data Kendaraan</span>
            </a>

<a href="{{ route('person-in-charges.index') }}"
   class="sidebar-link {{ request()->routeIs('person-in-charges.*') ? 'active' : '' }}">
    <span class="nav-icon">♙</span>
    <span>Penanggung Jawab</span>
</a>
            <div class="sidebar-label">OPERASIONAL</div>

<a href="{{ route('maintenances.index') }}"
   class="sidebar-link {{ request()->routeIs('maintenances.*') ? 'active' : '' }}">
    <span class="nav-icon">◷</span>
    <span>Jadwal Perawatan</span>
</a>

<a href="{{ route('service-histories.index') }}"
   class="sidebar-link {{ request()->routeIs('service-histories.*') ? 'active' : '' }}">
    <span class="nav-icon">▤</span>
    <span>Riwayat Servis</span>
</a>

<a href="{{ route('operational-expenses.index') }}"
   class="sidebar-link {{ request()->routeIs('operational-expenses.*') ? 'active' : '' }}">
    <span class="nav-icon">◈</span>
    <span>Biaya Operasional</span>
</a>

            <div class="sidebar-label">LAINNYA</div>


<a href="{{ route('reports.index') }}"
   class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
    <span class="nav-icon">▤</span>
    <span>Laporan</span>
</a>


<a href="{{ route('profile.index') }}"
   class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
    <span class="nav-icon">⚙</span>
    <span>Pengaturan</span>
</a>

        </nav>

        <div class="sidebar-bottom">

            <div class="admin-profile">
                <div class="admin-avatar">A</div>

                <div class="admin-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>Administrator</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <span>⇥</span>
                    Keluar
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="dashboard-main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-left">

                <button
                    type="button"
                    class="menu-toggle"
                    id="dashboardMenuToggle"
                    aria-label="Buka atau tutup sidebar"
                    title="Buka atau tutup sidebar"
                >
                    <span>☰</span>
                </button>

                <div>
                    <h2>@yield('page_heading', 'Dashboard')</h2>
                    <p>@yield('page_description', 'Ringkasan pengelolaan kendaraan perusahaan.')</p>
                </div>

            </div>

            <div class="topbar-right">

                <button
                    type="button"
                    class="dashboard-theme-toggle"
                    id="themeToggle"
                    aria-label="Ganti tema"
                >
                    <span id="themeIcon">☀</span>
                </button>

                <div class="topbar-date">
                    <span>Hari ini</span>
                    <strong>{{ now()->translatedFormat('d F Y') }}</strong>
                </div>

            </div>

        </header>

        <!-- PAGE CONTENT -->
        <section class="dashboard-content">

            @yield('content')

        </section>

    </main>

</div>

@stack('scripts')

</body>
</html>
