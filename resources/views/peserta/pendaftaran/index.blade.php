@extends('layouts.learnhub')

@section('title', 'Pelatihan Saya — LearnHub')

@section('content')
    <section class="bg-lh-soft py-4 border-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Pelatihan Saya</h1>
                <p class="text-muted small mb-0">
                    Pantau status pendaftaran, pembayaran tunai (cash) di tempat, absensi, dan nilai pelatihan yang diikuti.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 shrink-0">
                <a href="{{ route('home') }}#pelatihan-saya" class="btn btn-lh-primary btn-sm px-3 py-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Pelatihan Saya
                </a>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card card-lh bg-white">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 rounded-top-4">
                    <div>
                        <h5 class="mb-0 fw-bold text-lh-primary">Pelatihan yang Diikuti</h5>
                        <small class="text-muted">Alur: Daftar Pelatihan &rarr; Datang ke Tempat &amp; Bayar Tunai (Cash) &rarr; Konfirmasi Admin &rarr; Mulai Kelas</small>
                    </div>
                    <span class="badge-lh align-self-start align-self-sm-center">
                        Total: {{ isset($pendaftarans) ? count($pendaftarans) : 0 }} Kelas
                    </span>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4" style="width: 55px;">No</th>
                                    <th>Pelatihan &amp; Instruktur</th>
                                    <th style="width: 240px;">Status &amp; Rekap</th>
                                    <th class="pe-4">Arahan Langkah Berikutnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pendaftarans ?? [] as $index => $pendaftaran)
                                    @php
                                        $pelatihan = $pendaftaran->pelatihan;
                                        $namaPelatihan = $pelatihan->judul ?? '-';
                                        $namaInstruktur = $pelatihan->instruktur->user->name ?? 'Instruktur Pelatihan';
                                        $tanggalMulai = $pelatihan->tanggal_mulai ?? null;
                                        $statusDaftar = strtolower($pendaftaran->status ?? 'menunggu');
                                        $isDiterima = in_array($statusDaftar, ['diterima', 'disetujui', 'aktif', 'lulus', 'verified', 'terverifikasi', 'lunas']);
                                    @endphp
                                    <tr>
                                        <td class="ps-4">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $namaPelatihan }}</div>
                                            <small class="text-muted d-block">
                                                <i class="bi bi-person-badge me-1 text-lh-primary"></i>Instruktur: {{ $namaInstruktur }}
                                            </small>
                                            @if ($tanggalMulai)
                                                <small class="text-muted d-block">
                                                    <i class="bi bi-calendar-event me-1 text-lh-primary"></i>Mulai: {{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-1 align-items-start">
                                                <span class="badge {{ $isDiterima ? 'text-bg-success' : 'text-bg-warning' }}">
                                                    Pendaftaran: {{ ucfirst($statusDaftar) }}
                                                </span>

                                                <span class="badge text-bg-light border text-dark">
                                                    Pembayaran: Tunai (Cash) di Tempat
                                                </span>

                                                <div class="d-flex flex-wrap gap-1 mt-1">
                                                    <button type="button"
                                                            class="btn btn-sm btn-lh-outline py-1 px-2"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#absensiModal{{ $pendaftaran->id }}">
                                                        <i class="bi bi-calendar-check me-1"></i>Absensi
                                                    </button>
                                                    <button type="button"
                                                            class="btn btn-sm btn-lh-outline py-1 px-2"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#nilaiModal{{ $pendaftaran->id }}">
                                                        <i class="bi bi-bar-chart-line me-1"></i>Nilai
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="pe-4">
                                            @if ($isDiterima)
                                                <div class="p-3 rounded-3 small bg-lh-soft border">
                                                    <div class="fw-semibold text-lh-primary mb-1">
                                                        <i class="bi bi-check-circle-fill me-1"></i>Siap Mengikuti Pelatihan
                                                    </div>
                                                    <div class="text-dark">
                                                        Pendaftaran Anda telah aktif. Silakan ikuti kegiatan pelatihan bersama instruktur <strong>{{ $namaInstruktur }}</strong> dan pantau rekap absensi serta nilai Anda.
                                                    </div>
                                                </div>
                                            @else
                                                <div class="p-3 rounded-3 small bg-warning-subtle border border-warning-subtle text-dark">
                                                    <div class="fw-semibold mb-1">
                                                        <i class="bi bi-cash-coin me-1"></i>Langkah Selanjutnya: Datang &amp; Bayar Cash di Tempat
                                                    </div>
                                                    <div>
                                                        Pembayaran hanya menerima <strong>tunai (cash)</strong>. Silakan datang langsung ke lokasi pelatihan untuk melakukan pembayaran tunai dan konfirmasi pendaftaran agar status diproses admin.
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            Kamu belum mendaftar pada pelatihan mana pun.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @foreach ($pendaftarans ?? [] as $pendaftaran)
        @php
            $namaPelatihan = $pendaftaran->pelatihan->judul ?? '-';
            $daftarAbsen = $pendaftaran->absensis ?? collect();
            $daftarMingguan = $pendaftaran->nilaiMingguans ?? collect();
            $nilaiRekap = $pendaftaran->nilai ?? null;
            $nilaiAkhirPeserta = $nilaiRekap->nilai_akhir ?? null;
        @endphp

        {{-- Modal Absensi Peserta --}}
        <div class="modal fade" id="absensiModal{{ $pendaftaran->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                    <div class="modal-header border-0 py-3 px-4 bg-lh-soft">
                        <h6 class="modal-title fw-bold mb-0 text-dark">
                            Riwayat Absensi &mdash; {{ $namaPelatihan }}
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-4">
                        @if ($daftarAbsen->isEmpty())
                            <div class="text-center py-4 text-muted small">
                                Belum ada catatan absensi untuk pelatihan ini.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 140px;">Pertemuan</th>
                                            <th style="width: 150px;">Tanggal</th>
                                            <th style="width: 120px;">Status</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($daftarAbsen as $ab)
                                            <tr>
                                                <td class="fw-semibold">Pertemuan ke-{{ $ab->pertemuan_ke ?? '-' }}</td>
                                                <td>{{ $ab->tanggal ? \Carbon\Carbon::parse($ab->tanggal)->format('d M Y') : '-' }}</td>
                                                <td>
                                                    <span class="badge {{ $ab->status === 'Hadir' ? 'text-bg-success' : ($ab->status === 'Alpha' ? 'text-bg-danger' : 'text-bg-warning') }}">
                                                        {{ $ab->status }}
                                                    </span>
                                                </td>
                                                <td class="text-muted">{{ $ab->keterangan ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer border-0 px-4 py-3 bg-white">
                        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Nilai Peserta --}}
        <div class="modal fade" id="nilaiModal{{ $pendaftaran->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                    <div class="modal-header border-0 py-3 px-4 bg-lh-soft">
                        <h6 class="modal-title fw-bold mb-0 text-dark">
                            Rekap Nilai &mdash; {{ $namaPelatihan }}
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body p-4">
                        <h6 class="fw-bold mb-2 text-lh-primary">Ringkasan Nilai</h6>
                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <div class="p-3 rounded-3 border bg-light text-center">
                                    <div class="small text-muted">Nilai Sikap</div>
                                    <div class="fw-bold fs-6 mt-1">{{ !is_null($nilaiRekap?->nilai_sikap) ? number_format((float) $nilaiRekap->nilai_sikap, 2) : '-' }}</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 rounded-3 border bg-light text-center">
                                    <div class="small text-muted">Nilai Tugas</div>
                                    <div class="fw-bold fs-6 mt-1">{{ !is_null($nilaiRekap?->nilai_tugas) ? number_format((float) $nilaiRekap->nilai_tugas, 2) : '-' }}</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 rounded-3 border bg-light text-center">
                                    <div class="small text-muted">Nilai Akhir (30% Sikap + 70% Tugas)</div>
                                    <div class="fw-bold fs-6 mt-1">
                                        @if (!is_null($nilaiAkhirPeserta))
                                            {{ number_format((float) $nilaiAkhirPeserta, 2) }}
                                            <span class="badge ms-1 {{ (float) $nilaiAkhirPeserta >= 75 ? 'text-bg-success' : 'text-bg-danger' }}">
                                                {{ (float) $nilaiAkhirPeserta >= 75 ? 'Lulus' : 'Tidak Lulus' }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($nilaiRekap?->catatan)
                            <div class="alert alert-light border small py-2 px-3 rounded-3 mb-3">
                                <strong>Catatan Instruktur:</strong> {{ $nilaiRekap->catatan }}
                            </div>
                        @endif

                        <h6 class="fw-bold mb-2 text-lh-primary">Riwayat Nilai Mingguan</h6>
                        @if ($daftarMingguan->isEmpty())
                            <p class="text-muted small mb-0">Belum ada nilai mingguan yang tercatat untuk pelatihan ini.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 140px;">Minggu</th>
                                            <th style="width: 140px;">Nilai</th>
                                            <th>Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($daftarMingguan as $nm)
                                            <tr>
                                                <td>Minggu ke-{{ $nm->minggu_ke }}</td>
                                                <td class="fw-semibold">{{ number_format((float) $nm->nilai_mingguan, 2) }}</td>
                                                <td class="text-muted">{{ $nm->catatan ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer border-0 px-4 py-3 bg-white">
                        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endpush