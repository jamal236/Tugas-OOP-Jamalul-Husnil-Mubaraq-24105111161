
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b1730">

    <title>VeloTrack - Vehicle Management System</title>

    <meta name="description" content="VeloTrack membantu perusahaan mengelola kendaraan operasional, jadwal servis, riwayat perawatan, dan biaya kendaraan dalam satu platform.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <!-- NAVBAR -->
    <header class="navbar" id="navbar">
        <div class="container nav-wrapper">
            <a href="#" class="brand">
                <span class="brand-icon">V</span>
                <span>Velo<span class="brand-light">Track</span></span>
            </a>

            <nav class="nav-menu" id="navMenu">
                <a href="#home" class="nav-link active">Beranda</a>
                <a href="#features" class="nav-link">Fitur</a>
                <a href="#about" class="nav-link">Tentang</a>
                <a href="#workflow" class="nav-link">Cara Kerja</a>
            </nav>


<div class="nav-actions">

    <button
        class="theme-toggle"
        id="themeToggle"
        type="button"
        aria-label="Aktifkan dark mode"
        title="Ganti tema"
    >
        <span id="themeIcon">☾</span>
    </button>

    <a href="{{ route('dashboard') }}" class="nav-login">Dashboard</a>

                <a href="#features" class="btn btn-primary nav-button">
                    Jelajahi Sistem
                    <span>↗</span>
                </a>
            </div>

            <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <main>
        <!-- HERO SECTION -->
        <section class="hero" id="home">
            <div class="hero-glow hero-glow-one"></div>
            <div class="hero-glow hero-glow-two"></div>

            <div class="container hero-grid">
                <div class="hero-content reveal">
                    <div class="eyebrow">
                        <span class="status-dot"></span>
                        VEHICLE MANAGEMENT PLATFORM
                    </div>

                    <h1>
                        Kelola Kendaraan.
                        <span>Lebih Cerdas.</span>
                        Lebih Terorganisir.
                    </h1>

                    <p class="hero-description">
                        Satu platform untuk mengelola kendaraan operasional,
                        memantau jadwal perawatan, mencatat biaya, dan
                        mengoptimalkan pengelolaan armada perusahaan.
                    </p>

                    <div class="hero-actions">
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-large">
                            Buka Dashboard
                            <span>→</span>
                        </a>

                        <a href="#features" class="btn btn-outline btn-large">
                            Pelajari Fitur
                        </a>
                    </div>

                    <div class="hero-trust">
                        <div class="trust-avatars">
                            <span>V</span>
                            <span>M</span>
                            <span>A</span>
                        </div>

                        <div>
                            <strong>Manajemen Armada Terpadu</strong>
                            <p>Semua data kendaraan dalam satu sistem.</p>
                        </div>
                    </div>
                </div>

                <!-- HERO DASHBOARD PREVIEW -->
                <div class="hero-visual reveal">
                    <div class="visual-orbit orbit-one"></div>
                    <div class="visual-orbit orbit-two"></div>

                    <div class="dashboard-preview">
                        <div class="preview-header">
                            <div class="preview-brand">
                                <span class="preview-logo">V</span>
                                <div>
                                    <strong>VeloTrack</strong>
                                    <small>Management Overview</small>
                                </div>
                            </div>

                            <span class="preview-period">Overview</span>
                        </div>

                        <div class="preview-welcome">
                            <div>
                                <small>MONDAY, 21 DECEMBER</small>
                                <h3>Fleet Overview</h3>
                            </div>
                            <span class="online-indicator">● Live</span>
                        </div>

                        <div class="preview-stats">
                            <div class="preview-stat">
                                <div class="stat-icon blue">▣</div>
                                <span>Total Kendaraan</span>
                                <strong>48</strong>
                                <small>Unit terdaftar</small>
                            </div>

                            <div class="preview-stat">
                                <div class="stat-icon green">✓</div>
                                <span>Kendaraan Aktif</span>
                                <strong>42</strong>
                                <small>Siap beroperasi</small>
                            </div>
                        </div>

                        <div class="preview-chart">
                            <div class="chart-heading">
                                <div>
                                    <strong>Ringkasan Armada</strong>
                                    <small>Status kendaraan</small>
                                </div>
                                <span>2026</span>
                            </div>

                            <div class="chart-bars">
                                <div class="chart-column">
                                    <div class="bar bar-1"></div>
                                    <small>Jan</small>
                                </div>
                                <div class="chart-column">
                                    <div class="bar bar-2"></div>
                                    <small>Feb</small>
                                </div>
                                <div class="chart-column">
                                    <div class="bar bar-3"></div>
                                    <small>Mar</small>
                                </div>
                                <div class="chart-column">
                                    <div class="bar bar-4"></div>
                                    <small>Apr</small>
                                </div>
                                <div class="chart-column">
                                    <div class="bar bar-5"></div>
                                    <small>Mei</small>
                                </div>
                                <div class="chart-column">
                                    <div class="bar bar-6"></div>
                                    <small>Jun</small>
                                </div>
                            </div>
                        </div>

                        <div class="preview-footer">
                            <div>
                                <span class="footer-dot green-dot"></span>
                                <span>42 Aktif</span>
                            </div>
                            <div>
                                <span class="footer-dot orange-dot"></span>
                                <span>4 Perawatan</span>
                            </div>
                            <div>
                                <span class="footer-dot red-dot"></span>
                                <span>2 Tidak Aktif</span>
                            </div>
                        </div>
                    </div>

                    <div class="floating-card floating-card-top">
                        <span class="floating-icon">✓</span>
                        <div>
                            <strong>Maintenance</strong>
                            <small>Jadwal terpantau</small>
                        </div>
                    </div>

                    <div class="floating-card floating-card-bottom">
                        <span class="floating-icon blue-icon">↗</span>
                        <div>
                            <strong>Fleet Control</strong>
                            <small>Data terorganisir</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container hero-bottom">
                <span>SMARTER FLEET MANAGEMENT</span>
                <div class="hero-line"></div>
                <span>BUILT FOR BETTER OPERATIONS</span>
            </div>
        </section>

        <!-- FEATURES SECTION -->
        <section class="features section-padding" id="features">
            <div class="container">
                <div class="section-heading reveal">
                    <span class="section-label">FITUR UTAMA</span>
                    <h2>Semua kebutuhan armada<br><span>dalam satu tempat.</span></h2>
                    <p>
                        Kelola seluruh aktivitas kendaraan operasional
                        perusahaan dengan lebih mudah, terstruktur, dan efisien.
                    </p>
                </div>

                <div class="feature-grid">
                    <article class="feature-card reveal">
                        <div class="feature-icon icon-blue">▣</div>
                        <span class="feature-number">01</span>
                        <h3>Data Kendaraan</h3>
                        <p>
                            Simpan dan kelola informasi kendaraan,
                            mulai dari nomor polisi, merek, tipe,
                            hingga tahun kendaraan.
                        </p>
                        <a href="#workflow">Pelajari lebih lanjut <span>→</span></a>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon icon-purple">◷</div>
                        <span class="feature-number">02</span>
                        <h3>Jadwal Perawatan</h3>
                        <p>
                            Pantau jadwal servis dan perawatan kendaraan
                            agar kondisi armada tetap terjaga.
                        </p>
                        <a href="#workflow">Pelajari lebih lanjut <span>→</span></a>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon icon-green">↗</div>
                        <span class="feature-number">03</span>
                        <h3>Riwayat Servis</h3>
                        <p>
                            Catat setiap aktivitas perawatan kendaraan
                            sebagai dokumentasi dan riwayat servis.
                        </p>
                        <a href="#workflow">Pelajari lebih lanjut <span>→</span></a>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon icon-orange">Rp</div>
                        <span class="feature-number">04</span>
                        <h3>Biaya Operasional</h3>
                        <p>
                            Dokumentasikan pengeluaran kendaraan
                            agar biaya operasional lebih mudah dipantau.
                        </p>
                        <a href="#workflow">Pelajari lebih lanjut <span>→</span></a>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon icon-cyan">▤</div>
                        <span class="feature-number">05</span>
                        <h3>Laporan Armada</h3>
                        <p>
                            Sajikan informasi kendaraan dan aktivitas
                            perawatan dalam laporan yang terstruktur.
                        </p>
                        <a href="#workflow">Pelajari lebih lanjut <span>→</span></a>
                    </article>

                    <article class="feature-card reveal">
                        <div class="feature-icon icon-pink">◎</div>
                        <span class="feature-number">06</span>
                        <h3>Monitoring Armada</h3>
                        <p>
                            Lihat ringkasan kondisi dan status kendaraan
                            melalui dashboard terpusat.
                        </p>
                        <a href="#workflow">Pelajari lebih lanjut <span>→</span></a>
                    </article>
                </div>
            </div>
        </section>

        <!-- ABOUT SECTION -->
        <section class="about section-padding" id="about">
            <div class="container about-grid">
                <div class="about-visual reveal">
                    <div class="about-main-card">
                        <div class="about-card-top">
                            <span>VEHICLE MANAGEMENT</span>
                            <span class="about-card-badge">SYSTEM</span>
                        </div>



<div class="vehicle-illustration">
    <div class="vehicle-glow"></div>

    <div class="car-slider" id="carSlider">

        <div class="car-slide active">
            <img src="{{ asset('BMW M4.jpg') }}" alt="BMW M4 Competition">
        </div>

        <div class="car-slide">
            <img src="{{ asset('mazda rx7.jpg') }}" alt="Mazda RX-7">
        </div>

        <div class="car-slide">
            <img src="{{ asset('AE 86.jpg') }}" alt="Toyota AE86">
        </div>

    </div>

    <button class="car-arrow car-prev" id="carPrev" aria-label="Mobil sebelumnya">
        &#10094;
    </button>

    <button class="car-arrow car-next" id="carNext" aria-label="Mobil berikutnya">
        &#10095;
    </button>

    <div class="slider-dots">
        <button class="slider-dot active" aria-label="BMW M4"></button>
        <button class="slider-dot" aria-label="Mazda RX-7"></button>
        <button class="slider-dot" aria-label="Toyota AE86"></button>
    </div>
</div>



                        <div class="about-card-bottom">
                            <div>
                                <small>PLATFORM</small>
                                <strong>VeloTrack System</strong>
                            </div>
                            <span>01 / 06</span>
                        </div>
                    </div>

                    <div class="about-side-note">
                        <span class="note-symbol">V</span>
                        <div>
                            <strong>One Connected Platform</strong>
                            <small>Everything in one place.</small>
                        </div>
                    </div>
                </div>

                <div class="about-content reveal">
                    <span class="section-label">TENTANG VELOTRACK</span>
                    <h2>Pengelolaan kendaraan yang lebih <span>terarah dan efisien.</span></h2>

                    <p>
                        VeloTrack merupakan sistem informasi manajemen kendaraan
                        yang dirancang untuk membantu perusahaan mengelola
                        armada operasional secara terpusat.
                    </p>

                    <p>
                        Dengan pencatatan data yang terstruktur, perusahaan
                        dapat memantau kondisi kendaraan, mengatur perawatan,
                        serta mengelola biaya operasional dengan lebih baik.
                    </p>

                    <div class="about-points">
                        <div><span>✓</span> Informasi kendaraan terpusat</div>
                        <div><span>✓</span> Riwayat perawatan terdokumentasi</div>
                        <div><span>✓</span> Pemantauan biaya lebih terstruktur</div>
                    </div>

                    <a href="#workflow" class="text-link">
                        Kenali cara kerjanya <span>→</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- WORKFLOW SECTION -->
        <section class="workflow section-padding" id="workflow">
            <div class="container">
                <div class="section-heading reveal">
                    <span class="section-label">CARA KERJA</span>
                    <h2>Kelola armada dengan<br><span>langkah yang sederhana.</span></h2>
                    <p>
                        Proses pengelolaan kendaraan yang dirancang
                        agar lebih mudah dipahami dan dijalankan.
                    </p>
                </div>

                <div class="workflow-grid">
                    <div class="workflow-item reveal">
                        <div class="workflow-number">01</div>
                        <div class="workflow-line"></div>
                        <h3>Masukkan Data</h3>
                        <p>Daftarkan kendaraan dan informasi penanggung jawab ke dalam sistem.</p>
                    </div>

                    <div class="workflow-item reveal">
                        <div class="workflow-number">02</div>
                        <div class="workflow-line"></div>
                        <h3>Pantau Kendaraan</h3>
                        <p>Periksa status kendaraan dan jadwal perawatan melalui dashboard.</p>
                    </div>

                    <div class="workflow-item reveal">
                        <div class="workflow-number">03</div>
                        <div class="workflow-line"></div>
                        <h3>Catat Aktivitas</h3>
                        <p>Dokumentasikan servis, riwayat perawatan, dan biaya operasional.</p>
                    </div>

                    <div class="workflow-item reveal">
                        <div class="workflow-number">04</div>
                        <div class="workflow-line"></div>
                        <h3>Lihat Laporan</h3>
                        <p>Gunakan data yang tersimpan untuk melihat ringkasan pengelolaan armada.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA SECTION -->
        <section class="cta-section">
            <div class="container">
                <div class="cta-card reveal">
                    <div class="cta-decoration decoration-one"></div>
                    <div class="cta-decoration decoration-two"></div>

                    <div class="cta-content">
                        <span class="section-label">VELOTRACK PLATFORM</span>
                        <h2>Mulai kelola armada<br>lebih terorganisir.</h2>
                        <p>
                            Akses dashboard VeloTrack dan temukan pengalaman
                            pengelolaan kendaraan yang lebih terstruktur.
                        </p>
                        <a href="{{ route('dashboard') }}" class="btn btn-white btn-large">
                            Masuk ke Dashboard <span>→</span>
                        </a>
                    </div>

                    <div class="cta-mark">V</div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-main">
                <div class="footer-brand">
                    <a href="#home" class="brand footer-logo">
                        <span class="brand-icon">V</span>
                        <span>Velo<span class="brand-light">Track</span></span>
                    </a>

                    <p>
                        Sistem informasi manajemen kendaraan
                        untuk pengelolaan armada yang lebih cerdas
                        dan terorganisir.
                    </p>
                </div>

                <div class="footer-column">
                    <strong>Navigasi</strong>
                    <a href="#home">Beranda</a>
                    <a href="#features">Fitur</a>
                    <a href="#about">Tentang</a>
                    <a href="#workflow">Cara Kerja</a>
                </div>

                <div class="footer-column">
                    <strong>Platform</strong>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="#features">Manajemen Kendaraan</a>
                    <a href="#features">Perawatan</a>
                    <a href="#features">Laporan</a>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© {{ date('Y') }} VeloTrack. All rights reserved.</span>
                <span>Vehicle Management System</span>
            </div>
        </div>
    </footer>
</body>
</html>
