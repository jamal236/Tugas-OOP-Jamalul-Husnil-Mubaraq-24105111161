document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('dashboardMenuToggle');
    const sidebar = document.getElementById('sidebar');

    if (!menuToggle || !sidebar) return;

    menuToggle.addEventListener('click', () => {
        if (window.innerWidth > 900) {
            document.body.classList.toggle('sidebar-collapsed');
        } else {
            sidebar.classList.toggle('open');
        }
    });

    // Tutup sidebar saat area luar diklik pada mobile
    document.addEventListener('click', (event) => {
        if (
            window.innerWidth <= 900 &&
            !sidebar.contains(event.target) &&
            !menuToggle.contains(event.target)
        ) {
            sidebar.classList.remove('open');
        }
    });

    // Reset tampilan ketika ukuran layar berubah
    window.addEventListener('resize', () => {
        if (window.innerWidth > 900) {
            sidebar.classList.remove('open');
        } else {
            document.body.classList.remove('sidebar-collapsed');
        }
    });
});
