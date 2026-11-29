@extends('layouts.learnhub')

@section('title', ($pelatihan->judul ?? 'Detail Pelatihan') . ' — LearnHub')

@section('content')
    @php
        $kuotaMaks = !is_null($pelatihan->kuota) ? (int) $pelatihan->kuota : null;
        $jumlahDiterima = isset($pelatihan->peserta_diterima_count)
            ? (int) $pelatihan->peserta_diterima_count
            : (method_exists($pelatihan, 'pendaftarans')
                ? $pelatihan->pendaftarans->where('status', 'Diterima')->count()
                : 0);
        $sisaKuota = !is_null($kuotaMaks) ? max(0, $kuotaMaks - $jumlahDiterima) : null;
        $kuotaPenuh = !is_null($sisaKuota) && $sisaKuota <= 0;
        $statusAsli = $pelatihan->status ?? 'Dibuka';
    @endphp

    <section class="bg-lh-soft py-4 border-bottom">
        <div class="container">
            <nav aria-label="breadcrumb" class="small mb-2">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-lh-primary text-decoration-none">Katalog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $pelatihan->judul }}</li>
                </ol>
            </nav>
            <h1 class="h2 fw-bold mb-1">{{ $pelatihan->judul }}</h1>
            <p class="text-muted mb-0">Informasi lengkap jadwal, kuota, instruktur, dan pendaftaran program.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="bg-white rounded-4 border p-4 shadow-sm">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge-lh">
                                <i class="bi bi-tag me-1"></i> {{ $pelatihan->kategori->nama ?? 'Umum' }}
                            </span>
                            @if ($kuotaPenuh)
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">
                                    Penuh
                                </span>
                            @elseif ($statusAsli !== 'Dibuka')
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">
                                    {{ $statusAsli }}
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                    Dibuka
                                </span>
                            @endif
                        </div>

                        <h4 class="fw-bold mb-3">{{ $pelatihan->judul }}</h4>

                        @if (!empty($pelatihan->instruktur->keahlian))
                            <p class="text-muted small mb-3">
                                <strong>Bidang Keahlian Instruktur:</strong> {{ $pelatihan->instruktur->keahlian }}
                            </p>
                        @endif

                        @if (!empty($pelatihan->instruktur->bio))
                            <p class="text-muted mb-4">{{ $pelatihan->instruktur->bio }}</p>
                        @endif

                        <div class="row g-3 small">
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-lh-soft border">
                                    <div class="text-muted mb-1"><i class="bi bi-person-badge me-1"></i> Instruktur</div>
                                    <div class="fw-semibold text-dark">{{ $pelatihan->instruktur->user->name ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-lh-soft border">
                                    <div class="text-muted mb-1"><i class="bi bi-people me-1"></i> Kuota Peserta</div>
                                    <div class="fw-semibold text-dark">
                                        @if (is_null($kuotaMaks))
                                            -
                                        @elseif ($kuotaPenuh)
                                            <span class="text-danger">Penuh ({{ $jumlahDiterima }}/{{ $kuotaMaks }} Peserta)</span>
                                        @else
                                            Tersisa {{ $sisaKuota }} dari {{ $kuotaMaks }} Peserta
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-lh-soft border">
                                    <div class="text-muted mb-1"><i class="bi bi-calendar-event me-1"></i> Tanggal Pelaksanaan</div>
                                    <div class="fw-semibold text-dark">
                                        {{ $pelatihan->tanggal_mulai ?? '-' }} s/d {{ $pelatihan->tanggal_selesai ?? '-' }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-lh-soft border">
                                    <div class="text-muted mb-1"><i class="bi bi-clock me-1"></i> Jadwal Waktu</div>
                                    <div class="fw-semibold text-dark">
                                        {{ $pelatihan->jam_mulai ?? '-' }} - {{ $pelatihan->jam_selesai ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    @php $harga = (float) ($pelatihan->harga ?? 0); @endphp
                    <div class="bg-white rounded-4 border p-4 shadow-sm">
                        <small class="text-muted d-block">Biaya Pelatihan</small>
                        <h3 class="fw-bold text-lh-primary mb-2">
                            {{ $harga > 0 ? 'Rp ' . number_format($harga, 0, ',', '.') : 'Gratis' }}
                        </h3>

                        @if ($harga > 0)
                            <div class="alert alert-light border small text-muted mb-3">
                                <i class="bi bi-cash-coin text-lh-primary me-1"></i>
                                Pembayaran hanya dilayani secara <strong>cash (tunai) langsung di tempat PKL</strong>.
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger small mb-3">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger small mb-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @auth
                            @if (Auth::user()->role === 'Peserta')
                                @if ($sudahDaftar ?? false)
                                    <div class="alert alert-success small mb-3">
                                        Kamu sudah terdaftar pada pelatihan ini.
                                    </div>
                                    <a href="{{ route('peserta.pendaftaran.index') }}" class="btn btn-lh-primary w-100">
                                        Lihat Status Pendaftaran
                                    </a>
                                @elseif ($kuotaPenuh)
                                    <div class="alert alert-danger small mb-3">
                                        Kuota pelatihan ini sudah penuh.
                                    </div>
                                    <button type="button" class="btn btn-secondary rounded-pill w-100 mb-2" disabled>
                                        Kuota Penuh
                                    </button>
                                @else
                                    <form action="{{ route('peserta.pendaftaran.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="pelatihan_id" value="{{ $pelatihan->id }}">
                                        <button type="submit" class="btn btn-lh-primary w-100 mb-2">
                                            Daftar Pelatihan Sekarang
                                        </button>
                                    </form>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-lh-primary w-100 mb-2">
                                Masuk untuk Mendaftar
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-lh-outline w-100">
                                    Buat Akun Peserta
                                </a>
                            @endif
                        @endauth

                        <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill w-100 mt-3">
                            &larr; Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection