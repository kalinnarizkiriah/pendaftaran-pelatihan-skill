@extends('instruktur.index')

@section('title', 'Input Absensi')
@section('page-title', 'Input Absensi — ' . ($pelatihan->judul ?? $pelatihan->nama_pelatihan ?? ''))

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <a href="{{ route('instruktur.absensi.index') }}" class="btn btn-sm btn-light border">
        &larr; Kembali ke Daftar Pelatihan
    </a>

    <button type="button"
            class="btn btn-sm btn-primary px-3 fw-semibold"
            data-bs-toggle="modal"
            data-bs-target="#rekapAbsensiModal">
        <i class="bi bi-bar-chart-line me-1"></i> Lihat Rekap Absensi
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">Absensi Peserta: {{ $pelatihan->judul ?? $pelatihan->nama_pelatihan ?? '-' }}</h5>
        <small class="text-muted">Isi kehadiran per pertemuan dan pantau rekap masing-masing peserta</small>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('instruktur.absensi.create', $pelatihan->id) }}" class="row g-2 align-items-end mb-4">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Pertemuan ke-</label>
                <input type="number"
                       min="1"
                       id="filterPertemuanKe"
                       name="pertemuan_ke"
                       value="{{ $pertemuanAktif ?? 1 }}"
                       class="form-control form-control-sm">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Pilih Tanggal</label>
                <input type="date"
                       id="filterTanggal"
                       name="tanggal"
                       value="{{ $tanggal }}"
                       class="form-control form-control-sm">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-outline-secondary">Tampilkan</button>
            </div>
        </form>

        <form id="formSimpanAbsensi" action="{{ route('instruktur.absensi.store', $pelatihan->id) }}" method="POST">
            @csrf
            <input type="hidden" id="storeTanggal" name="tanggal" value="{{ $tanggal }}">
            <input type="hidden" id="storePertemuanKe" name="pertemuan_ke" value="{{ $pertemuanAktif ?? 1 }}">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-3">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 55px;">No</th>
                            <th>Nama Peserta</th>
                            <th style="width: 170px;">Status Kehadiran</th>
                            <th>Keterangan</th>
                            <th style="width: 240px;">Rekap Peserta</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pendaftarans ?? [] as $i => $daftar)
                            @php
                                $existing = $absensis[$daftar->id] ?? null;
                                $selectedStatus = old("absensi.{$daftar->id}.status", $existing->status ?? 'Hadir');
                                $selectedKet = old("absensi.{$daftar->id}.keterangan", $existing->keterangan ?? '');

                                $riwayatAbsen = $daftar->absensis ?? collect();
                                $jmlHadir = $riwayatAbsen->where('status', 'Hadir')->count();
                                $jmlTerlambat = $riwayatAbsen->where('status', 'Terlambat')->count();
                                $jmlIzin  = $riwayatAbsen->where('status', 'Izin')->count();
                                $jmlSakit = $riwayatAbsen->where('status', 'Sakit')->count();
                                $jmlAlpha = $riwayatAbsen->where('status', 'Alpha')->count();
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td class="fw-semibold">{{ $daftar->peserta->user->name ?? '-' }}</td>
                                <td>
                                    <select name="absensi[{{ $daftar->id }}][status]"
                                            class="form-select form-select-sm status-absensi-select"
                                            data-ket-target="keterangan-{{ $daftar->id }}"
                                            required>
                                        @foreach (['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpha'] as $st)
                                            <option value="{{ $st }}" {{ $selectedStatus === $st ? 'selected' : '' }}>
                                                {{ $st }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text"
                                           id="keterangan-{{ $daftar->id }}"
                                           name="absensi[{{ $daftar->id }}][keterangan]"
                                           value="{{ $selectedKet }}"
                                           class="form-control form-control-sm"
                                           placeholder="Opsional">
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1 small">
                                        <span class="badge text-bg-success">H: {{ $jmlHadir }}</span>
                                        <span class="badge text-bg-primary">T: {{ $jmlTerlambat }}</span>
                                        <span class="badge text-bg-info">I: {{ $jmlIzin }}</span>
                                        <span class="badge text-bg-warning">S: {{ $jmlSakit }}</span>
                                        <span class="badge text-bg-danger">A: {{ $jmlAlpha }}</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada peserta berstatus Diterima pada pelatihan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (($pendaftarans ?? collect())->isNotEmpty())
                <button type="submit" class="btn btn-primary px-4">Simpan Absensi</button>
            @endif
        </form>
    </div>
</div>

{{-- Modal Pop-Up Rekap Absensi Peserta & Rekapan Per Minggu --}}
<div class="modal fade" id="rekapAbsensiModal" tabindex="-1" aria-labelledby="rekapAbsensiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 14px; overflow: hidden;">
            <div class="modal-header border-0 py-3 px-4" style="background-color: #f9eaee; color: #781d35;">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="rekapAbsensiModalLabel">
                        Rekap Absensi Peserta — {{ $pelatihan->judul ?? $pelatihan->nama_pelatihan ?? '-' }}
                    </h5>
                    <small class="opacity-75">Rekap keseluruhan &amp; rekap mingguan (Senin – Jumat)</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body px-4 py-4">
                @php
                    $hariSingkatMap = [
                        0 => 'Min',
                        1 => 'Sen',
                        2 => 'Sel',
                        3 => 'Rab',
                        4 => 'Kam',
                        5 => 'Jum',
                        6 => 'Sab',
                    ];
                    $hariKerjaSenJum = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum'];
                    $statusKodeMap = [
                        'Hadir' => ['kode' => 'H', 'class' => 'text-bg-success'],
                        'Terlambat' => ['kode' => 'T', 'class' => 'text-bg-primary'],
                        'Izin' => ['kode' => 'I', 'class' => 'text-bg-info'],
                        'Sakit' => ['kode' => 'S', 'class' => 'text-bg-warning'],
                        'Alpha' => ['kode' => 'A', 'class' => 'text-bg-danger'],
                    ];

                    $semuaAbsensi = ($pendaftarans ?? collect())->flatMap(function ($daftar) {
                        return ($daftar->absensis ?? collect())->map(function ($absen) use ($daftar) {
                            $absen->nama_peserta_rekap = $daftar->peserta->user->name ?? '-';
                            return $absen;
                        });
                    });

                    $mingguKeys = $semuaAbsensi->map(function ($item) {
                        if (!empty($item->tanggal)) {
                            $dt = \Carbon\Carbon::parse($item->tanggal);
                            return $dt->format('o-W');
                        }
                        $p = max(1, (int) ($item->pertemuan_ke ?? 1));
                        $w = (int) ceil($p / 5);
                        return 'P-' . str_pad((string) $w, 2, '0', STR_PAD_LEFT);
                    })->unique()->sort()->values();
                @endphp

                {{-- 1. Rekap Keseluruhan --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0" style="color: #781d35;">Rekap Keseluruhan Peserta</h6>
                    <span class="small text-muted">H: Hadir · T: Terlambat · I: Izin · S: Sakit · A: Alpha</span>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 48px;" class="text-center">No</th>
                                <th>Nama Peserta</th>
                                <th style="width: 58px;" class="text-center">H</th>
                                <th style="width: 58px;" class="text-center">T</th>
                                <th style="width: 58px;" class="text-center">I</th>
                                <th style="width: 58px;" class="text-center">S</th>
                                <th style="width: 58px;" class="text-center">A</th>
                                <th style="width: 95px;" class="text-center">Kehadiran</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendaftarans ?? [] as $i => $daftar)
                                @php
                                    $riwayat = ($daftar->absensis ?? collect())->sortBy('pertemuan_ke');
                                    $h = $riwayat->where('status', 'Hadir')->count();
                                    $t = $riwayat->where('status', 'Terlambat')->count();
                                    $iz = $riwayat->where('status', 'Izin')->count();
                                    $s = $riwayat->where('status', 'Sakit')->count();
                                    $a = $riwayat->where('status', 'Alpha')->count();
                                    $totalSesi = $riwayat->count();
                                    $persen = $totalSesi > 0 ? round((($h + $t) / $totalSesi) * 100) : 0;

                                    $catatanList = $riwayat->filter(fn ($item) => !empty($item->keterangan) || $item->status === 'Terlambat')
                                        ->map(function ($item) use ($hariSingkatMap, $hariKerjaSenJum) {
                                            if (!empty($item->tanggal)) {
                                                $hariLabel = $hariSingkatMap[\Carbon\Carbon::parse($item->tanggal)->dayOfWeek] ?? '';
                                            } else {
                                                $idxHari = (max(1, (int) ($item->pertemuan_ke ?? 1)) - 1) % 5;
                                                $hariLabel = $hariKerjaSenJum[$idxHari];
                                            }
                                            $ket = $item->keterangan ?: $item->status;
                                            return $hariLabel !== '' ? ($hariLabel . ': ' . $ket) : $ket;
                                        });
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $daftar->peserta->user->name ?? '-' }}</td>
                                    <td class="text-center"><span class="badge text-bg-success">{{ $h }}</span></td>
                                    <td class="text-center"><span class="badge text-bg-primary">{{ $t }}</span></td>
                                    <td class="text-center"><span class="badge text-bg-info">{{ $iz }}</span></td>
                                    <td class="text-center"><span class="badge text-bg-warning">{{ $s }}</span></td>
                                    <td class="text-center"><span class="badge text-bg-danger">{{ $a }}</span></td>
                                    <td class="text-center fw-semibold">{{ $totalSesi > 0 ? $persen . '%' : '-' }}</td>
                                    <td class="small text-muted">
                                        @if ($catatanList->isNotEmpty())
                                            {{ $catatanList->implode('; ') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-3 text-muted">Belum ada data peserta.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- 2. Rekap Per Minggu --}}
                <h6 class="fw-bold mb-2" style="color: #781d35;">Rekap Absensi Per Minggu</h6>

                @if ($mingguKeys->isEmpty())
                    <div class="text-center py-4 text-muted border rounded">
                        Belum ada data absensi untuk direkap per minggu.
                    </div>
                @else
                    @foreach ($mingguKeys as $idxMinggu => $mKey)
                        @php
                            $itemsMinggu = $semuaAbsensi->filter(function ($item) use ($mKey) {
                                if (!empty($item->tanggal)) {
                                    return \Carbon\Carbon::parse($item->tanggal)->format('o-W') === $mKey;
                                }
                                $p = max(1, (int) ($item->pertemuan_ke ?? 1));
                                $w = (int) ceil($p / 5);
                                return ('P-' . str_pad((string) $w, 2, '0', STR_PAD_LEFT)) === $mKey;
                            });

                            $firstItem = $itemsMinggu->first();
                            if (!empty($firstItem?->tanggal)) {
                                $dtSenin = \Carbon\Carbon::parse($firstItem->tanggal)->startOfWeek(\Carbon\Carbon::MONDAY);
                                $dtJumat = $dtSenin->copy()->addDays(4);
                                $judulMinggu = 'Minggu ke-' . ($idxMinggu + 1) . ' (' . $dtSenin->format('d M Y') . ' – ' . $dtJumat->format('d M Y') . ')';
                            } else {
                                $judulMinggu = 'Minggu ke-' . ($idxMinggu + 1);
                            }

                            $byPendaftaranMinggu = $itemsMinggu->groupBy('pendaftaran_id');
                        @endphp

                        <div class="card border mb-3 shadow-none">
                            <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <span class="fw-semibold small">{{ $judulMinggu }}</span>
                                <span class="badge bg-white text-dark border">{{ $itemsMinggu->count() }} Entri</span>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered align-middle mb-0">
                                        <thead class="table-light small">
                                            <tr>
                                                <th style="width: 44px;" class="text-center">No</th>
                                                <th>Nama Peserta</th>
                                                @foreach ($hariKerjaSenJum as $hr)
                                                    <th style="width: 68px;" class="text-center">{{ $hr }}</th>
                                                @endforeach
                                                <th style="width: 42px;" class="text-center">H</th>
                                                <th style="width: 42px;" class="text-center">T</th>
                                                <th style="width: 42px;" class="text-center">I</th>
                                                <th style="width: 42px;" class="text-center">S</th>
                                                <th style="width: 42px;" class="text-center">A</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $noM = 1; @endphp
                                            @foreach ($byPendaftaranMinggu as $pId => $absenPesertaMinggu)
                                                @php
                                                    $namaP = $absenPesertaMinggu->first()->nama_peserta_rekap ?? '-';
                                                    $mH = $absenPesertaMinggu->where('status', 'Hadir')->count();
                                                    $mT = $absenPesertaMinggu->where('status', 'Terlambat')->count();
                                                    $mI = $absenPesertaMinggu->where('status', 'Izin')->count();
                                                    $mS = $absenPesertaMinggu->where('status', 'Sakit')->count();
                                                    $mA = $absenPesertaMinggu->where('status', 'Alpha')->count();

                                                    $perHari = [];
                                                    foreach ($absenPesertaMinggu->sortBy('pertemuan_ke') as $row) {
                                                        if (!empty($row->tanggal)) {
                                                            $hKode = $hariSingkatMap[\Carbon\Carbon::parse($row->tanggal)->dayOfWeek] ?? null;
                                                        } else {
                                                            $idxHari = (max(1, (int) ($row->pertemuan_ke ?? 1)) - 1) % 5;
                                                            $hKode = $hariKerjaSenJum[$idxHari];
                                                        }
                                                        if ($hKode && in_array($hKode, $hariKerjaSenJum, true)) {
                                                            $perHari[$hKode] = $row;
                                                        }
                                                    }

                                                    $ketMinggu = $absenPesertaMinggu->filter(fn ($r) => !empty($r->keterangan))
                                                        ->map(function ($r) use ($hariSingkatMap, $hariKerjaSenJum) {
                                                            $hLbl = !empty($r->tanggal)
                                                                ? ($hariSingkatMap[\Carbon\Carbon::parse($r->tanggal)->dayOfWeek] ?? '')
                                                                : $hariKerjaSenJum[(max(1, (int) ($r->pertemuan_ke ?? 1)) - 1) % 5];
                                                            return trim($hLbl . ': ' . $r->keterangan, ': ');
                                                        });
                                                @endphp
                                                <tr>
                                                    <td class="text-center">{{ $noM++ }}</td>
                                                    <td class="fw-semibold">{{ $namaP }}</td>
                                                    @foreach ($hariKerjaSenJum as $hr)
                                                        @php $entryHr = $perHari[$hr] ?? null; @endphp
                                                        <td class="text-center">
                                                            @if ($entryHr)
                                                                @php
                                                                    $metaSt = $statusKodeMap[$entryHr->status] ?? ['kode' => strtoupper(substr($entryHr->status, 0, 1)), 'class' => 'text-bg-secondary'];
                                                                @endphp
                                                                <span class="badge {{ $metaSt['class'] }}"
                                                                      title="{{ $entryHr->status }}{{ $entryHr->keterangan ? ' - ' . $entryHr->keterangan : '' }}">
                                                                    {{ $metaSt['kode'] }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted small">-</span>
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                    <td class="text-center fw-semibold text-success">{{ $mH }}</td>
                                                    <td class="text-center fw-semibold text-primary">{{ $mT }}</td>
                                                    <td class="text-center fw-semibold text-info">{{ $mI }}</td>
                                                    <td class="text-center fw-semibold text-warning">{{ $mS }}</td>
                                                    <td class="text-center fw-semibold text-danger">{{ $mA }}</td>
                                                </tr>
                                                @if ($ketMinggu->isNotEmpty())
                                                    <tr class="table-light">
                                                        <td></td>
                                                        <td colspan="11" class="small text-muted py-1">
                                                            <strong>Catatan:</strong> {{ $ketMinggu->implode(' | ') }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterTanggal = document.getElementById('filterTanggal');
    const filterPertemuan = document.getElementById('filterPertemuanKe');
    const storeTanggal = document.getElementById('storeTanggal');
    const storePertemuan = document.getElementById('storePertemuanKe');
    const formSimpan = document.getElementById('formSimpanAbsensi');

    function syncStoreInputs() {
        if (filterTanggal && storeTanggal) {
            storeTanggal.value = filterTanggal.value;
        }
        if (filterPertemuan && storePertemuan) {
            storePertemuan.value = filterPertemuan.value;
        }
    }

    filterTanggal?.addEventListener('change', syncStoreInputs);
    filterPertemuan?.addEventListener('input', syncStoreInputs);
    formSimpan?.addEventListener('submit', syncStoreInputs);

    document.querySelectorAll('.status-absensi-select').forEach(function (select) {
        select.addEventListener('change', function () {
            const targetId = this.getAttribute('data-ket-target');
            const ketInput = targetId ? document.getElementById(targetId) : null;
            if (!ketInput) return;

            if (this.value === 'Terlambat' && ketInput.value.trim() === '') {
                ketInput.value = 'Terlambat';
            } else if (this.value !== 'Terlambat' && ketInput.value.trim() === 'Terlambat') {
                ketInput.value = '';
            }
        });
    });
});
</script>
@endsection