<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PelatihanSkill</title>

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

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--lh-ink);
            background: radial-gradient(circle at top right, #e6f9ed 0%, #f4fbf7 55%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 1.5rem 0;
        }

        .brand-badge {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #16a34a 0%, #0d9488 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .badge-lh {
            background-color: var(--lh-primary-soft);
            color: var(--lh-primary-dark);
            font-weight: 700;
            border-radius: 999px;
            padding: 0.42rem 0.95rem;
            font-size: 0.8rem;
        }

        .text-lh-primary {
            color: var(--lh-primary) !important;
        }

        .card-lh {
            border: 1px solid #e2e8f0;
            border-radius: 1.15rem;
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.06);
        }

        .btn-lh-primary {
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.65rem 1.35rem;
        }

        .btn-lh-primary:hover {
            color: #fff;
            filter: brightness(1.04);
        }

        .link-lh {
            color: var(--lh-primary-dark);
            font-weight: 600;
            text-decoration: none;
        }

        .link-lh:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center g-4">
            <div class="col-lg-5 d-none d-lg-block">
                <a href="{{ route('login') }}" class="d-inline-flex align-items-center gap-2 fw-bold fs-4 text-dark text-decoration-none mb-3">
                    <span class="brand-badge">
                        <i class="bi bi-award-fill"></i>
                    </span>
                    <span>Pelatihan<span class="text-lh-primary">Skill</span></span>
                </a>

                <div class="mb-2">
                    <span class="badge-lh d-inline-block">
                        <i class="bi bi-shield-check me-1"></i> Portal Pelatihan &amp; Praktik PKL
                    </span>
                </div>

                <h1 class="display-6 fw-bold lh-sm mb-3">
                    Masuk untuk Mengakses <span class="text-lh-primary">Program Pelatihan</span>
                </h1>
                <p class="text-secondary mb-0">
                    Peserta akan diarahkan ke katalog &amp; kelas pelatihan, sedangkan Admin dan Instruktur masuk ke panel pengelolaan masing-masing.
                </p>
            </div>

            <div class="col-md-8 col-lg-5">
                <div class="card card-lh bg-white p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span class="brand-badge mx-auto mb-2">
                            <i class="bi bi-award-fill"></i>
                        </span>
                        <h2 class="h4 fw-bold mb-1">Masuk ke PelatihanSkill</h2>
                        <p class="text-muted small mb-0">Silakan masukkan email dan kata sandi akun Anda</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show small rounded-3" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show small rounded-3" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                                   placeholder="nama@email.com"
                                   required
                                   autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror"
                                   placeholder="Masukkan kata sandi"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-lh-primary w-100 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </button>
                    </form>

                    <hr class="my-4">

                    <p class="text-center small text-muted mb-0">
                        Belum punya akun peserta?
                        <a href="{{ route('register') }}" class="link-lh">Daftar di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>