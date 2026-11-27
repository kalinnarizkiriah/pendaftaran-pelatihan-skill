@extends('admin.index')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori Pelatihan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-semibold">Form Tambah Kategori</h5>
                    <small class="text-muted">Menambahkan kategori sekaligus membuka program pelatihannya di katalog peserta</small>
                </div>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label fw-medium">
                            Nama Kategori / Program Pelatihan <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="nama_kategori"
                               name="nama_kategori"
                               value="{{ old('nama_kategori') }}"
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
                                <option value="{{ $instruktur->id }}" {{ old('instruktur_id') == $instruktur->id ? 'selected' : '' }}>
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
                                   value="{{ old('harga', 350000) }}"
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
                                   value="{{ old('kuota', 20) }}"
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
                                   value="{{ old('tanggal_mulai', now()->addDays(7)->toDateString()) }}"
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
                                   value="{{ old('tanggal_selesai', now()->addDays(37)->toDateString()) }}"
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
                                   value="{{ old('jam_mulai', '09:00') }}"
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
                                   value="{{ old('jam_selesai', '12:00') }}"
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
                                  placeholder="Tuliskan deskripsi singkat kategori & program pelatihan">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-info px-4">
                            Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection