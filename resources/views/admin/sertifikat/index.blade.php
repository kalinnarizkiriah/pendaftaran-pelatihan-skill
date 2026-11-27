@extends('admin.index')

@section('title', 'Sertifikat Peserta')
@section('page-title', 'Manajemen Sertifikat Peserta')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 border-0 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
        <div>
            <h5 class="mb-0 fw-bold text-dark">Daftar Sertifikat Terbit</h5>
            <small class="text-muted">Riwayat sertifikat yang telah dikeluarkan oleh admin</small>
        </div>
        <a href="{{ route('admin.sertifikat.create') }}" class="btn btn-success btn-sm px-3 py-2 fw-semibold">
            <i class="bi bi-plus-lg me-1"></i> Tambah Sertifikat
        </a>
    </div>

    <div class="card-body px-4 pb-4 pt-1">
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-3">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="60">NO</th>
                        <th>NOMOR SERTIFIKAT</th>
                        <th>PESERTA</th>
                        <th>PELATIHAN</th>
                        <th width="160" class="text-center">GAMBAR SERTIFIKAT</th>
                        <th>TANGGAL TERBIT</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sertifikats ?? [] as $index => $sertifikat)
                        @php
                            $pesertaNama = $sertifikat->pendaftaran->peserta->user->name
                                ?? $sertifikat->pendaftaran->peserta->name
                                ?? '-';
                            $pelatihanNama = $sertifikat->pendaftaran->pelatihan->nama_pelatihan
                                ?? $sertifikat->pendaftaran->pelatihan->judul
                                ?? '-';
                            $tanggalTerbit = $sertifikat->tanggal_terbit
                                ? \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d/m/Y')
                                : '-';

                            $rawFile = $sertifikat->file ?? null;
                            $fileUrl = null;

                            if (!empty($rawFile)) {
                                $cleanedPath = ltrim(str_replace('public/', '', $rawFile), '/');
                                $fileUrl = \Illuminate\Support\Str::startsWith($rawFile, ['http://', 'https://'])
                                    ? $rawFile
                                    : asset('storage/' . $cleanedPath);
                            }
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $sertifikat->nomor_sertifikat ?? '-' }}</td>
                            <td>{{ $pesertaNama }}</td>
                            <td>{{ $pelatihanNama }}</td>
                            <td class="text-center">
                                @if ($fileUrl)
                                    <button type="button"
                                            class="btn btn-sm p-1 border-0 bg-transparent"
                                            data-bs-toggle="modal"
                                            data-bs-target="#previewSertifikatModal{{ $sertifikat->id }}"
                                            title="Lihat Gambar Sertifikat">
                                        <img src="{{ $fileUrl }}"
                                             alt="Sertifikat {{ $sertifikat->nomor_sertifikat }}"
                                             class="rounded border shadow-sm"
                                             style="width: 96px; height: 64px; object-fit: cover;">
                                    </button>
                                @else
                                    <span class="badge text-bg-light border text-muted">Belum ada file</span>
                                @endif
                            </td>
                            <td>{{ $tanggalTerbit }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada sertifikat yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@foreach ($sertifikats ?? [] as $sertifikat)
    @php
        $rawFile = $sertifikat->file ?? null;
        $fileUrl = null;

        if (!empty($rawFile)) {
            $cleanedPath = ltrim(str_replace('public/', '', $rawFile), '/');
            $fileUrl = \Illuminate\Support\Str::startsWith($rawFile, ['http://', 'https://'])
                ? $rawFile
                : asset('storage/' . $cleanedPath);
        }
    @endphp

    @if ($fileUrl)
        <div class="modal fade" id="previewSertifikatModal{{ $sertifikat->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                    <div class="modal-header border-bottom py-3 px-4">
                        <h6 class="modal-title fw-bold mb-0">
                            Sertifikat &mdash; {{ $sertifikat->nomor_sertifikat ?? '-' }}
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-4 text-center bg-light">
                        <img src="{{ $fileUrl }}"
                             alt="Sertifikat {{ $sertifikat->nomor_sertifikat }}"
                             class="img-fluid rounded border bg-white"
                             style="max-height: 70vh; object-fit: contain;">
                    </div>
                    <div class="modal-footer border-top px-4 py-3 bg-white d-flex justify-content-between">
                        <a href="{{ $fileUrl }}"
                           target="_blank"
                           rel="noopener"
                           class="btn btn-sm btn-outline-success">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Ukuran Penuh
                        </a>
                        <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach
@endsection