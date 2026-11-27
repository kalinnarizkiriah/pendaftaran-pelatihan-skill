@extends('admin.index')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori Pelatihan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-semibold">Form Edit Kategori</h5>
                    <small class="text-muted">Perbarui data kategori beserta instruktur dan program pelatihannya</small>
                </div>
            </div>

            <div class="card-body">
                @php
                    $defaultInstrukturId = old('instruktur_id', $pelatihan->instruktur_id ?? '');
                    $defaultHarga = old('harga', $pelatihan->harga ?? 350000);
                    $defaultKuota = old('kuota', $pelatihan->kuota ?? 20);
                    $defaultTanggalMulai = old('tanggal_mulai', $pelatihan->tanggal_mulai ?? now()->addDays(7)->toDateString());
                    $defaultTanggalSelesai = old('tanggal_selesai', $pelatihan->tanggal_selesai ?? now()->addDays(37)->toDateString());
                    $defaultJamMulai = old('jam_mulai', ($pelatihan && $pelatihan->jam_mulai) ? substr((string) $pelatihan->jam_mulai, 0, 5) : '09:00');
                    $defaultJamSelesai = old('jam_selesai', ($pelatihan && $pelatihan->jam_selesai) ? substr((string) $pelatihan->jam_selesai, 0, 5) : '12:00');
                @endphp

                <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label fw-medium">
                            Nama Kategori / Program Pelatihan <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="nama_kategori"
                               name="nama_kategori"
                               value="{{ old('nama_kategori', $kategori->nama) }}"
                               class="form-control @error('nama_kategori') is-invalid @enderror"
                               placeholder="Contoh: Pemasaran Digital"
                               required>
                        @error('nama_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="instruktur_id" class="form-label fw-medium">
                            Instruktur Pengajar <span class="text-danger">*</span>
                        </label>
                        <select id="instruktur_id"
                                name="instruktur_id"
                                class="form-select @error('instruktur_id') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Instruktur yang Mengajar --</option>
                            @foreach ($instrukturs ?? [] as $instruktur)
                                @php
                                    $namaInstruktur = data_get($instruktur, 'user.name')
                                        ?? data_get($instruktur, 'nama')
                                        ?? 'Instruktur #' . $instruktur->id;
                                    $keahlian = data_get($instruktur, 'keahlian') ?? data_get($instruktur, 'bidang');
                                @endphp
                                <option value="{{ $instruktur->id }}" {{ (string) $defaultInstrukturId === (string) $instruktur->id ? 'selected' : '' }}>
                                    {{ $namaInstruktur }}{{ $keahlian ? ' (' . $keahlian . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('instruktur_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="harga" class="form-label fw-medium">Biaya Pelatihan (Rp)</label>
                            <input type="number"
                                   id="harga"
                                   name="harga"
                                   min="0"
                                   step="1000"
                                   value="{{ $defaultHarga }}"
                                   class="form-control @error('harga') is-invalid @enderror"
                                   placeholder="Contoh: 350000">
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="kuota" class="form-label fw-medium">Kuota Peserta</label>
                            <input type="number"
                                   id="kuota"
                                   name="kuota"
                                   min="1"
                                   value="{{ $defaultKuota }}"
                                   class="form-control @error('kuota') is-invalid @enderror"
                                   placeholder="Contoh: 20">
                            @error('kuota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="tanggal_mulai" class="form-label fw-medium">Tanggal Mulai</label>
                            <input type="date"
                                   id="tanggal_mulai"
                                   name="tanggal_mulai"
                                   value="{{ $defaultTanggalMulai }}"
                                   class="form-control @error('tanggal_mulai') is-invalid @enderror">
                            @error('tanggal_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal_selesai" class="form-label fw-medium">Tanggal Selesai</label>
                            <input type="date"
                                   id="tanggal_selesai"
                                   name="tanggal_selesai"
                                   value="{{ $defaultTanggalSelesai }}"
                                   class="form-control @error('tanggal_selesai') is-invalid @enderror">
                            @error('tanggal_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="jam_mulai" class="form-label fw-medium">Jam Mulai</label>
                            <input type="time"
                                   id="jam_mulai"
                                   name="jam_mulai"
                                   value="{{ $defaultJamMulai }}"
                                   class="form-control @error('jam_mulai') is-invalid @enderror">
                            @error('jam_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="jam_selesai" class="form-label fw-medium">Jam Selesai</label>
                            <input type="time"
                                   id="jam_selesai"
                                   name="jam_selesai"
                                   value="{{ $defaultJamSelesai }}"
                                   class="form-control @error('jam_selesai') is-invalid @enderror">
                            @error('jam_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label fw-medium">Deskripsi</label>
                        <textarea id="deskripsi"
                                  name="deskripsi"
                                  rows="4"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Tuliskan deskripsi singkat kategori & program pelatihan">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-info px-4">
                            Perbarui Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection