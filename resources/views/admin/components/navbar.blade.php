<nav class="navbar navbar-expand bg-white border-bottom px-4 py-3">
    <div class="container-fluid p-0">
        <span class="navbar-brand mb-0 h6 fw-semibold" style="color: #166534;">
            @yield('page-title', 'Manajemen Pelatihan')
        </span>

        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="text-muted small">
                Halo, <strong class="text-dark">{{ auth()->user()->name ?? 'Admin' }}</strong>
            </span>
        </div>
    </div>
</nav>