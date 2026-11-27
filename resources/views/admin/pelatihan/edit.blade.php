@extends('admin.index')

@section('title', 'Edit Pelatihan')
@section('page-title', 'Edit Data Pelatihan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Form Edit Pelatihan</h5>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.pelatihan.update', $pelatihan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="judul" class="form-label fw-medium">
                                Nama Pelatihan <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="judul"
                                   name="judul"
                                   value="{{ old('judul', $pelatihan->judul ?? $pelatihan->nama_pelatihan) }}"
                                   class="form-control @error('judul') is-invalid @enderror"
                                   required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="kategori_id" class="form-label fw-medium">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select id="kategori_id"
                                    name="kategori_id"
                                    class="form-select @error('kategori_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategoris ?? [] as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ old('kategori_id', $pelatihan->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori ?? $kategori->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="instruktur_id" class="form-label fw-medium">
                                Instruktur <span class="text-danger">*</span>
                            </label>
                            <select id="instruktur_id"
                                    name="instruktur_id"
                                    class="form-select @error('instruktur_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Instruktur --</option>
                                @foreach ($instrukturs ?? [] as $instruktur)
                                    <option value="{{ $instruktur->id }}"
                                        {{ old('instruktur_id', $pelatihan->instruktur_id) == $instruktur->id ? 'selected' : '' }}>
                                        {{ $instruktur->user->name ?? $instruktur->nama ?? $instruktur->name ?? 'Instruktur #' . $instruktur->id }}
                                    </option>
                                @endforeach
                            </select>
                            @error('instruktur_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="harga" class="form-label fw-medium">
                                Biaya (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   id="harga"
                                   name="harga"
                                   min="0"
                                   step="1000"
                                   value="{{ old('harga', $pelatihan->harga ?? $pelatihan->biaya ?? 0) }}"
                                   class="form-control @error('harga') is-invalid @enderror"
                                   required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="kuota" class="form-label fw-medium">
                                Kuota Peserta <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   id="kuota"
                                   name="kuota"
                                   min="1"
                                   value="{{ old('kuota', $pelatihan->kuota ?? 20) }}"
                                   class="form-control @error('kuota') is-invalid @enderror"
                                   required>
                            @error('kuota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="tanggal_mulai" class="form-label fw-medium">
                                Tanggal Mulai <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                   id="tanggal_mulai"
                                   name="tanggal_mulai"
                                   value="{{ old('tanggal_mulai', $pelatihan->tanggal_mulai ? \Illuminate\Support\Carbon::parse($pelatihan->tanggal_mulai)->format('Y-m-d') : '') }}"
                                   class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                   required>
                            @error('tanggal_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="tanggal_selesai" class="form-label fw-medium">
                                Tanggal Selesai <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                   id="tanggal_selesai"
                                   name="tanggal_selesai"
                                   value="{{ old('tanggal_selesai', $pelatihan->tanggal_selesai ? \Illuminate\Support\Carbon::parse($pelatihan->tanggal_selesai)->format('Y-m-d') : '') }}"
                                   class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                   required>
                            @error('tanggal_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="jam_mulai" class="form-label fw-medium">
                                Jam Mulai <span class="text-danger">*</span>
                            </label>
                            <input type="time"
                                   id="jam_mulai"
                                   name="jam_mulai"
                                   value="{{ old('jam_mulai', $pelatihan->jam_mulai ? \Illuminate\Support\Carbon::parse($pelatihan->jam_mulai)->format('H:i') : '08:00') }}"
                                   class="form-control @error('jam_mulai') is-invalid @enderror"
                                   required>
                            @error('jam_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="jam_selesai" class="form-label fw-medium">
                                Jam Selesai <span class="text-danger">*</span>
                            </label>
                            <input type="time"
                                   id="jam_selesai"
                                   name="jam_selesai"
                                   value="{{ old('jam_selesai', $pelatihan->jam_selesai ? \Illuminate\Support\Carbon::parse($pelatihan->jam_selesai)->format('H:i') : '16:00') }}"
                                   class="form-control @error('jam_selesai') is-invalid @enderror"
                                   required>
                            @error('jam_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label fw-medium">
                                Status <span class="text-danger">*</span>
                            </label>
                            <select id="status"
                                    name="status"
                                    class="form-select @error('status') is-invalid @enderror"
                                    required>
                                @php $currentStatus = old('status', $pelatihan->status ?? 'Dibuka'); @endphp
                                <option value="Draft" {{ $currentStatus === 'Draft' ? 'selected' : '' }}>Draft</option>
                                <option value="Dibuka" {{ $currentStatus === 'Dibuka' ? 'selected' : '' }}>Dibuka</option>
                                <option value="Berjalan" {{ $currentStatus === 'Berjalan' ? 'selected' : '' }}>Berjalan</option>
                                <option value="Selesai" {{ $currentStatus === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="deskripsi" class="form-label fw-medium">Deskripsi Pelatihan</label>
                            <textarea id="deskripsi"
                                      name="deskripsi"
                                      rows="4"
                                      class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $pelatihan->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.pelatihan.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-info px-4">
                            Perbarui Pelatihan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection