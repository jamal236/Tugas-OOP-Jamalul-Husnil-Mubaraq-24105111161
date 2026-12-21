<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - VeloTrack</title>

    @vite(['resources/css/login.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<div class="login-page">

    <section class="login-visual">

        <div class="brand">
            <div class="brand-icon">V</div>
            <span>VeloTrack</span>
        </div>

        <div class="visual-content">
            <div class="visual-label">VEHICLE MANAGEMENT SYSTEM</div>

            <h1>
                Manage Your Fleet,
                <span>Move Forward.</span>
            </h1>

            <p>
                Kelola kendaraan operasional perusahaan dengan lebih
                terstruktur, pantau jadwal perawatan, catat biaya,
                dan akses informasi kendaraan dalam satu sistem.
            </p>
        </div>

        <div class="visual-footer">
            © {{ date('Y') }} VeloTrack. All rights reserved.
        </div>

    </section>

    <main class="login-panel">

        <button
            type="button"
            class="theme-button"
            id="loginThemeToggle"
            aria-label="Ganti tema"
        >
            <span id="loginThemeIcon">☀</span>
        </button>

        <div class="login-card">

            <div class="login-heading">
                <div class="eyebrow">ADMINISTRATION</div>

                <h2>Welcome Back</h2>

                <p>
                    Silakan masuk menggunakan akun administrator
                    untuk mengakses dashboard VeloTrack.
                </p>
            </div>

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@velotrack.com"
                        autocomplete="username"
                        required
                    >

                    @error('email')
                        <div class="login-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

<button
    type="button"
    class="show-password"
    id="showPassword"
    aria-label="Tampilkan password"
    title="Tampilkan password"
>
    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg"
        width="20" height="20" viewBox="0 0 24 24"
        fill="none" stroke="currentColor" stroke-width="1.8"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>
</button>
                    </div>

                    @error('password')
                        <div class="login-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-options">
                    <label class="remember">
                        <input type="checkbox" name="remember" value="1">
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="login-button">
                    Sign In to Dashboard
                </button>
            </form>

            <div class="login-note">
                Secure access for authorized administrators only.
            </div>

<a href="{{ route('home') }}" class="back-home">
    <svg xmlns="http://www.w3.org/2000/svg"
        width="18" height="18" viewBox="0 0 24 24"
        fill="none" stroke="currentColor" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="m12 19-7-7 7-7"/>
        <path d="M19 12H5"/>
    </svg>

    <span>Kembali ke Beranda</span>
</a>

        </div>

    </main>

</div>

<script>
    const passwordInput = document.getElementById('password');
    const showPasswordButton = document.getElementById('showPassword');
    const eyeIcon = document.getElementById('eyeIcon');

    showPasswordButton.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        if (isPassword) {
            eyeIcon.innerHTML = `
                <path d="M3 3l18 18"/>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a14.5 14.5 0 0 1-3.1 3.8"/>
                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.1 0 2.1-.2 3-.5"/>
            `;

            this.setAttribute('aria-label', 'Sembunyikan password');
            this.setAttribute('title', 'Sembunyikan password');
        } else {
            eyeIcon.innerHTML = `
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                <circle cx="12" cy="12" r="3"/>
            `;

            this.setAttribute('aria-label', 'Tampilkan password');
            this.setAttribute('title', 'Tampilkan password');
        }
    });
</script>

</body>
</html>
