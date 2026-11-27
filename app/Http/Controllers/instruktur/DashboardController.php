<?php

namespace App\Http\Controllers\Instruktur;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Nilai;
use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $instruktur = $user?->instruktur;

        if ($instruktur) {
            $pelatihanIds = Pelatihan::where('instruktur_id', $instruktur->id)->pluck('id');
            $pendaftaranIds = Pendaftaran::whereIn('pelatihan_id', $pelatihanIds)->pluck('id');

            $totalPelatihan = $pelatihanIds->count();
            $totalAbsensi = Absensi::whereIn('pendaftaran_id', $pendaftaranIds)->count();
            $totalNilai = Nilai::whereIn('pendaftaran_id', $pendaftaranIds)->count();
        } else {
            $totalPelatihan = 0;
            $totalAbsensi = 0;
            $totalNilai = 0;
        }

        return view('instruktur.index', compact(
            'user',
            'instruktur',
            'totalPelatihan',
            'totalAbsensi',
            'totalNilai'
        ));
    }
}