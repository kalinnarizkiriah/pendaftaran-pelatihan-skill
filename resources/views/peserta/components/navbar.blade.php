<nav class="navbar navbar-expand-lg front-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            Pelatihan Skill
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#frontNavbar" aria-controls="frontNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="frontNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') || request()->routeIs('peserta.katalog*') ? 'active' : '' }}"
                       href="{{ url('/') }}">
                        Katalog Pelatihan
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('peserta.pendaftaran*') ? 'active' : '' }}"
                           href="{{ route('peserta.pendaftaran.index') }}">
                            Pelatihan Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('peserta.sertifikat*') ? 'active' : '' }}"
                           href="{{ route('peserta.sertifikat.index') }}">
                            Sertifikat
                        </a>
                    </li>
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="small text-muted d-none d-md-inline">
                        Halo, <strong>{{ auth()->user()->name }}</strong>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-lh-primary">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>