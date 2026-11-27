@extends('peserta.index')

@section('title', 'Detail Sertifikat')
@section('page-title', 'Detail Sertifikat')

@section('content')
@php
    $daftar = $sertifikat->pendaftaran ?? null;
    $pelatihan = $daftar->pelatihan ?? null;
    $pesertaUser = $daftar->peserta->user ?? null;
    $instrukturUser = $pelatihan->instruktur->user ?? null;
    $nilaiAngka = $daftar->nilai->nilai ?? $daftar->nilai->nilai_akhir ?? null;

    $rawFile = $sertifikat->file ?? null;
    $fileUrl = null;

    if (!empty($rawFile)) {
        $cleanedPath = preg_replace('#^(public/|storage/)#', '', ltrim((string) $rawFile, '/'));
        $fileUrl = \Illuminate\Support\Str::startsWith($rawFile, ['http://', 'https://'])
            ? $rawFile
            : asset('storage/' . $cleanedPath);
    }
@endphp

<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('peserta.sertifikat.index') }}" class="btn btn-sm btn-outline-secondary">&larr; Kembali</a>
    <div class="d-flex gap-2">
        @if ($fileUrl)
            <a href="{{ $fileUrl }}" download class="btn btn-sm btn-success">Unduh Gambar</a>
        @endif
        <button type="button" onclick="window.print()" class="btn btn-sm btn-rose">Cetak Sertifikat</button>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4 p-md-5 text-center">
        <span class="badge badge-soft-pink mb-2">SERTIFIKAT PELATIHAN</span>
        <h3 class="fw-bold mb-1">{{ $pelatihan->nama_pelatihan ?? $pelatihan->judul ?? 'Program Pelatihan' }}</h3>
        <p class="text-muted mb-4">Nomor Sertifikat: <strong>{{ $sertifikat->nomor_sertifikat ?? $sertifikat->kode_sertifikat ?? '-' }}</strong></p>

        @if ($fileUrl)
            <div class="mb-4">
                <img src="{{ $fileUrl }}"
                     alt="Sertifikat {{ $pelatihan->nama_pelatihan ?? $pelatihan->judul ?? 'Program Pelatihan' }}"
                     class="img-fluid rounded border shadow-sm"
                     style="max-height: 460px; object-fit: contain;">
            </div>
        @endif

        <p class="mb-1">Diberikan kepada:</p>
        <h4 class="fw-bold mb-4" style="color: var(--rose-maroon, #7a2841);">
            {{ $pesertaUser->name ?? auth()->user()->name ?? '-' }}
        </h4>

        <div class="row justify-content-center text-start small mb-4">
            <div class="col-md-6">
                <div class="border rounded p-3 bg-light">
                    <div><strong>Instruktur:</strong> {{ $instrukturUser->name ?? '-' }}</div>
                    <div><strong>Periode:</strong> {{ $pelatihan->tanggal_mulai?->format('d M Y') ?? '-' }} s/d {{ $pelatihan->tanggal_selesai?->format('d M Y') ?? '-' }}</div>
                    @if (!is_null($nilaiAngka))
                        <div><strong>Nilai:</strong> {{ $nilaiAngka }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection