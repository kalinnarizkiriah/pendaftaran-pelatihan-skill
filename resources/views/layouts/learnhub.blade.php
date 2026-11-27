<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PelatihanSkill — Program & Sertifikasi')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --lh-primary: #16a34a;
            --lh-primary-dark: #15803d;
            --lh-primary-soft: #dcfce7;
            --lh-bg-soft: #f2fbf5;
            --lh-ink: #0f172a;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--lh-ink);
            background-color: #ffffff;
        }

        .grow { flex-grow: 1 !important; }
        .shrink-0 { flex-shrink: 0 !important; }

        .navbar-lh {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
        }

        .brand-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #16a34a 0%, #0d9488 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .navbar-lh .nav-link-lh {
            color: #475569;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.45rem 0.72rem !important;
            border-radius: 999px;
            position: relative;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .navbar-lh .nav-link-lh:hover {
            color: var(--lh-primary-dark);
            background-color: #f0fdf4;
        }

        .navbar-lh .nav-link-lh.is-active {
            color: var(--lh-primary-dark);
            background-color: var(--lh-primary-soft);
            font-weight: 700;
        }

        .navbar-lh .nav-link-lh.is-active::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -4px;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            border-radius: 999px;
            background-color: var(--lh-primary);
        }

        .user-pill-lh {
            background-color: var(--lh-bg-soft);
            border: 1px solid #bbf7d0;
            color: #0f172a;
            border-radius: 999px;
            padding: 0.4rem 0.9rem;
            font-size: 0.85rem;
            font-weight: 600;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .user-pill-lh:hover,
        .user-pill-lh:focus {
            background-color: var(--lh-primary-soft);
            border-color: var(--lh-primary);
            color: var(--lh-primary-dark);
        }

        .dropdown-menu-lh {
            border: 1px solid #e2e8f0;
            border-radius: 0.9rem;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
            padding: 0.4rem;
            min-width: 210px;
        }

        .btn-lh-primary {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.56rem 1.3rem;
            white-space: nowrap;
        }

        .btn-lh-primary:hover {
            color: #fff;
            filter: brightness(1.04);
        }

        .btn-lh-outline {
            border: 1.5px solid #cbd5e1;
            background: #fff;
            color: #1e293b;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.48rem 0.95rem;
            white-space: nowrap;
        }

        .btn-lh-outline:hover {
            border-color: var(--lh-primary);
            color: var(--lh-primary-dark);
            background: var(--lh-bg-soft);
        }

        .text-lh-primary { color: var(--lh-primary) !important; }
        .bg-lh-soft { background: radial-gradient(circle at top right, #e6f9ed 0%, #f4fbf7 60%, #ffffff 100%); }

        .badge-lh {
            background-color: var(--lh-primary-soft);
            color: var(--lh-primary-dark);
            font-weight: 700;
            border-radius: 999px;
            padding: 0.42rem 0.95rem;
            font-size: 0.8rem;
        }

        .card-lh {
            border: 1px solid #e2e8f0;
            border-radius: 1.15rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-lh:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.07);
        }
    </style>

    @stack('styles')
</head>
<body id="top" class="d-flex flex-column min-vh-100">
    @php
        $isHome = request()->routeIs('home') || request()->routeIs('peserta.katalog*') || request()->is('katalog');
        $katalogUrl = \Illuminate\Support\Facades\Route::has('peserta.katalog.index')
            ? route('peserta.katalog.index')
            : (\Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/katalog'));
        $isDetail = request()->routeIs('peserta.pelatihan.show');
        $isKatalogPage = $isHome && !$isDetail;
        $isPelatihanSaya = request()->routeIs('peserta.pendaftaran.*');
        $isSertifikat = request()->routeIs('peserta.sertifikat.*');
        $hasFilterQuery = request()->hasAny(['q', 'kategori_id']) && (request()->filled('q') || request()->filled('kategori_id'));

        $lokasiNama = 'PT Lauwba Techno Indonesia';
        $lokasiAlamat = 'Perumahan Lembayung Nomor 8, Gamping, Sleman, Yogyakarta';
    @endphp

    <nav class="navbar navbar-expand-lg navbar-lh sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-5 text-dark text-decoration-none me-2" href="{{ $katalogUrl }}">
                <span class="brand-badge">
                    <i class="bi bi-award-fill"></i>
                </span>
                <span>Pelatihan<span class="text-lh-primary">Skill</span></span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navPelatihanSkill">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navPelatihanSkill">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1 align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link nav-link-lh {{ ($isKatalogPage && !$hasFilterQuery) ? 'is-active' : '' }}"
                           data-nav-section="beranda"
                           href="{{ $isHome ? '#top' : $katalogUrl }}"
                           @if ($isHome) onclick="event.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' });" @endif>
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-lh {{ ($isDetail || ($isKatalogPage && $hasFilterQuery)) ? 'is-active' : '' }}"
                           data-nav-section="katalog"
                           href="{{ $isHome ? '#katalog' : $katalogUrl . '#katalog' }}">
                            Pelatihan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-lh"
                           data-nav-section="instruktur"
                           href="{{ $isHome ? '#instruktur' : $katalogUrl . '#instruktur' }}">
                            Instruktur
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-lh"
                           data-nav-section="alur-cash"
                           href="{{ $isHome ? '#alur-cash' : $katalogUrl . '#alur-cash' }}">
                            Alur Pendaftaran
                        </a>
                    </li>

                    @auth
                        @if (Auth::user()->role === 'Peserta')
                            <li class="nav-item">
                                <a class="nav-link nav-link-lh {{ $isPelatihanSaya ? 'is-active' : '' }}"
                                   data-nav-section="pelatihan-saya"
                                   href="{{ $isKatalogPage ? '#pelatihan-saya' : route('peserta.pendaftaran.index') }}">
                                    Pelatihan Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-link-lh {{ $isSertifikat ? 'is-active' : '' }}"
                                   data-nav-section="sertifikat-saya"
                                   href="{{ $isKatalogPage ? '#sertifikat-saya' : route('peserta.sertifikat.index') }}">
                                    Sertifikat
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex flex-wrap flex-lg-nowrap align-items-center gap-2 ms-lg-2">
                    @auth
                        <div class="dropdown">
                            <button class="user-pill-lh dropdown-toggle d-inline-flex align-items-center gap-2"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <i class="bi bi-person-circle text-lh-primary fs-6"></i>
                                <span>{{ Auth::user()->name }}</span>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-lh mt-2">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-bold small text-dark">{{ Auth::user()->name }}</div>
                                    <div class="text-muted" style="font-size: 0.78rem;">{{ Auth::user()->email }}</div>
                                </li>
                                <li class="pt-1">
                                    <button type="button"
                                            class="dropdown-item rounded-3 py-2 text-danger fw-semibold d-flex align-items-center gap-2"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalKonfirmasiLogout">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span>Keluar</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-lh-outline btn-sm">Masuk</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-lh-primary btn-sm">Daftar</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="grow">
        @yield('content')
    </main>

    @auth
        <div class="modal fade" id="modalKonfirmasiLogout" tabindex="-1" aria-labelledby="modalKonfirmasiLogoutLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-body p-4 text-center">
                        <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger" style="width: 52px; height: 52px; font-size: 1.35rem;">
                            <i class="bi bi-box-arrow-right"></i>
                        </div>
                        <h6 class="fw-bold mb-1" id="modalKonfirmasiLogoutLabel">Konfirmasi Keluar</h6>
                        <p class="text-muted small mb-4">
                            Yakin ingin keluar dari akun ini?
                        </p>
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-lh-outline btn-sm px-3" data-bs-dismiss="modal">
                                Batal
                            </button>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 fw-semibold">
                                    Ya, Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endauth

    <footer class="bg-light border-top py-4 mt-5">
        <div class="container d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3 small text-muted">
            <div>
                <i class="bi bi-geo-alt-fill text-lh-primary me-1"></i>
                <strong class="text-dark">{{ $lokasiNama }}</strong> &mdash; {{ $lokasiAlamat }}
            </div>

            <div class="text-lg-end shrink-0">
                <strong class="text-dark">PelatihanSkill</strong> &copy; {{ date('Y') }}
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if ($isKatalogPage)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const sectionLinks = document.querySelectorAll('.nav-link-lh[data-nav-section]');
                const targets = [
                    { key: 'sertifikat-saya', el: document.getElementById('sertifikat-saya') },
                    { key: 'pelatihan-saya', el: document.getElementById('pelatihan-saya') },
                    { key: 'alur-cash', el: document.getElementById('alur-cash') },
                    { key: 'instruktur', el: document.getElementById('instruktur') },
                    { key: 'katalog', el: document.getElementById('katalog') },
                ].filter(item => item.el);

                function setActiveKey(activeKey) {
                    sectionLinks.forEach(link => {
                        link.classList.toggle('is-active', link.getAttribute('data-nav-section') === activeKey);
                    });
                }

                function updateScrollSpy() {
                    const scrollPos = window.scrollY + Math.min(220, window.innerHeight * 0.35);
                    let currentKey = 'beranda';

                    for (const t of targets) {
                        if (t.el.offsetTop <= scrollPos) {
                            currentKey = t.key;
                            break;
                        }
                    }
                    setActiveKey(currentKey);
                }

                window.addEventListener('scroll', updateScrollSpy, { passive: true });
                updateScrollSpy();
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>