<?php

namespace App\Http\Controllers\Instruktur;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    public function index()
    {
        $instruktur = Auth::user()->instruktur;

        $pelatihans = $instruktur
            ? Pelatihan::with(['kategori'])
                ->withCount([
                    'pendaftarans as jumlah_peserta_aktif' => function ($query) {
                        $query->where('status', 'Diterima');
                    },
                    'absensis',
                ])
                ->where('instruktur_id', $instruktur->id)
                ->latest()
                ->get()
            : collect();

        return view('instruktur.absensi.index', compact('pelatihans'));
    }

    public function create(Request $request, Pelatihan $pelatihan)
    {
        $instruktur = Auth::user()->instruktur;

        if (!$instruktur || $pelatihan->instruktur_id !== $instruktur->id) {
            abort(403);
        }

        $tanggal = $request->input('tanggal', now()->toDateString());

        $pendaftarans = Pendaftaran::with([
            'peserta.user',
            'absensis' => function ($query) {
                $query->orderBy('pertemuan_ke')->orderBy('tanggal');
            },
        ])
            ->where('pelatihan_id', $pelatihan->id)
            ->where('status', 'Diterima')
            ->get();

        $pendaftaranIds = $pendaftarans->pluck('id');

        $absensis = Absensi::whereIn('pendaftaran_id', $pendaftaranIds)
            ->whereDate('tanggal', $tanggal)
            ->get()
            ->keyBy('pendaftaran_id');

        $maxPertemuan = Absensi::whereIn('pendaftaran_id', $pendaftaranIds)->max('pertemuan_ke') ?? 0;
        $pertemuanAktif = (int) $request->input(
            'pertemuan_ke',
            $absensis->first()?->pertemuan_ke ?? ($maxPertemuan > 0 ? $maxPertemuan : 1)
        );
        $pertemuanAktif = max(1, $pertemuanAktif);

        return view('instruktur.absensi.create', compact(
            'pelatihan',
            'tanggal',
            'pertemuanAktif',
            'pendaftarans',
            'absensis'
        ));
    }

    public function store(Request $request, Pelatihan $pelatihan)
    {
        $instruktur = Auth::user()->instruktur;

        if (!$instruktur || $pelatihan->instruktur_id !== $instruktur->id) {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'pertemuan_ke' => ['nullable', 'integer', 'min:1'],
            'absensi' => ['required', 'array', 'min:1'],
            'absensi.*.status' => ['required', 'in:Hadir,Izin,Sakit,Alpha'],
            'absensi.*.keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $validPendaftaranIds = Pendaftaran::where('pelatihan_id', $pelatihan->id)
            ->where('status', 'Diterima')
            ->pluck('id')
            ->flip();

        $pertemuanKe = (int) ($validated['pertemuan_ke'] ?? 1);

        DB::transaction(function () use ($validated, $validPendaftaranIds, $pertemuanKe) {
            foreach ($validated['absensi'] as $pendaftaranId => $item) {
                $pid = (int) $pendaftaranId;

                if (!$validPendaftaranIds->has($pid)) {
                    continue;
                }

                Absensi::updateOrCreate(
                    [
                        'pendaftaran_id' => $pid,
                        'tanggal' => $validated['tanggal'],
                    ],
                    [
                        'pertemuan_ke' => $pertemuanKe,
                        'status' => $item['status'],
                        'keterangan' => $item['keterangan'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('instruktur.absensi.create', [
                'pelatihan' => $pelatihan->id,
                'tanggal' => $validated['tanggal'],
                'pertemuan_ke' => $pertemuanKe,
            ])
            ->with('success', "Data absensi Pertemuan ke-{$pertemuanKe} (" . $validated['tanggal'] . ") berhasil disimpan.");
    }
}