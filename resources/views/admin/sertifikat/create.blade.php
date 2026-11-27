@extends('admin.index')

@section('title', 'Tambah Sertifikat')
@section('page-title', 'Terbitkan Sertifikat Peserta')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-semibold">Terbitkan Sertifikat</h5>
                    <small class="text-muted">Pilih peserta lulus, lengkapi detail, dan unggah file gambar sertifikat</small>
                </div>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.sertifikat.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="pendaftaran_id" class="form-label fw-medium">
                            Peserta Lulus <span class="text-danger">*</span>
                        </label>
                        <select id="pendaftaran_id"
                                name="pendaftaran_id"
                                class="form-select @error('pendaftaran_id') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Peserta --</option>
                            @foreach ($calonPenerima ?? [] as $pendaftaran)
                                @php
                                    $pesertaLabel = $pendaftaran->peserta->user->name
                                        ?? $pendaftaran->peserta->name
                                        ?? $pendaftaran->user->name
                                        ?? 'Peserta';
                                    $pelatihanLabel = $pendaftaran->pelatihan->nama_pelatihan
                                        ?? $pendaftaran->pelatihan->judul
                                        ?? 'Pelatihan';
                                    $nilaiLabel = $pendaftaran->nilai->nilai_akhir ?? '-';
                                @endphp
                                <option value="{{ $pendaftaran->id }}" {{ old('pendaftaran_id') == $pendaftaran->id ? 'selected' : '' }}>
                                    {{ $pesertaLabel }} — {{ $pelatihanLabel }} (Nilai: {{ $nilaiLabel }})
                                </option>
                            @endforeach
                        </select>
                        @error('pendaftaran_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nomor_sertifikat" class="form-label fw-medium">Nomor Sertifikat</label>
                        <input type="text"
                               id="nomor_sertifikat"
                               name="nomor_sertifikat"
                               value="{{ old('nomor_sertifikat') }}"
                               class="form-control @error('nomor_sertifikat') is-invalid @enderror"
                               placeholder="Kosongkan agar dibuat otomatis">
                        @error('nomor_sertifikat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_terbit" class="form-label fw-medium">Tanggal Terbit</label>
                        <input type="date"
                               id="tanggal_terbit"
                               name="tanggal_terbit"
                               value="{{ old('tanggal_terbit', date('Y-m-d')) }}"
                               class="form-control @error('tanggal_terbit') is-invalid @enderror">
                        @error('tanggal_terbit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="file" class="form-label fw-medium">
                            File Gambar Sertifikat <span class="text-danger">*</span>
                        </label>
                        <input type="file"
                               id="file"
                               name="file"
                               accept=".jpg,.jpeg,.png,.webp,image/*"
                               class="form-control @error('file') is-invalid @enderror"
                               required>
                        <small class="text-muted d-block mt-1">
                            Format: JPG, JPEG, PNG, atau WEBP (maksimal 5 MB).
                        </small>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div id="previewSertifikatWrap" class="mt-3 d-none">
                            <small class="text-muted d-block mb-1">Pratinjau Gambar:</small>
                            <img id="previewSertifikatImg"
                                 src="#"
                                 alt="Pratinjau Sertifikat"
                                 class="img-thumbnail rounded"
                                 style="max-height: 220px; object-fit: contain;">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.sertifikat.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-award me-1"></i> Terbitkan Sertifikat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('file');
    const previewWrap = document.getElementById('previewSertifikatWrap');
    const previewImg = document.getElementById('previewSertifikatImg');

    if (fileInput && previewWrap && previewImg) {
        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) {
                previewWrap.classList.add('d-none');
                previewImg.src = '#';
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewWrap.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endsection