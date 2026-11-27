<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Instruktur;
use App\Models\Kategori;
use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use App\Models\Sertifikat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalKategori = Kategori::count();
        $totalPelatihan = Pelatihan::count();
        $totalInstruktur = Instruktur::count();
        $totalPeserta = Pendaftaran::distinct('peserta_id')->count('peserta_id');
        $totalPendaftaran = Pendaftaran::count();
        $totalSertifikat = Sertifikat::count();

        $pendaftaranTerbaru = Pendaftaran::with(['peserta.user', 'pelatihan'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalKategori',
            'totalPelatihan',
            'totalInstruktur',
            'totalPeserta',
            'totalPendaftaran',
            'totalSertifikat',
            'pendaftaranTerbaru'
        ));
    }
}