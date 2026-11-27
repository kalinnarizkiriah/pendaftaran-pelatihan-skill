<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    /**
     * Tampilkan daftar pelatihan yang dibuka & riwayat pendaftaran peserta.
     */
    public function index()
    {
        $peserta = Auth::user()->peserta;

        $pelatihans = Pelatihan::with(['kategori', 'instruktur.user'])
            ->withCount([
                'pendaftarans as jumlah_terdaftar' => function ($query) {
                    $query->whereIn('status', ['Menunggu', 'Diterima']);
                },
            ])
            ->where('status', 'Dibuka')
            ->latest()
            ->get();

        $pendaftarans = $peserta
            ? Pendaftaran::with([
                'pelatihan.kategori',
                'pelatihan.instruktur.user',
                'absensis' => function ($query) {
                    $query->orderBy('pertemuan_ke')->orderBy('tanggal');
                },
                'nilai',
                'nilaiMingguans' => function ($query) {
                    $query->orderBy('minggu_ke');
                },
                'sertifikat',
            ])
                ->where('peserta_id', $peserta->id)
                ->latest()
                ->get()
            : collect();

        return view('peserta.pendaftaran.index', compact('pelatihans', 'pendaftarans'));
    }

    /**
     * Proses pendaftaran peserta ke pelatihan tertentu.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelatihan_id' => ['required', 'exists:pelatihans,id'],
        ]);

        $peserta = Auth::user()->peserta;

        if (!$peserta) {
            return back()->withErrors([
                'pelatihan_id' => 'Profil peserta belum lengkap. Silakan lengkapi data profil terlebih dahulu.',
            ]);
        }

        try {
            DB::transaction(function () use ($peserta, $validated) {
                $pelatihan = Pelatihan::lockForUpdate()->findOrFail($validated['pelatihan_id']);

                if ($pelatihan->status !== 'Dibuka') {
                    throw new \RuntimeException('Pelatihan ini sedang tidak membuka pendaftaran.');
                }

                $sudahTerdaftar = Pendaftaran::where('peserta_id', $peserta->id)
                    ->where('pelatihan_id', $pelatihan->id)
                    ->whereIn('status', ['Menunggu', 'Diterima'])
                    ->exists();

                if ($sudahTerdaftar) {
                    throw new \RuntimeException('Anda sudah terdaftar pada pelatihan ini.');
                }

                if (!is_null($pelatihan->kuota)) {
                    $terisi = Pendaftaran::where('pelatihan_id', $pelatihan->id)
                        ->whereIn('status', ['Menunggu', 'Diterima'])
                        ->lockForUpdate()
                        ->count();

                    if ($terisi >= (int) $pelatihan->kuota) {
                        throw new \RuntimeException('Kuota pelatihan sudah penuh.');
                    }
                }

                Pendaftaran::create([
                    'peserta_id' => $peserta->id,
                    'pelatihan_id' => $pelatihan->id,
                    'status' => 'Menunggu',
                    'tanggal_daftar' => now()->toDateString(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors([
                'pelatihan_id' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('peserta.pendaftaran.index')
            ->with('success', 'Pendaftaran pelatihan berhasil dikirim. Pembayaran hanya menerima tunai (cash), silakan datang langsung ke tempat pelatihan untuk melakukan pembayaran dan konfirmasi.');
    }

    /**
     * Batalkan pendaftaran yang masih berstatus Menunggu.
     */
    public function cancel(Pendaftaran $pendaftaran)
    {
        $peserta = Auth::user()->peserta;

        if (!$peserta || $pendaftaran->peserta_id !== $peserta->id) {
            abort(403);
        }

        $bisaDibatalkan = false;

        DB::transaction(function () use ($pendaftaran, &$bisaDibatalkan) {
            $locked = Pendaftaran::lockForUpdate()->find($pendaftaran->id);

            if (!$locked || $locked->status !== 'Menunggu') {
                return;
            }

            $locked->update([
                'status' => 'Dibatalkan',
            ]);

            $bisaDibatalkan = true;
        });

        if (!$bisaDibatalkan) {
            return back()->withErrors([
                'status' => 'Pendaftaran hanya dapat dibatalkan saat statusnya masih Menunggu.',
            ]);
        }

        return redirect()
            ->route('peserta.pendaftaran.index')
            ->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}