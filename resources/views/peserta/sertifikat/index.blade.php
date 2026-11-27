@extends('layouts.learnhub')

@section('title', 'Sertifikat Saya — LearnHub')

@section('content')
    <section class="bg-lh-soft py-4 border-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Sertifikat <span class="text-lh-primary">Pelatihan</span></h1>
                <p class="text-muted small mb-0">
                    Pantau sertifikat resmi dari pelatihan yang telah selesai diikuti pada menu Pelatihan Saya.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 shrink-0">
                <a href="{{ route('home') }}#sertifikat-saya" class="btn btn-lh-primary btn-sm px-3 py-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Sertifikat
                </a>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="card card-lh bg-white overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <div>
                        <h5 class="fw-bold mb-0">Daftar Sertifikat Diterbitkan</h5>
                        <small class="text-muted">Alur: Daftar &amp; Bayar Tunai di Tempat &rarr; Ikuti Pelatihan &rarr; Sertifikat Terbit</small>
                    </div>
                    <span class="badge-lh align-self-start align-self-md-center">
                        Total: {{ isset($sertifikats) ? $sertifikats->count() : 0 }} Sertifikat
                    </span>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">
                        @forelse ($sertifikats ?? [] as $sertifikat)
                            @php
                                $nomor = $sertifikat->nomor_sertifikat ?? $sertifikat->kode_sertifikat ?? '-';
                                $pelatihanNama = $sertifikat->pendaftaran->pelatihan->nama_pelatihan
                                    ?? $sertifikat->pendaftaran->pelatihan->judul
                                    ?? $sertifikat->pelatihan->nama_pelatihan
                                    ?? 'Program Pelatihan';
                                $tglTerbit = $sertifikat->tanggal_terbit ?? ($sertifikat->created_at ? $sertifikat->created_at->format('d M Y') : '-');

                                $rawFile = $sertifikat->file ?? null;
                                $fileUrl = null;

                                if (!empty($rawFile)) {
                                    $cleanedPath = preg_replace('#^(public/|storage/)#', '', ltrim((string) $rawFile, '/'));
                                    $fileUrl = \Illuminate\Support\Str::startsWith($rawFile, ['http://', 'https://'])
                                        ? $rawFile
                                        : asset('storage/' . $cleanedPath);
                                }
                            @endphp
                            <div class="col-md-6 col-lg-4">
                                <div class="card card-lh h-100 bg-white p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="badge-lh">No: {{ $nomor }}</span>
                                        <i class="bi bi-patch-check-fill text-lh-primary fs-5"></i>
                                    </div>

                                    @if ($fileUrl)
                                        <div class="mb-3 text-center">
                                            <button type="button"
                                                    class="btn p-0 border-0 bg-transparent w-100"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalSertifikatPeserta{{ $sertifikat->id }}"
                                                    title="Klik untuk memperbesar sertifikat">
                                                <img src="{{ $fileUrl }}"
                                                     alt="Sertifikat {{ $pelatihanNama }}"
                                                     class="img-fluid rounded-3 border w-100"
                                                     style="height: 170px; object-fit: cover;">
                                            </button>
                                        </div>
                                    @endif

                                    <h6 class="fw-bold mb-2">{{ $pelatihanNama }}</h6>

                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top small">
                                        <span class="text-muted">
                                            <i class="bi bi-calendar-check text-lh-primary me-1"></i>
                                            Terbit: <strong>{{ $tglTerbit }}</strong>
                                        </span>
                                        @if ($fileUrl)
                                            <button type="button"
                                                    class="btn btn-sm btn-lh-outline py-1 px-2"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalSertifikatPeserta{{ $sertifikat->id }}">
                                                <i class="bi bi-eye me-1"></i>Lihat
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5 px-3">
                                    <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle bg-lh-soft text-lh-primary" style="width: 60px; height: 60px; font-size: 1.6rem;">
                                        <i class="bi bi-award"></i>
                                    </div>
                                    <h6 class="fw-bold mb-1">Belum ada sertifikat yang diterbitkan untuk akun Anda.</h6>
                                    <p class="text-muted small mb-4">
                                        Setelah mengikuti pelatihan di <strong>Pelatihan Saya</strong> dan program dinyatakan selesai, sertifikat akan tampil di sini.
                                    </p>
                                    <div class="d-flex justify-content-center flex-wrap gap-2">
                                        <a href="{{ route('peserta.pendaftaran.index') }}" class="btn btn-lh-outline btn-sm px-3">
                                            Lihat Pelatihan Saya
                                        </a>
                                        <a href="{{ route('home') }}#katalog" class="btn btn-lh-primary btn-sm px-3">
                                            Jelajahi Katalog
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @foreach ($sertifikats ?? [] as $sertifikat)
        @php
            $nomor = $sertifikat->nomor_sertifikat ?? $sertifikat->kode_sertifikat ?? '-';
            $pelatihanNama = $sertifikat->pendaftaran->pelatihan->nama_pelatihan
                ?? $sertifikat->pendaftaran->pelatihan->judul
                ?? $sertifikat->pelatihan->nama_pelatihan
                ?? 'Program Pelatihan';
            $rawFile = $sertifikat->file ?? null;
            $fileUrl = null;
            $namaUnduhan = null;

            if (!empty($rawFile)) {
                $cleanedPath = preg_replace('#^(public/|storage/)#', '', ltrim((string) $rawFile, '/'));
                $fileUrl = \Illuminate\Support\Str::startsWith($rawFile, ['http://', 'https://'])
                    ? $rawFile
                    : asset('storage/' . $cleanedPath);

                $ext = pathinfo(parse_url($rawFile, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION) ?: 'jpg';
                $namaUnduhan = 'Sertifikat-' . \Illuminate\Support\Str::slug($pelatihanNama) . '-' . \Illuminate\Support\Str::slug((string) $nomor) . '.' . strtolower($ext);
            }
        @endphp

        @if ($fileUrl)
            <div class="modal fade" id="modalSertifikatPeserta{{ $sertifikat->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                        <div class="modal-header border-0 py-3 px-4 bg-lh-soft">
                            <h6 class="modal-title fw-bold mb-0 text-dark">
                                Sertifikat {{ $pelatihanNama }} &mdash; No: {{ $nomor }}
                            </h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body p-4 text-center bg-light">
                            <img src="{{ $fileUrl }}"
                                 alt="Sertifikat {{ $pelatihanNama }}"
                                 class="img-fluid rounded-3 border bg-white"
                                 style="max-height: 70vh; object-fit: contain;">
                        </div>
                        <div class="modal-footer border-0 px-4 py-3 bg-white d-flex justify-content-between">
                            <a href="{{ $fileUrl }}"
                               download="{{ $namaUnduhan }}"
                               class="btn btn-sm btn-lh-primary">
                                <i class="bi bi-download me-1"></i> Unduh Sertifikat
                            </a>
                            <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endpush