@php
    $jumlahPendaftaranMenunggu = \App\Models\Pendaftaran::whereRaw('LOWER(status) = ?', ['menunggu'])->count();
@endphp

<aside class="admin-sidebar d-flex flex-column" style="min-height: 100vh;">
    <div class="sidebar-top-brand">
        <div class="d-flex align-items-center gap-3">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3"
                 style="width: 40px; height: 40px; background-color: rgba(255,255,255,0.16);">
                <i class="bi bi-mortarboard-fill fs-5 text-white"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-white brand-font">Pelatihan Skill</h5>
                <small style="color: rgba(255,255,255,0.72); font-size: 0.74rem;">Panel Admin Lembaga</small>
            </div>
        </div>
    </div>

    <ul class="nav nav-pills flex-column gap-1 mt-3 mb-auto">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.kategori.index') }}"
               class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                <span>Kategori Pelatihan</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.pelatihan.index') }}"
               class="nav-link {{ request()->routeIs('admin.pelatihan.*') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark-fill"></i>
                <span>Data Pelatihan</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.pendaftaran.index') }}"
               class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-check-fill"></i>
                    <span>Konfirmasi Pendaftaran</span>
                </span>
                @if ($jumlahPendaftaranMenunggu > 0)
                    <span class="badge rounded-pill bg-danger" title="{{ $jumlahPendaftaranMenunggu }} pendaftaran menunggu konfirmasi">
                        {{ $jumlahPendaftaranMenunggu }}
                    </span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.sertifikat.index') }}"
               class="nav-link {{ request()->routeIs('admin.sertifikat.*') ? 'active' : '' }}">
                <i class="bi bi-award-fill"></i>
                <span>Sertifikat Peserta</span>
            </a>
        </li>
    </ul>

    <div class="p-3" style="border-top: 1px solid rgba(255,255,255,0.14);">
        <button type="button"
                class="btn w-100 d-flex align-items-center justify-content-center gap-2"
                data-bs-toggle="modal"
                data-bs-target="#logoutModal"
                style="background-color: rgba(255,255,255,0.14); color: #ffffff; border: 1px solid rgba(255,255,255,0.22);">
            <i class="bi bi-box-arrow-right"></i>
            <span>Keluar</span>
        </button>
    </div>
</aside>

<!-- Modal Konfirmasi Keluar -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 14px; overflow: hidden;">
            <div class="modal-header border-0 py-3 px-4" style="background-color: #f9eaee; color: #781d35;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                    <h6 class="modal-title fw-bold mb-0" id="logoutModalLabel">Konfirmasi Keluar</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4 py-4">
                <p class="mb-0" style="color: #24171b;">
                    Yakin ingin keluar dari halaman ini? Sesi admin kamu akan diakhiri.
                </p>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>