@extends('layouts.learnhub')

@section('title', 'Katalog Pelatihan — LearnHub')

@push('styles')
    <style>
        #katalog,
        #instruktur,
        #alur-cash,
        #pelatihan-saya,
        #sertifikat-saya {
            scroll-margin-top: 92px;
        }
    </style>
@endpush

@section('content')
    @php
        $imgBase = 'frontend/learnhub-v1.0.0/src/assets/images/';
        $courseImgs = ['course-img-1.jpg', 'course-img-2.jpg', 'course-img-3.jpg', 'course-img-4.jpg'];
        $avatarImgs = ['avatar-1.jpg', 'avatar-2.jpg', 'avatar-3.jpg', 'avatar-4.jpg', 'avatar-5.jpg', 'avatar-6.jpg'];
        $listPelatihanSaya = $pelatihanSaya ?? ($pendaftarans ?? collect());
        $listSertifikat = $sertifikats ?? collect();
    @endphp

    {{-- Hero Section --}}
    <section class="bg-lh-soft py-5 border-bottom">
        <div class="container py-lg-3">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="badge-lh d-inline-block mb-3">
                        <i class="bi bi-stars me-1"></i> Program Pelatihan Skill
                    </span>
                    <h1 class="display-5 fw-bold lh-sm mb-3">
                        Bangun Skill Siap Kerja <span class="text-lh-primary">Bersama Praktisi</span>
                    </h1>
                    <p class="lead text-secondary mb-4">
                        Daftar kelas pelatihan sesuai jadwal dan kuota yang tersedia. Pembayaran dilakukan secara <strong>tunai langsung di tempat</strong> setelah pendaftaran tercatat di sistem.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="#katalog" class="btn btn-lh-primary">
                            Jelajahi Kelas <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="#alur-cash" class="btn btn-lh-outline">
                            Cara Daftar &amp; Bayar
                        </a>
                    </div>

                    <div class="row g-3 pt-1">
                        <div class="col-4">
                            <div class="p-3 bg-white rounded-3 border text-center">
                                <div class="h4 fw-bold text-lh-primary mb-0">{{ $totalPelatihan ?? 0 }}</div>
                                <small class="text-muted">Kelas Dibuka</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-white rounded-3 border text-center">
                                <div class="h4 fw-bold text-dark mb-0">{{ isset($kategoris) ? $kategoris->count() : 0 }}</div>
                                <small class="text-muted">Kategori</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-white rounded-3 border text-center">
                                <div class="h4 fw-bold text-lh-primary mb-0">{{ $totalSertifikat ?? 0 }}</div>
                                <small class="text-muted">Sertifikat</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="bg-white p-3 rounded-4 border shadow-sm">
                        <img src="{{ asset($imgBase . 'hero-img.jpg') }}"
                             alt="Suasana Pelatihan Skill"
                             class="img-fluid rounded-3 w-100"
                             style="max-height: 410px; object-fit: cover;"
                             onerror="this.src='https://placehold.co/700x420/dcfce7/15803d?text=LearnHub+Pelatihan+Skill';">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Keunggulan Singkat Program --}}
    <section class="py-4 border-bottom bg-white">
        <div class="container">
            <div class="row g-3 small">
                <div class="col-md-4 d-flex align-items-center gap-3">
                    <span class="badge-lh p-3 rounded-3 fs-5"><i class="bi bi-journal-code"></i></span>
                    <div>
                        <div class="fw-bold text-dark">Materi Praktik Terarah</div>
                        <div class="text-muted">Dipandu langsung oleh instruktur sesuai jadwal kelas.</div>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-center gap-3">
                    <span class="badge-lh p-3 rounded-3 fs-5"><i class="bi bi-wallet2"></i></span>
                    <div>
                        <div class="fw-bold text-dark">Bayar Tunai di Tempat</div>
                        <div class="text-muted">Tanpa pembayaran online; bayar langsung saat datang ke lokasi pelatihan.</div>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-center gap-3">
                    <span class="badge-lh p-3 rounded-3 fs-5"><i class="bi bi-award"></i></span>
                    <div>
                        <div class="fw-bold text-dark">Absensi, Nilai &amp; Sertifikat</div>
                        <div class="text-muted">Progres kehadiran, penilaian, dan sertifikat terpantau di akun.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Katalog Pelatihan --}}
    <section id="katalog" class="py-5">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
                <div>
                    <span class="badge-lh mb-2 d-inline-block">KATALOG PROGRAM</span>
                    <h2 class="fw-bold mb-1">Pelatihan yang <span class="text-lh-primary">Sedang Dibuka</span></h2>
                    <p class="text-muted mb-0">Temukan program sesuai bidang keahlian dan jadwal luangmu.</p>
                </div>
            </div>

            {{-- Form Filter & Cari --}}
            <div class="bg-white rounded-4 border p-3 p-md-4 shadow-sm mb-4">
                <form id="formFilterKatalog" action="{{ route('home') }}#katalog" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text"
                                   name="q"
                                   value="{{ request('q') }}"
                                   class="form-control border-start-0 ps-0"
                                   placeholder="Cari nama atau topik pelatihan...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select name="kategori_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoris ?? [] as $kategori)
                                <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-lh-primary">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>

            {{-- Grid Kartu Pelatihan --}}
            <div class="row g-4">
                @forelse ($pelatihans ?? [] as $index => $pelatihan)
                    @php
                        $harga = (float) ($pelatihan->harga ?? 0);
                        $thumb = $courseImgs[$index % count($courseImgs)];
                        $jamMulai = $pelatihan->jam_mulai ? \Illuminate\Support\Str::substr($pelatihan->jam_mulai, 0, 5) : '-';
                        $jamSelesai = $pelatihan->jam_selesai ? \Illuminate\Support\Str::substr($pelatihan->jam_selesai, 0, 5) : '-';

                        $kuotaMaks = !is_null($pelatihan->kuota) ? (int) $pelatihan->kuota : null;
                        $jumlahDiterima = isset($pelatihan->peserta_diterima_count)
                            ? (int) $pelatihan->peserta_diterima_count
                            : (method_exists($pelatihan, 'pendaftarans')
                                ? $pelatihan->pendaftarans->where('status', 'Diterima')->count()
                                : 0);

                        $sisaKuota = !is_null($kuotaMaks) ? max(0, $kuotaMaks - $jumlahDiterima) : null;
                        $kuotaPenuh = !is_null($sisaKuota) && $sisaKuota <= 0;
                        $statusAsli = $pelatihan->status ?? 'Dibuka';

                        if ($kuotaPenuh) {
                            $labelStatus = 'Penuh';
                            $badgeClass = 'bg-danger-subtle text-danger';
                        } elseif ($statusAsli !== 'Dibuka') {
                            $labelStatus = $statusAsli;
                            $badgeClass = 'bg-secondary-subtle text-secondary';
                        } else {
                            $labelStatus = 'Dibuka';
                            $badgeClass = 'bg-success-subtle text-success';
                        }
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-lh h-100 overflow-hidden bg-white">
                            <img src="{{ asset($imgBase . $thumb) }}"
                                 alt="{{ $pelatihan->judul }}"
                                 class="w-100"
                                 style="height: 190px; object-fit: cover;"
                                 onerror="this.src='https://placehold.co/600x300/dcfce7/15803d?text=Pelatihan';">

                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <span class="badge-lh">{{ $pelatihan->kategori->nama ?? 'Umum' }}</span>
                                    <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2">
                                        {{ $labelStatus }}
                                    </span>
                                </div>

                                <h5 class="card-title fw-bold mb-2">{{ $pelatihan->judul }}</h5>

                                @if (!empty($pelatihan->deskripsi))
                                    <p class="small text-muted mb-3">
                                        {{ \Illuminate\Support\Str::limit($pelatihan->deskripsi, 100) }}
                                    </p>
                                @endif

                                <div class="small text-secondary mb-2">
                                    <i class="bi bi-person-badge text-lh-primary me-1"></i>
                                    Instruktur: <strong>{{ $pelatihan->instruktur->user->name ?? 'Instruktur Pelatihan' }}</strong>
                                </div>

                                <div class="small text-secondary mb-2">
                                    <i class="bi bi-calendar3 text-lh-primary me-1"></i>
                                    {{ $pelatihan->tanggal_mulai ?? '-' }} s/d {{ $pelatihan->tanggal_selesai ?? '-' }}
                                </div>

                                <div class="small text-secondary mb-3 grow">
                                    <i class="bi bi-clock text-lh-primary me-1"></i>
                                    {{ $jamMulai }} - {{ $jamSelesai }} WIB
                                    @if (!is_null($kuotaMaks))
                                        <span class="ms-2">
                                            <i class="bi bi-people text-lh-primary me-1"></i>
                                            @if ($kuotaPenuh)
                                                <strong class="text-danger">Kuota Penuh</strong>
                                            @else
                                                Sisa Kuota <strong>{{ $sisaKuota }}</strong> peserta
                                            @endif
                                        </span>
                                    @endif
                                </div>

                                <hr class="my-2">

                                <div class="d-flex justify-content-between align-items-center pt-2">
                                    <div>
                                        <small class="text-muted d-block">
                                            {{ $harga > 0 ? 'Biaya • Tunai di tempat' : 'Biaya Program' }}
                                        </small>
                                        <span class="fw-bold fs-6 text-lh-primary">
                                            {{ $harga > 0 ? 'Rp ' . number_format($harga, 0, ',', '.') : 'Gratis' }}
                                        </span>
                                    </div>
                                    <a href="{{ route('peserta.pelatihan.show', $pelatihan->id) }}" class="btn btn-lh-primary btn-sm px-3">
                                        Detail Kelas
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-white rounded-4 border text-center py-5 text-muted">
                            <i class="bi bi-search fs-2 text-lh-primary d-block mb-2"></i>
                            Tidak ada pelatihan yang cocok dengan pencarian atau filter saat ini.
                        </div>
                    </div>
                @endforelse
            </div>

            @if (isset($pelatihans) && method_exists($pelatihans, 'links'))
                <div class="mt-4 d-flex justify-content-center">
                    {{ $pelatihans->links() }}
                </div>
            @endif
        </div>
    </section>

    {{-- Daftar Instruktur --}}
    <section id="instruktur" class="py-5 bg-white border-top">
        <div class="container">
            <div class="text-center mb-4">
                <span class="badge-lh mb-2 d-inline-block">INSTRUKTUR PELATIHAN</span>
                <h2 class="fw-bold mb-1">Kenali <span class="text-lh-primary">Tim Instruktur</span></h2>
                <p class="text-muted mb-0">Pengampu materi beserta bidang keahlian, pengalaman, dan kelas yang dilatihkan.</p>
            </div>

            <div class="row g-4">
                @forelse ($instrukturs ?? [] as $index => $instruktur)
                    @php
                        $avatar = $avatarImgs[$index % count($avatarImgs)];
                        $namaInstruktur = $instruktur->user->name ?? 'Instruktur Pelatihan';
                        $bidangDilatih = $instruktur->keahlian
                            ?: ($instruktur->pelatihans->pluck('kategori.nama')->filter()->unique()->implode(', ') ?: 'Pelatihan Praktik');
                        $pengalaman = $instruktur->pengalaman
                            ?? $instruktur->bio
                            ?? 'Berpengalaman membimbing praktik langsung dan evaluasi peserta pelatihan di kelas.';
                        $kelasDiampu = $instruktur->pelatihans->pluck('judul')->filter()->unique()->implode(', ');
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-lh h-100 bg-white p-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="{{ asset($imgBase . 'avatar/' . $avatar) }}"
                                     alt="{{ $namaInstruktur }}"
                                     class="rounded-circle border shrink-0"
                                     style="width: 72px; height: 72px; object-fit: cover;"
                                     onerror="this.src='https://placehold.co/80x80/dcfce7/15803d?text=IN';">
                                <div>
                                    <h5 class="fw-bold mb-1">{{ $namaInstruktur }}</h5>
                                    <span class="badge-lh d-inline-block">
                                        <i class="bi bi-award-fill me-1"></i>Melatih: {{ $bidangDilatih }}
                                    </span>
                                </div>
                            </div>

                            <div class="small text-secondary mb-3 grow">
                                <strong class="text-dark d-block mb-1">Pengalaman:</strong>
                                {{ \Illuminate\Support\Str::limit($pengalaman, 150) }}
                            </div>

                            <div class="pt-2 border-top small text-muted d-flex flex-column gap-1">
                                @if (!empty($kelasDiampu))
                                    <div>
                                        <i class="bi bi-journal-text text-lh-primary me-1"></i>
                                        <span>Program: <strong class="text-dark">{{ $kelasDiampu }}</strong></span>
                                    </div>
                                @endif
                                @if (!empty($instruktur->no_telepon))
                                    <div>
                                        <i class="bi bi-telephone text-lh-primary me-1"></i>
                                        <span>Kontak: {{ $instruktur->no_telepon }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-lh-soft rounded-4 border text-center py-4 text-muted">
                            Belum ada data instruktur aktif yang ditampilkan.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Alur Pendaftaran & Pembayaran Tunai di Tempat --}}
    <section id="alur-cash" class="py-5 bg-lh-soft border-top">
        <div class="container">
            <div class="text-center mb-4">
                <span class="badge-lh mb-2 d-inline-block">ALUR PENDAFTARAN</span>
                <h2 class="fw-bold">Daftar Online, <span class="text-lh-primary">Bayar Tunai di Tempat</span></h2>
                <p class="text-muted mb-0">Langkah sederhana mulai dari pengajuan pendaftaran hingga mengikuti kelas.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card card-lh h-100 p-4 bg-white">
                        <span class="badge-lh align-self-start mb-3">01 • Pendaftaran</span>
                        <h5 class="fw-bold">Pilih Kelas &amp; Ajukan Daftar</h5>
                        <p class="small text-muted mb-0">
                            Masuk ke akun peserta, buka detail pelatihan yang ingin diikuti, lalu klik daftar selama kuota masih tersedia.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-lh h-100 p-4 bg-white">
                        <span class="badge-lh align-self-start mb-3">02 • Pembayaran Tunai</span>
                        <h5 class="fw-bold">Datang &amp; Bayar Tunai di Tempat</h5>
                        <p class="small text-muted mb-0">
                            Lakukan pembayaran secara <strong>tunai (cash) langsung di tempat</strong> agar admin dapat mengonfirmasi status pendaftaranmu.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-lh h-100 p-4 bg-white">
                        <span class="badge-lh align-self-start mb-3">03 • Kegiatan &amp; Rekap</span>
                        <h5 class="fw-bold">Ikuti Pelatihan &amp; Cek Hasil</h5>
                        <p class="small text-muted mb-0">
                            Setelah pendaftaran diterima, ikuti sesi kelas dan pantau riwayat absensi, nilai mingguan, nilai akhir, serta sertifikat.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Pelatihan Saya & Sertifikat --}}
    @auth
        @if (Auth::user()->role === 'Peserta')
            <section id="pelatihan-saya" class="py-5 bg-white border-top">
                <div class="container">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
                        <div>
                            <span class="badge-lh mb-2 d-inline-block">PELATIHAN SAYA</span>
                            <h2 class="fw-bold mb-1">Kelas &amp; <span class="text-lh-primary">Pendaftaran Saya</span></h2>
                            <p class="text-muted mb-0">Pantau status pendaftaran, pembayaran tunai di tempat, absensi, dan nilai.</p>
                        </div>
                        <a href="{{ route('peserta.pendaftaran.index') }}" class="btn btn-lh-outline btn-sm align-self-start align-self-md-center">
                            Kelola Pelatihan Saya <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>

                    @if (isset($listPelatihanSaya) && count($listPelatihanSaya) > 0)
                        <div class="row g-4">
                            @foreach ($listPelatihanSaya as $item)
                                @php
                                    $judulKelas = $item->pelatihan->judul ?? $item->pelatihan->nama_pelatihan ?? $item->judul ?? 'Program Pelatihan';
                                    $statusKelas = $item->status ?? 'Terdaftar';
                                @endphp
                                <div class="col-md-6 col-lg-4">
                                    <div class="card card-lh h-100 bg-white p-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge-lh">{{ $statusKelas }}</span>
                                            <i class="bi bi-journal-check text-lh-primary fs-5"></i>
                                        </div>
                                        <h5 class="fw-bold mb-2">{{ $judulKelas }}</h5>
                                        <p class="small text-muted mb-3">
                                            Jadwal: {{ $item->pelatihan->tanggal_mulai ?? '-' }} s/d {{ $item->pelatihan->tanggal_selesai ?? '-' }}
                                        </p>
                                        <div class="mt-auto">
                                            <a href="{{ route('peserta.pendaftaran.index') }}" class="btn btn-lh-primary btn-sm px-3">
                                                Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="card card-lh bg-lh-soft p-4 text-center">
                            <p class="text-muted small mb-3">Belum ada pelatihan yang kamu daftarkan. Pilih kelas di katalog lalu ajukan pendaftaran.</p>
                            <div>
                                <a href="{{ route('peserta.pendaftaran.index') }}" class="btn btn-lh-outline btn-sm px-3">
                                    Buka Halaman Pelatihan Saya
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </section>

            <section id="sertifikat-saya" class="py-5 bg-lh-soft border-top">
                <div class="container">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
                        <div>
                            <span class="badge-lh mb-2 d-inline-block">SERTIFIKAT</span>
                            <h2 class="fw-bold mb-1">Sertifikat <span class="text-lh-primary">Kelulusan</span></h2>
                            <p class="text-muted mb-0">Sertifikat resmi yang diterbitkan setelah pelatihan yang kamu ikuti selesai.</p>
                        </div>
                        <a href="{{ route('peserta.sertifikat.index') }}" class="btn btn-lh-outline btn-sm align-self-start align-self-md-center">
                            Semua Sertifikat <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>

                    @if (isset($listSertifikat) && count($listSertifikat) > 0)
                        <div class="row g-4">
                            @foreach ($listSertifikat as $sertifikat)
                                @php
                                    $nomorSertifikat = $sertifikat->nomor_sertifikat ?? $sertifikat->kode_sertifikat ?? '-';
                                    $namaPelatihan = $sertifikat->pendaftaran->pelatihan->judul
                                        ?? $sertifikat->pendaftaran->pelatihan->nama_pelatihan
                                        ?? $sertifikat->pelatihan->judul
                                        ?? 'Program Pelatihan';
                                @endphp
                                <div class="col-md-6 col-lg-4">
                                    <div class="card card-lh h-100 bg-white p-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge-lh">No: {{ $nomorSertifikat }}</span>
                                            <i class="bi bi-award-fill text-lh-primary fs-5"></i>
                                        </div>
                                        <h5 class="fw-bold mb-2">{{ $namaPelatihan }}</h5>
                                        <p class="small text-muted mb-3">
                                            Tanggal Terbit: {{ $sertifikat->tanggal_terbit ?? ($sertifikat->created_at ? $sertifikat->created_at->format('d M Y') : '-') }}
                                        </p>
                                        <div class="mt-auto">
                                            <a href="{{ route('peserta.sertifikat.index') }}" class="btn btn-lh-primary btn-sm px-3">
                                                Lihat Sertifikat
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="card card-lh bg-white p-4 text-center">
                            <p class="text-muted small mb-3">Belum ada sertifikat yang diterbitkan untuk akunmu saat ini.</p>
                            <div>
                                <a href="{{ route('peserta.sertifikat.index') }}" class="btn btn-lh-outline btn-sm px-3">
                                    Buka Halaman Sertifikat
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        @endif
    @endauth
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterForm = document.getElementById('formFilterKatalog');
            const savedScrollY = sessionStorage.getItem('katalogFilterScrollY');

            if (savedScrollY !== null && window.location.hash === '#katalog') {
                sessionStorage.removeItem('katalogFilterScrollY');
                const htmlEl = document.documentElement;
                const prevBehavior = htmlEl.style.scrollBehavior;
                htmlEl.style.scrollBehavior = 'auto';
                window.scrollTo(0, parseInt(savedScrollY, 10));
                requestAnimationFrame(() => {
                    htmlEl.style.scrollBehavior = prevBehavior || '';
                });
            }

            if (filterForm) {
                filterForm.addEventListener('submit', function () {
                    sessionStorage.setItem('katalogFilterScrollY', String(window.scrollY));
                });
            }
        });
    </script>
@endpush