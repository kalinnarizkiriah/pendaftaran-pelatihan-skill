@extends('admin.index')

@section('title', 'Data Pelatihan')
@section('page-title', 'Manajemen Data Pelatihan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="mb-0 fw-semibold">Daftar Pelatihan</h5>
            <small class="text-muted">Kelola program pelatihan, kuota, biaya, dan jadwal</small>
        </div>
        <a href="{{ route('admin.pelatihan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pelatihan
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 48px;">No</th>
                        <th>Nama Pelatihan</th>
                        <th class="text-nowrap">Kategori</th>
                        <th class="text-nowrap">Instruktur</th>
                        <th class="text-nowrap">Biaya</th>
                        <th class="text-center text-nowrap" style="width: 70px;">Kuota</th>
                        <th class="text-center text-nowrap" style="width: 95px;">Status</th>
                        <th class="text-center text-nowrap" style="width: 195px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelatihans as $pelatihan)
                        @php
                            $namaPelatihan = $pelatihan->nama_pelatihan ?? $pelatihan->judul ?? '-';
                            $namaKategori = $pelatihan->kategori->nama_kategori ?? $pelatihan->kategori->nama ?? '-';
                            $namaInstruktur = $pelatihan->instruktur->user->name
                                ?? $pelatihan->instruktur->nama
                                ?? $pelatihan->instruktur->name
                                ?? '-';
                            $biaya = $pelatihan->biaya ?? $pelatihan->harga ?? 0;
                            $kuota = $pelatihan->kuota ?? '-';
                            $status = $pelatihan->status ?? 'aktif';
                            $nomor = method_exists($pelatihans, 'firstItem') && $pelatihans->firstItem()
                                ? $pelatihans->firstItem() + $loop->index
                                : $loop->iteration;
                        @endphp
                        <tr>
                            <td>{{ $nomor }}</td>
                            <td style="max-width: 260px;">
                                <div class="fw-semibold">{{ $namaPelatihan }}</div>
                                <small class="text-muted d-block mt-1">
                                    {{ $pelatihan->deskripsi ? \Illuminate\Support\Str::limit($pelatihan->deskripsi, 75) : 'Belum ada deskripsi' }}
                                </small>
                            </td>
                            <td class="text-nowrap">
                                <span class="badge badge-soft-pink">{{ $namaKategori }}</span>
                            </td>
                            <td class="text-nowrap">{{ $namaInstruktur }}</td>
                            <td class="text-nowrap">Rp {{ number_format((float) $biaya, 0, ',', '.') }}</td>
                            <td class="text-center text-nowrap">{{ $kuota }}</td>
                            <td class="text-center text-nowrap">
                                <span class="badge {{ in_array(strtolower($status), ['nonaktif', 'ditutup']) ? 'text-bg-secondary' : 'text-bg-success' }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.pelatihan.show', $pelatihan->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                    <a href="{{ route('admin.pelatihan.edit', $pelatihan->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusPelatihanModal"
                                            data-action="{{ route('admin.pelatihan.destroy', $pelatihan->id) }}"
                                            data-nama="{{ $namaPelatihan }}">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada data pelatihan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($pelatihans, 'links'))
            <div class="mt-3">
                {{ $pelatihans->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Modal Konfirmasi Hapus Pelatihan --}}
<div class="modal fade" id="hapusPelatihanModal" tabindex="-1" aria-labelledby="hapusPelatihanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-body text-center px-4 pt-4 pb-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                     style="width: 72px; height: 72px; background-color: #fdecee; color: #dc3545;">
                    <i class="bi bi-trash3-fill" style="font-size: 2rem;"></i>
                </div>
                <h5 class="fw-bold mb-2" id="hapusPelatihanLabel">Hapus Pelatihan?</h5>
                <p class="mb-1 text-muted">Anda akan menghapus pelatihan:</p>
                <p class="fw-semibold fs-6 mb-2" id="hapusPelatihanNama" style="color: var(--burgundy, #781d35);"></p>
                <p class="small text-muted mb-0">Data yang dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2 px-4 pb-4 pt-2">
                <button type="button" class="btn btn-light border px-4 fw-medium" data-bs-dismiss="modal">
                    Batal
                </button>
                <form id="hapusPelatihanForm" method="POST" action="" class="d-inline m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4 fw-semibold">
                        <i class="bi bi-trash3 me-1"></i> Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = document.getElementById('hapusPelatihanModal');
        if (!modal) return;

        modal.addEventListener('show.bs.modal', function (event) {
            var tombol = event.relatedTarget;
            if (!tombol) return;

            document.getElementById('hapusPelatihanForm').setAttribute('action', tombol.getAttribute('data-action'));
            document.getElementById('hapusPelatihanNama').textContent = tombol.getAttribute('data-nama');
        });
    });
</script>
@endsection