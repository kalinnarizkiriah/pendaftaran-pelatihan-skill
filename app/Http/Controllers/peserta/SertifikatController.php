<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use Illuminate\Support\Facades\Auth;

class SertifikatController extends Controller
{
    /**
     * Tampilkan daftar sertifikat milik peserta yang sedang login.
     */
    public function index()
    {
        $peserta = Auth::user()->peserta;

        $sertifikats = $peserta
            ? Sertifikat::with(['pendaftaran.pelatihan.kategori', 'pendaftaran.nilai'])
                ->whereHas('pendaftaran', function ($query) use ($peserta) {
                    $query->where('peserta_id', $peserta->id);
                })
                ->latest()
                ->get()
            : collect();

        return view('peserta.sertifikat.index', compact('sertifikats'));
    }

    /**
     * Tampilkan detail / halaman cetak sertifikat milik peserta.
     */
    public function show(Sertifikat $sertifikat)
    {
        $peserta = Auth::user()->peserta;

        if (!$peserta || $sertifikat->pendaftaran?->peserta_id !== $peserta->id) {
            abort(403);
        }

        $sertifikat->load(['pendaftaran.peserta.user', 'pendaftaran.pelatihan.instruktur.user', 'pendaftaran.nilai']);

        return view('peserta.sertifikat.show', compact('sertifikat'));
    }
}