@extends('admin.index')

@section('title', 'Detail Pelatihan')
@section('page-title', 'Detail Data Pelatihan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">
                    {{ $pelatihan->judul ?? $pelatihan->nama_pelatihan ?? 'Detail Pelatihan' }}
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.pelatihan.edit', $pelatihan->id) }}" class="btn btn-sm btn-outline-secondary">
                        Edit
                    </a>
                    <a href="{{ route('admin.pelatihan.index') }}" class="btn btn-sm btn-outline-primary">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">
                @php
                    $namaKategori = data_get($pelatihan, 'kategori.nama')
                        ?? data_get($pelatihan, 'kategori.nama_kategori');

                    $namaInstruktur = data_get($pelatihan, 'instruktur.user.name')
                        ?? data_get($pelatihan, 'instruktur.nama')
                        ?? data_get($pelatihan, 'instruktur.name');

                    $biayaPelatihan = data_get($pelatihan, 'harga')
                        ?? data_get($pelatihan, 'biaya')
                        ?? 0;

                    $jamMulai = $pelatihan->jam_mulai ? \Illuminate\Support\Str::of($pelatihan->jam_mulai)->substr(0, 5) : null;
                    $jamSelesai = $pelatihan->jam_selesai ? \Illuminate\Support\Str::of($pelatihan->jam_selesai)->substr(0, 5) : null;

                    $status = $pelatihan->status ?? 'Draft';
                @endphp

                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Kategori</dt>
                    <dd class="col-sm-8">
                        @if ($namaKategori)
                            <span class="badge badge-soft-pink">{{ $namaKategori }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted">Instruktur</dt>
                    <dd class="col-sm-8">{{ $namaInstruktur ?: '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Biaya</dt>
                    <dd class="col-sm-8 fw-semibold">
                        Rp {{ number_format((float) $biayaPelatihan, 0, ',', '.') }}
                    </dd>

                    <dt class="col-sm-4 text-muted">Kuota Peserta</dt>
                    <dd class="col-sm-8">{{ $pelatihan->kuota ?? '-' }}</dd>

                    <dt class="col-sm-4 text-muted">Periode Pelaksanaan</dt>
                    <dd class="col-sm-8">
                        {{ $pelatihan->tanggal_mulai ?? '-' }} s/d {{ $pelatihan->tanggal_selesai ?? '-' }}
                    </dd>

                    <dt class="col-sm-4 text-muted">Pukul</dt>
                    <dd class="col-sm-8">
                        @if ($jamMulai || $jamSelesai)
                            {{ $jamMulai ?? '-' }} - {{ $jamSelesai ?? '-' }}
                        @else
                            -
                        @endif
                    </dd>

                    <dt class="col-sm-4 text-muted">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge {{ in_array(strtolower((string) $status), ['nonaktif', 'ditutup', 'draft']) ? 'text-bg-secondary' : 'text-bg-success' }}">
                            {{ ucfirst((string) $status) }}
                        </span>
                    </dd>

                    <dt class="col-sm-4 text-muted">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $pelatihan->deskripsi ?: '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection