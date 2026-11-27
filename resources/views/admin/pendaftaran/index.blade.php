@extends('admin.index')

@section('title', 'Konfirmasi Pendaftaran')
@section('page-title', 'Konfirmasi Pendaftaran Peserta')

@section('content')
<style>
    .konfirmasi-select {
        min-width: 140px !important;
        width: 140px !important;
        padding-right: 1.9rem !important;
        box-sizing: border-box !important;
    }
</style>

@if (($jumlahMenunggu ?? 0) > 0)
    <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-bell-fill fs-5 text-warning"></i>
            <div>
                <strong>Pendaftaran Menunggu Konfirmasi:</strong>
                Ada <strong>{{ $jumlahMenunggu }}</strong> peserta yang menunggu verifikasi pembayaran tunai (cash) di tempat.
            </div>
        </div>
        <span class="badge text-bg-warning">Perlu Tindakan</span>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-semibold">Daftar Pendaftaran Peserta</h5>
            <small class="text-muted">Verifikasi peserta yang telah datang dan melakukan pembayaran tunai (cash) di tempat</small>
        </div>
        <span class="badge text-bg-light border text-dark">
            Total Pendaftar: {{ $pendaftarans->count() }}
        </span>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 55px;">No</th>
                        <th>Nama Peserta</th>
                        <th>Program Pelatihan</th>
                        <th>Biaya (Cash)</th>
                        <th>Tanggal Daftar</th>
                        <th>Status Saat Ini</th>
                        <th class="text-nowrap">Konfirmasi Status</th>
                        <th class="text-center text-nowrap" style="width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftarans as $index => $pendaftaran)
                        @php
                            $peserta = $pendaftaran->peserta;
                            $pelatihan = $pendaftaran->pelatihan;

                            $namaPeserta = data_get($peserta, 'user.name')
                                ?? data_get($peserta, 'nama')
                                ?? 'Peserta #' . $pendaftaran->id;

                            $namaPelatihan = data_get($pelatihan, 'judul')
                                ?? data_get($pelatihan, 'nama_pelatihan')
                                ?? '-';

                            $biaya = data_get($pelatihan, 'harga')
                                ?? data_get($pelatihan, 'biaya')
                                ?? 0;

                            $statusDaftar = $pendaftaran->status ?? 'Menunggu';
                            $statusLower = strtolower((string) $statusDaftar);

                            $badgeClass = match ($statusLower) {
                                'diterima', 'disetujui', 'aktif', 'lulus' => 'text-bg-success',
                                'ditolak', 'dibatalkan' => 'text-bg-danger',
                                default => 'text-bg-warning',
                            };
                        @endphp
                        <tr class="{{ $statusLower === 'menunggu' ? 'table-warning' : '' }}">
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">
                                {{ $namaPeserta }}
                                @if ($statusLower === 'menunggu')
                                    <span class="badge text-bg-danger ms-1">Baru</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-soft-pink">{{ $namaPelatihan }}</span>
                            </td>
                            <td class="text-nowrap">Rp {{ number_format((float) $biaya, 0, ',', '.') }}</td>
                            <td class="text-nowrap">{{ $pendaftaran->tanggal_daftar ? \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->format('d M Y') : '-' }}</td>
                            <td class="text-nowrap">
                                <span class="badge {{ $badgeClass }}">{{ ucfirst($statusDaftar) }}</span>
                            </td>
                            <td class="text-nowrap">
                                <form action="{{ route('admin.pendaftaran.status', $pendaftaran->id) }}"
                                      method="POST"
                                      class="d-inline-flex gap-2 align-items-center mb-0">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm konfirmasi-select" required>
                                        <option value="Menunggu" {{ $statusLower === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="Diterima" {{ in_array($statusLower, ['diterima', 'disetujui', 'aktif', 'lulus']) ? 'selected' : '' }}>Diterima</option>
                                        <option value="Ditolak" {{ $statusLower === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                        <option value="Dibatalkan" {{ $statusLower === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary text-nowrap">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                            <td class="text-center text-nowrap">
                                <form action="{{ route('admin.pendaftaran.destroy', $pendaftaran->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data pendaftaran peserta ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada data pendaftaran peserta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection