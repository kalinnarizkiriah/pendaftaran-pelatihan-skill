<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Peserta') - Layanan Pelatihan Skill</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('frontend/css/style.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg topbar-portal sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ url('/') }}" style="color: var(--burgundy);">
                <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
                <span>Pelatihan Skill</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#portalNavbar" aria-controls="portalNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="portalNavbar">
                <ul class="navbar-nav nav-portal me-auto ms-lg-3 gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') || request()->routeIs('peserta.pelatihan.*') ? 'active' : '' }}" href="{{ url('/') }}">
                            <i class="bi bi-grid me-1"></i> Katalog Pelatihan
                        </a>
                    </li>

                    @auth
                        @if (Auth::user()->role === 'Peserta')
                            @if (\Illuminate\Support\Facades\Route::has('peserta.pendaftaran.index'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('peserta.pendaftaran.*') ? 'active' : '' }}" href="{{ route('peserta.pendaftaran.index') }}">
                                        <i class="bi bi-journal-check me-1"></i> Pelatihan Saya
                                    </a>
                                </li>
                            @endif

                            @if (\Illuminate\Support\Facades\Route::has('peserta.sertifikat.index'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('peserta.sertifikat.*') ? 'active' : '' }}" href="{{ route('peserta.sertifikat.index') }}">
                                        <i class="bi bi-award me-1"></i> Sertifikat
                                    </a>
                                </li>
                            @endif
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                    @auth
                        @if (Auth::user()->role === 'Admin' && \Illuminate\Support\Facades\Route::has('admin.dashboard'))
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-burgundy px-3">
                                <i class="bi bi-speedometer2 me-1"></i> Panel Admin
                            </a>
                        @elseif (Auth::user()->role === 'Instruktur' && \Illuminate\Support\Facades\Route::has('instruktur.dashboard'))
                            <a href="{{ route('instruktur.dashboard') }}" class="btn btn-sm btn-burgundy px-3">
                                <i class="bi bi-easel me-1"></i> Panel Instruktur
                            </a>
                        @endif

                        <span class="badge rounded-pill px-3 py-2 fw-medium badge-burgundy-soft">
                            <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                        </span>

                        @if (\Illuminate\Support\Facades\Route::has('logout'))
                            <button type="button"
                                    class="btn btn-sm btn-outline-burgundy px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#logoutModal">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar
                            </button>
                        @endif
                    @else
                        @if (\Illuminate\Support\Facades\Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-burgundy px-3">Masuk</a>
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-sm btn-burgundy px-3">Daftar Akun</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-portal py-4">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <span class="badge hero-badge rounded-pill px-3 py-1 mb-2">
                        <i class="bi bi-stars me-1"></i> PORTAL PELATIHAN SKILL
                    </span>
                    <h1 class="h2 fw-bold mb-1">@yield('page-title', 'Program Pelatihan Skill')</h1>
                    <p class="mb-0 opacity-90 small">
                        @yield('page-subtitle', 'Pilih program pelatihan yang sesuai, ikuti sesi kelas, dan pantau progres belajar kamu.')
                    </p>
                </div>
                <div class="col-lg-4">
                    @yield('hero-extra')
                </div>
            </div>
        </div>
    </header>

    <main class="container py-4 flex-fill">
        @if (\Illuminate\Support\Facades\View::exists('peserta.components.alert'))
            @include('peserta.components.alert')
        @endif

        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle me-1"></i> {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer-portal py-3 mt-auto border-top">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    <strong style="color: var(--burgundy);">Pelatihan Skill</strong> &copy; {{ date('Y') }}
                </small>
                <small class="text-muted">
                    <i class="bi bi-geo-alt me-1" style="color: var(--burgundy);"></i>
                    @yield('alamat-instansi', 'Jl. Pendidikan No. 123, Kota Bandung, Jawa Barat')
                </small>
            </div>
        </div>
    </footer>

    {{-- Modal Konfirmasi Keluar --}}
    @auth
        @if (\Illuminate\Support\Facades\Route::has('logout'))
            <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                        <div class="modal-header border-0 px-4 py-3" style="background-color: var(--burgundy-soft);">
                            <h6 class="modal-title fw-bold d-flex align-items-center gap-2 mb-0" id="logoutModalLabel" style="color: var(--burgundy);">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Konfirmasi Keluar</span>
                            </h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body px-4 py-4">
                            <p class="mb-0 text-dark">
                                Yakin ingin keluar dari halaman ini? Sesi akun kamu akan diakhiri.
                            </p>
                        </div>
                        <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2">
                            <button type="button" class="btn btn-light border px-3 fw-medium" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                                @csrf
                                <button type="submit" class="btn btn-burgundy px-4 fw-semibold">
                                    Ya, Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>