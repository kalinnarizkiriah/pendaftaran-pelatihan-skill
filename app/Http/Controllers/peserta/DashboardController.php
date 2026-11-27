<?php

namespace App\Http\Controllers\peserta;

use App\Http\Controllers\Controller;
use App\Models\Instruktur;
use App\Models\Kategori;
use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $peserta = $user?->peserta ?? null;

        $kategoris = Kategori::orderBy('nama')->get();

        $pelatihans = Pelatihan::with(['kategori', 'instruktur.user'])
            ->withCount([
                'pendaftarans as peserta_diterima_count' => function ($query) {
                    $query->where('status', 'Diterima');
                },
            ])
            ->where('status', 'Dibuka')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = '%' . $request->q . '%';
                $query->where('judul', 'like', $keyword);
            })
            ->when($request->filled('kategori_id'), function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori_id);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $instrukturs = Instruktur::with(['user', 'pelatihans.kategori'])
            ->whereHas('user', function ($query) {
                $query->where('status', 'Aktif');
            })
            ->get();

        $pendaftarans = collect();
        $sertifikats = collect();

        if ($peserta) {
            $pendaftarans = Pendaftaran::with(['pelatihan.kategori'])
                ->where('peserta_id', $peserta->id)
                ->latest()
                ->get();

            $sertifikats = Sertifikat::with(['pendaftaran.pelatihan'])
                ->whereHas('pendaftaran', function ($query) use ($peserta) {
                    $query->where('peserta_id', $peserta->id);
                })
                ->latest()
                ->get();
        }

        $totalPelatihan = Pelatihan::where('status', 'Dibuka')->count();
        $totalPendaftaran = Pendaftaran::count();
        $totalSertifikat = Sertifikat::count();

        return view('peserta.katalog.index', compact(
            'user',
            'peserta',
            'kategoris',
            'pelatihans',
            'instrukturs',
            'pendaftarans',
            'sertifikats',
            'totalPelatihan',
            'totalPendaftaran',
            'totalSertifikat'
        ));
    }

    public function show(Pelatihan $pelatihan)
    {
        $pelatihan->load(['kategori', 'instruktur.user'])
            ->loadCount([
                'pendaftarans as peserta_diterima_count' => function ($query) {
                    $query->where('status', 'Diterima');
                },
            ]);

        $sudahDaftar = false;
        if (Auth::check() && Auth::user()->peserta) {
            $sudahDaftar = Pendaftaran::where('peserta_id', Auth::user()->peserta->id)
                ->where('pelatihan_id', $pelatihan->id)
                ->exists();
        }

        return view('peserta.katalog.show', compact('pelatihan', 'sudahDaftar'));
    }
}