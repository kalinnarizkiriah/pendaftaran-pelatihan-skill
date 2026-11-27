@extends('instruktur.index')

@section('title', 'Input / Edit Nilai Peserta')

@section('content')
@php
    $isResetForm = (bool) session('reset_form_nilai', false);
@endphp
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Input / Edit Nilai Peserta</h4>
            <small class="text-muted">Pelatihan: {{ $pelatihan->nama_pelatihan ?? $pelatihan->judul ?? '-' }}</small>
        </div>
        <div>
            <a href="{{ route('instruktur.nilai.index') }}" class="btn btn-sm btn-light border">
                &larr; Kembali ke Daftar Pelatihan
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($pendaftarans->isEmpty())
                <div class="alert alert-info mb-0">
                    Belum ada peserta dengan status <strong>Diterima</strong> pada pelatihan ini.
                </div>
            @else
                <form action="{{ route('instruktur.nilai.store', $pelatihan->id) }}" method="POST">
                    @csrf

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 bg-light border rounded p-3 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <label for="mingguKeSelect" class="form-label mb-0 fw-semibold">
                                Minggu ke-:
                            </label>
                            <select name="minggu_ke" id="mingguKeSelect" class="form-select form-select-sm w-auto">
                                @foreach ($daftarMinggu as $m)
                                    <option value="{{ $m }}" {{ (int) $mingguAktif === (int) $m ? 'selected' : '' }}>
                                        Minggu ke-{{ $m }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="button"
                                class="btn btn-sm btn-outline-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#riwayatMingguanModal">
                            Lihat Selengkapnya
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Nama Peserta</th>
                                    <th width="145">Sikap (30%)</th>
                                    <th width="145">Tugas (70%)</th>
                                    <th width="130" class="text-center">Nilai Akhir</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendaftarans as $index => $pendaftaran)
                                    @php
                                        $nilaiExisting = $pendaftaran->nilai;
                                        $mingguanDipilih = $pendaftaran->nilaiMingguans->firstWhere('minggu_ke', (int) $mingguAktif);
                                        $sudahTerisiMingguIni = !is_null($mingguanDipilih);

                                        if ($sudahTerisiMingguIni) {
                                            $sikapVal = $nilaiExisting?->nilai_sikap ?? '';
                                            $tugasVal = $nilaiExisting?->nilai_tugas ?? '';
                                            $catatanVal = $mingguanDipilih?->catatan ?? ($nilaiExisting?->catatan ?? '');
                                            $akhirVal = $mingguanDipilih?->nilai_mingguan ?? $nilaiExisting?->nilai_akhir;
                                        } else {
                                            $sikapVal = $isResetForm ? '' : old("nilai.{$pendaftaran->id}.nilai_sikap", '');
                                            $tugasVal = $isResetForm ? '' : old("nilai.{$pendaftaran->id}.nilai_tugas", '');
                                            $catatanVal = $isResetForm ? '' : old("nilai.{$pendaftaran->id}.catatan", '');
                                            $akhirVal = ($sikapVal !== '' && $tugasVal !== '')
                                                ? round(((float) $sikapVal * 0.30) + ((float) $tugasVal * 0.70), 2)
                                                : null;
                                        }
                                    @endphp
                                    <tr data-nilai-row>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div>{{ $pendaftaran->peserta->user->name ?? ($pendaftaran->peserta->nama ?? 'Peserta #' . $pendaftaran->id) }}</div>
                                            @if ($sudahTerisiMingguIni)
                                                <small class="text-muted">Minggu ke-{{ $mingguAktif }} sudah tersimpan</small>
                                            @endif
                                        </td>
                                        <td>
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                max="100"
                                                name="nilai[{{ $pendaftaran->id }}][nilai_sikap]"
                                                value="{{ $sikapVal }}"
                                                class="form-control form-control-sm input-sikap @error("nilai.{$pendaftaran->id}.nilai_sikap") is-invalid @enderror"
                                                {{ $sudahTerisiMingguIni ? 'readonly' : 'required' }}
                                            >
                                        </td>
                                        <td>
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                max="100"
                                                name="nilai[{{ $pendaftaran->id }}][nilai_tugas]"
                                                value="{{ $tugasVal }}"
                                                class="form-control form-control-sm input-tugas @error("nilai.{$pendaftaran->id}.nilai_tugas") is-invalid @enderror"
                                                {{ $sudahTerisiMingguIni ? 'readonly' : 'required' }}
                                            >
                                        </td>
                                        <td class="text-center preview-akhir">
                                            @if (!is_null($akhirVal))
                                                <strong>{{ number_format((float) $akhirVal, 2) }}</strong>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <input
                                                type="text"
                                                name="nilai[{{ $pendaftaran->id }}][catatan]"
                                                value="{{ $catatanVal }}"
                                                class="form-control form-control-sm @error("nilai.{$pendaftaran->id}.catatan") is-invalid @enderror"
                                                placeholder="Opsional"
                                                {{ $sudahTerisiMingguIni ? 'readonly' : '' }}
                                            >
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary">
                            Simpan Nilai
                        </button>
                    </div>
                </form>

                @php
                    $mingguTercatat = $pendaftarans
                        ->flatMap(fn ($p) => $p->nilaiMingguans->pluck('minggu_ke'))
                        ->map(fn ($m) => (int) $m)
                        ->filter(fn ($m) => $m > 0);

                    $maxMingguRekap = max(4, (int) ($mingguTercatat->max() ?? 0));
                    $kolomMingguModal = collect(range(1, $maxMingguRekap));
                    $jumlahMingguKolom = $kolomMingguModal->count();
                @endphp

                <div class="modal fade" id="riwayatMingguanModal" tabindex="-1" aria-labelledby="riwayatMingguanModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="riwayatMingguanModalLabel">
                                    Rekap Nilai Peserta — {{ $pelatihan->nama_pelatihan ?? $pelatihan->judul ?? '-' }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th rowspan="2" width="50" class="text-center">No</th>
                                                <th rowspan="2">Nama Peserta</th>
                                                <th colspan="{{ $jumlahMingguKolom }}" class="text-center">Sikap (30%)</th>
                                                <th colspan="{{ $jumlahMingguKolom }}" class="text-center">Tugas (70%)</th>
                                                <th rowspan="2" class="text-center">Rata-rata Mingguan</th>
                                                <th rowspan="2" class="text-center">Nilai Akhir</th>
                                                <th rowspan="2">Catatan</th>
                                                <th rowspan="2" width="130" class="text-center">Aksi</th>
                                            </tr>
                                            <tr>
                                                @foreach ($kolomMingguModal as $m)
                                                    <th class="text-center">M{{ $m }}</th>
                                                @endforeach
                                                @foreach ($kolomMingguModal as $m)
                                                    <th class="text-center">M{{ $m }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($pendaftarans as $index => $pendaftaran)
                                                @php
                                                    $namaPeserta = $pendaftaran->peserta->user->name ?? ($pendaftaran->peserta->nama ?? 'Peserta #' . $pendaftaran->id);
                                                    $nilaiUtama = $pendaftaran->nilai;
                                                    $listMingguan = $pendaftaran->nilaiMingguans->sortBy('minggu_ke')->values();

                                                    $rataMingguan = $listMingguan->isNotEmpty()
                                                        ? $listMingguan->avg('nilai_mingguan')
                                                        : $nilaiUtama?->nilai_mingguan;

                                                    $nilaiAkhirRekap = $nilaiUtama?->nilai_akhir ?? $rataMingguan;
                                                    $catatanRekap = $listMingguan->pluck('catatan')->filter()->implode(' | ');
                                                    if ($catatanRekap === '' && !empty($nilaiUtama?->catatan)) {
                                                        $catatanRekap = $nilaiUtama->catatan;
                                                    }
                                                @endphp
                                                <tr>
                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                    <td class="fw-semibold text-nowrap">{{ $namaPeserta }}</td>

                                                    @foreach ($kolomMingguModal as $m)
                                                        @php
                                                            $adaMingguanM = $listMingguan->firstWhere('minggu_ke', (int) $m);
                                                            $tampilSikap = !is_null($adaMingguanM) && !is_null($nilaiUtama?->nilai_sikap)
                                                                ? number_format((float) $nilaiUtama->nilai_sikap, 2)
                                                                : '-';
                                                        @endphp
                                                        <td class="text-center">{{ $tampilSikap }}</td>
                                                    @endforeach

                                                    @foreach ($kolomMingguModal as $m)
                                                        @php
                                                            $adaMingguanM = $listMingguan->firstWhere('minggu_ke', (int) $m);
                                                            $tampilTugas = !is_null($adaMingguanM) && !is_null($nilaiUtama?->nilai_tugas)
                                                                ? number_format((float) $nilaiUtama->nilai_tugas, 2)
                                                                : '-';
                                                        @endphp
                                                        <td class="text-center">{{ $tampilTugas }}</td>
                                                    @endforeach

                                                    <td class="text-center">
                                                        {{ !is_null($rataMingguan) ? number_format((float) $rataMingguan, 2) : '-' }}
                                                    </td>
                                                    <td class="text-center fw-bold text-primary">
                                                        {{ !is_null($nilaiAkhirRekap) ? number_format((float) $nilaiAkhirRekap, 2) : '-' }}
                                                    </td>
                                                    <td>{{ $catatanRekap !== '' ? $catatanRekap : '-' }}</td>
                                                    <td class="text-center">
                                                        @if ($listMingguan->isNotEmpty())
                                                            <div class="d-flex flex-column gap-1">
                                                                @foreach ($listMingguan as $nm)
                                                                    <button
                                                                        type="button"
                                                                        class="btn btn-sm btn-outline-danger py-0 px-2"
                                                                        onclick="if (confirm('Hapus nilai Minggu ke-{{ $nm->minggu_ke }} untuk {{ addslashes($namaPeserta) }}?')) { document.getElementById('delete-mingguan-{{ $nm->id }}').submit(); }"
                                                                    >
                                                                        Hapus M{{ $nm->minggu_ke }}
                                                                    </button>
                                                                @endforeach
                                                            </div>
                                                        @elseif ($nilaiUtama)
                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-outline-danger py-0 px-2"
                                                                onclick="if (confirm('Hapus nilai untuk {{ addslashes($namaPeserta) }}?')) { document.getElementById('delete-nilai-{{ $nilaiUtama->id }}').submit(); }"
                                                            >
                                                                Hapus
                                                            </button>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@if (!$pendaftarans->isEmpty())
    @foreach ($pendaftarans as $pendaftaran)
        @if ($pendaftaran->nilai)
            <form
                id="delete-nilai-{{ $pendaftaran->nilai->id }}"
                action="{{ route('instruktur.nilai.mingguan.destroy', ['pelatihan' => $pelatihan->id, 'nilaiMingguan' => $pendaftaran->nilai->id]) }}"
                method="POST"
                class="d-none"
            >
                @csrf
                @method('DELETE')
            </form>
        @endif

        @foreach ($pendaftaran->nilaiMingguans as $nm)
            <form
                id="delete-mingguan-{{ $nm->id }}"
                action="{{ route('instruktur.nilai.mingguan.destroy', ['pelatihan' => $pelatihan->id, 'nilaiMingguan' => $nm->id]) }}"
                method="POST"
                class="d-none"
            >
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endforeach
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mingguSelect = document.getElementById('mingguKeSelect');

    if (mingguSelect) {
        mingguSelect.addEventListener('change', function () {
            const url = new URL(window.location.href);
            url.searchParams.set('minggu_ke', this.value);
            window.location.href = url.toString();
        });
    }

    document.querySelectorAll('tr[data-nilai-row]').forEach(function (row) {
        const sikapInput = row.querySelector('.input-sikap');
        const tugasInput = row.querySelector('.input-tugas');
        const akhirCell = row.querySelector('.preview-akhir');

        function updatePreview() {
            if (!sikapInput || !tugasInput || !akhirCell) return;

            const rawS = sikapInput.value.trim();
            const rawT = tugasInput.value.trim();
            const s = parseFloat(rawS);
            const t = parseFloat(rawT);

            if (rawS !== '' && rawT !== '' && !isNaN(s) && !isNaN(t)) {
                const akhir = ((s * 0.30) + (t * 0.70)).toFixed(2);
                akhirCell.innerHTML = '<strong>' + akhir + '</strong>';
            } else {
                akhirCell.innerHTML = '<span class="text-muted">-</span>';
            }
        }

        sikapInput?.addEventListener('input', updatePreview);
        sikapInput?.addEventListener('change', updatePreview);
        tugasInput?.addEventListener('input', updatePreview);
        tugasInput?.addEventListener('change', updatePreview);
        updatePreview();
    });
});
</script>
@endsection