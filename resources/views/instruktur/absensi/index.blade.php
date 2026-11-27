@extends('instruktur.index')

@section('title', 'Absensi Peserta')
@section('page-title', 'Absensi Peserta Pelatihan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-semibold">Daftar Pelatihan Diampu</h5>
            <small class="text-muted">Catat kehadiran peserta berdasarkan pendaftaran pelatihan</small>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 40px;">No</th>
                        <th>Judul Pelatihan</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th class="text-center">Peserta</th>
                        <th class="text-center">Absensi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelatihans as $index => $pelatihan)
                        @php
                            $tglMulai = !empty($pelatihan->tanggal_mulai)
                                ? \Carbon\Carbon::parse($pelatihan->tanggal_mulai)->format('d M y')
                                : null;
                            $tglSelesai = !empty($pelatihan->tanggal_selesai)
                                ? \Carbon\Carbon::parse($pelatihan->tanggal_selesai)->format('d M y')
                                : null;
                            $rentangTanggal = ($tglMulai && $tglSelesai)
                                ? $tglMulai . ' - ' . $tglSelesai
                                : ($tglMulai ?? $tglSelesai ?? '-');

                            $jamMulai = !empty($pelatihan->jam_mulai)
                                ? substr((string) $pelatihan->jam_mulai, 0, 5)
                                : null;
                            $jamSelesai = !empty($pelatihan->jam_selesai)
                                ? substr((string) $pelatihan->jam_selesai, 0, 5)
                                : null;
                            $rentangJam = ($jamMulai && $jamSelesai)
                                ? $jamMulai . '-' . $jamSelesai
                                : ($jamMulai ?? $jamSelesai ?? '-');
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $pelatihan->judul }}</td>
                            <td>{{ $pelatihan->kategori->nama ?? '-' }}</td>
                            <td class="small">{{ $rentangTanggal }}</td>
                            <td class="small">{{ $rentangJam }}</td>
                            <td class="text-center">{{ $pelatihan->jumlah_peserta_aktif ?? 0 }}</td>
                            <td class="text-center">{{ $pelatihan->absensis_count ?? 0 }}</td>
                            <td class="text-center">
                                <a href="{{ route('instruktur.absensi.create', $pelatihan->id) }}"
                                   class="btn btn-sm btn-primary text-nowrap">
                                    Kelola Absensi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada pelatihan yang diampu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection