@extends('admin.index')

@section('title', 'Kategori Pelatihan')
@section('page-title', 'Manajemen Kategori Pelatihan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-semibold">Daftar Kategori Pelatihan</h5>
            <small class="text-muted">Kelola kategori untuk mengelompokkan program pelatihan</small>
        </div>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th>Nama Kategori</th>
                        <th>Instruktur</th>
                        <th class="text-nowrap">Biaya</th>
                        <th class="text-nowrap">Kuota</th>
                        <th class="text-nowrap">Tanggal Mulai - Selesai</th>
                        <th class="text-nowrap">Jam Mulai - Selesai</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th class="text-center text-nowrap" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $kategori)
                        @php
                            $nomor = method_exists($kategoris, 'firstItem') && $kategoris->firstItem()
                                ? $kategoris->firstItem() + $loop->index
                                : $loop->iteration;

                            $pelatihanTerkait = $kategori->pelatihans->first();
                            $instrukturTerkait = $pelatihanTerkait?->instruktur;
                            $namaInstruktur = data_get($instrukturTerkait, 'user.name')
                                ?? data_get($instrukturTerkait, 'nama')
                                ?? '-';

                            $biaya = $pelatihanTerkait?->harga ?? $pelatihanTerkait?->biaya;
                            $kuota = $pelatihanTerkait?->kuota;

                            $tglMulai = $pelatihanTerkait?->tanggal_mulai
                                ? \Carbon\Carbon::parse($pelatihanTerkait->tanggal_mulai)->format('d M Y')
                                : null;
                            $tglSelesai = $pelatihanTerkait?->tanggal_selesai
                                ? \Carbon\Carbon::parse($pelatihanTerkait->tanggal_selesai)->format('d M Y')
                                : null;
                            $rentangTanggal = ($tglMulai && $tglSelesai)
                                ? $tglMulai . ' - ' . $tglSelesai
                                : ($tglMulai ?? $tglSelesai ?? '-');

                            $jamMulai = $pelatihanTerkait?->jam_mulai
                                ? substr((string) $pelatihanTerkait->jam_mulai, 0, 5)
                                : null;
                            $jamSelesai = $pelatihanTerkait?->jam_selesai
                                ? substr((string) $pelatihanTerkait->jam_selesai, 0, 5)
                                : null;
                            $rentangJam = ($jamMulai && $jamSelesai)
                                ? $jamMulai . ' - ' . $jamSelesai
                                : ($jamMulai ?? $jamSelesai ?? '-');
                        @endphp
                        <tr>
                            <td>{{ $nomor }}</td>
                            <td class="fw-semibold">{{ $kategori->nama }}</td>
                            <td class="text-nowrap small">{{ $namaInstruktur }}</td>
                            <td class="text-nowrap small">
                                @if (!is_null($biaya))
                                    {{ (float) $biaya > 0 ? 'Rp ' . number_format((float) $biaya, 0, ',', '.') : 'Gratis' }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-nowrap small">
                                {{ !is_null($kuota) ? $kuota . ' Peserta' : '-' }}
                            </td>
                            <td class="text-nowrap small">{{ $rentangTanggal }}</td>
                            <td class="text-nowrap small">{{ $rentangJam }}</td>
                            <td class="text-nowrap">
                                <span class="badge badge-soft-pink">
                                    {{ $kategori->slug ?: '-' }}
                                </span>
                            </td>
                            <td class="text-muted small">{{ $kategori->deskripsi ?: '-' }}</td>
                            <td class="text-center text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger btn-hapus-kategori"
                                            data-action="{{ route('admin.kategori.destroy', $kategori->id) }}"
                                            data-nama="{{ $kategori->nama }}"
                                            data-jumlah-pelatihan="{{ $kategori->pelatihans_count ?? 0 }}">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">
                                Belum ada data kategori pelatihan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($kategoris, 'links'))
            <div class="mt-3">
                {{ $kategoris->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Konfirmasi Hapus Kategori -->
<div class="modal fade" id="hapusKategoriModal" tabindex="-1" aria-labelledby="hapusKategoriModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 14px; overflow: hidden;">
            <div class="modal-header border-0 py-3 px-4" style="background-color: #f9eaee; color: #781d35;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <h6 class="modal-title fw-bold mb-0" id="hapusKategoriModalLabel">Konfirmasi Hapus Kategori</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4 py-4">
                <p class="mb-2" style="color: #24171b;">
                    Yakin ingin menghapus kategori <strong id="namaKategoriHapus">ini</strong>?
                </p>
                <p class="small text-muted mb-0" id="infoPelatihanHapus"></p>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <form id="formHapusKategori" action="" method="POST" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('hapusKategoriModal');
    const formHapus = document.getElementById('formHapusKategori');
    const namaEl = document.getElementById('namaKategoriHapus');
    const infoEl = document.getElementById('infoPelatihanHapus');

    if (!modalEl || !formHapus) return;

    const modal = new bootstrap.Modal(modalEl);

    document.querySelectorAll('.btn-hapus-kategori').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const action = this.getAttribute('data-action');
            const nama = this.getAttribute('data-nama') || 'ini';
            const jumlahPelatihan = parseInt(this.getAttribute('data-jumlah-pelatihan') || '0', 10);

            formHapus.setAttribute('action', action);
            namaEl.textContent = nama;

            if (jumlahPelatihan > 0) {
                infoEl.textContent = 'Perhatian: Kategori ini masih digunakan oleh ' + jumlahPelatihan + ' program pelatihan dan data terkait juga akan dihapus.';
            } else {
                infoEl.textContent = 'Data kategori yang sudah dihapus tidak dapat dikembalikan.';
            }

            modal.show();
        });
    });
});
</script>
@endsection