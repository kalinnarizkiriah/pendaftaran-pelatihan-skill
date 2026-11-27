@extends('admin.index')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')
<!-- Kartu Ringkasan Statistik -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Total Kategori</div>
                    <h3 class="fw-bold mb-0">{{ $totalKategori }}</h3>
                </div>
                <div class="rounded-3 p-3" style="background-color: #e6f4ea; color: #166534;">
                    <i class="bi bi-tags-fill fs-4"></i>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-3">
                <a href="{{ route('admin.kategori.index') }}" class="small text-decoration-none fw-semibold" style="color: #15803d;">
                    Lihat Kategori <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Program Pelatihan</div>
                    <h3 class="fw-bold mb-0">{{ $totalPelatihan }}</h3>
                </div>
                <div class="rounded-3 p-3" style="background-color: #e6f4ea; color: #166534;">
                    <i class="bi bi-journal-bookmark-fill fs-4"></i>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-3">
                <a href="{{ route('admin.pelatihan.index') }}" class="small text-decoration-none fw-semibold" style="color: #15803d;">
                    Lihat Pelatihan <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Total Pendaftaran</div>
                    <h3 class="fw-bold mb-0">{{ $totalPendaftaran }}</h3>
                </div>
                <div class="rounded-3 p-3" style="background-color: #e6f4ea; color: #166534;">
                    <i class="bi bi-clipboard-check-fill fs-4"></i>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-3">
                <a href="{{ route('admin.pendaftaran.index') }}" class="small text-decoration-none fw-semibold" style="color: #15803d;">
                    Kelola Pendaftaran <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Sertifikat Terbit</div>
                    <h3 class="fw-bold mb-0">{{ $totalSertifikat }}</h3>
                </div>
                <div class="rounded-3 p-3" style="background-color: #e6f4ea; color: #166534;">
                    <i class="bi bi-award-fill fs-4"></i>
                </div>
            </div>
            <div class="card-footer bg-white border-0 pt-0 pb-3">
                <a href="{{ route('admin.sertifikat.index') }}" class="small text-decoration-none fw-semibold" style="color: #15803d;">
                    Lihat Sertifikat <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Tambahan (Peserta & Instruktur) -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background-color: #f2fbf5; color: #166534;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Peserta Terdaftar</div>
                    <div class="h5 fw-bold mb-0">{{ $totalPeserta }} Peserta</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3" style="background-color: #f2fbf5; color: #166534;">
                    <i class="bi bi-person-workspace fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Instruktur</div>
                    <div class="h5 fw-bold mb-0">{{ $totalInstruktur }} Instruktur</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Pendaftaran Terbaru -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-semibold">Pendaftaran Pelatihan Terbaru</h5>
            <small class="text-muted">5 pengajuan pendaftaran kelas pelatihan terakhir</small>
        </div>
        <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-primary btn-sm">
            Semua Pendaftaran
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th>Nama Peserta</th>
                        <th>Program Pelatihan</th>
                        <th class="text-nowrap">Tanggal Daftar</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftaranTerbaru as $pendaftaran)
                        @php
                            $status = $pendaftaran->status ?? 'Menunggu';
                            $badgeClass = match (strtolower($status)) {
                                'diterima', 'disetujui', 'aktif', 'lunas' => 'bg-success',
                                'ditolak', 'dibatalkan', 'batal' => 'bg-danger',
                                default => 'bg-warning text-dark',
                            };
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $pendaftaran->peserta->user->name ?? '-' }}</td>
                            <td>{{ $pendaftaran->pelatihan->judul ?? $pendaftaran->pelatihan->nama ?? '-' }}</td>
                            <td class="text-nowrap small text-muted">
                                {{ $pendaftaran->created_at ? $pendaftaran->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada data pendaftaran pelatihan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection