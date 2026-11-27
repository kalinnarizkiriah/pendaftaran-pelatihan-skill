<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    /**
     * Tampilkan daftar semua pendaftaran peserta untuk konfirmasi pembayaran tunai (cash).
     */
    public function index()
    {
        $pendaftarans = Pendaftaran::with(['peserta.user', 'pelatihan.kategori', 'pelatihan.instruktur.user'])
            ->orderByRaw("CASE WHEN LOWER(status) = 'menunggu' THEN 0 ELSE 1 END")
            ->latest()
            ->get();

        $jumlahMenunggu = $pendaftarans->filter(function ($item) {
            return strtolower((string) $item->status) === 'menunggu';
        })->count();

        return view('admin.pendaftaran.index', compact('pendaftarans', 'jumlahMenunggu'));
    }

    /**
     * Perbarui status pendaftaran peserta setelah pembayaran tunai (cash) di tempat.
     */
    public function updateStatus(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu,Diterima,Ditolak,Dibatalkan'],
        ]);

        $kuotaPenuh = false;

        DB::transaction(function () use ($validated, $pendaftaran, &$kuotaPenuh) {
            $pelatihan = $pendaftaran->pelatihan_id
                ? Pelatihan::lockForUpdate()->find($pendaftaran->pelatihan_id)
                : null;

            if ($validated['status'] === 'Diterima' && $pendaftaran->status !== 'Diterima' && $pelatihan) {
                $jumlahDiterima = Pendaftaran::where('pelatihan_id', $pelatihan->id)
                    ->where('status', 'Diterima')
                    ->where('id', '!=', $pendaftaran->id)
                    ->lockForUpdate()
                    ->count();

                if (!is_null($pelatihan->kuota) && $jumlahDiterima >= (int) $pelatihan->kuota) {
                    $kuotaPenuh = true;
                    return;
                }
            }

            $pendaftaran->update([
                'status' => $validated['status'],
            ]);
        });

        if ($kuotaPenuh) {
            return back()->withErrors([
                'status' => 'Kuota pelatihan sudah penuh. Tidak dapat menerima peserta tambahan.',
            ]);
        }

        return back()->with('success', 'Status pendaftaran peserta berhasil diperbarui menjadi ' . $validated['status'] . '.');
    }

    /**
     * Hapus data pendaftaran peserta beserta data terkait jika ada.
     */
    public function destroy(Pendaftaran $pendaftaran)
    {
        DB::transaction(function () use ($pendaftaran) {
            if (method_exists($pendaftaran, 'absensis')) {
                $pendaftaran->absensis()->delete();
            }

            if (method_exists($pendaftaran, 'nilaiMingguans')) {
                $pendaftaran->nilaiMingguans()->delete();
            }

            if (method_exists($pendaftaran, 'nilai')) {
                $pendaftaran->nilai()->delete();
            }

            if (method_exists($pendaftaran, 'sertifikat')) {
                $pendaftaran->sertifikat()->delete();
            }

            $pendaftaran->delete();
        });

        return back()->with('success', 'Data pendaftaran peserta berhasil dihapus.');
    }
}