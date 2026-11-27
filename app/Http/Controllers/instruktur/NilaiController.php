<?php

namespace App\Http\Controllers\Instruktur;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\NilaiMingguan;
use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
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
                    'nilais',
                ])
                ->where('instruktur_id', $instruktur->id)
                ->latest()
                ->get()
            : collect();

        return view('instruktur.nilai.index', compact('pelatihans'));
    }

    public function edit(Request $request, Pelatihan $pelatihan)
    {
        $instruktur = Auth::user()->instruktur;

        if (!$instruktur || $pelatihan->instruktur_id !== $instruktur->id) {
            abort(403);
        }

        $pendaftarans = Pendaftaran::with([
            'peserta.user',
            'nilai',
            'sertifikat',
            'nilaiMingguans' => function ($query) {
                $query->orderBy('minggu_ke');
            },
        ])
            ->where('pelatihan_id', $pelatihan->id)
            ->where('status', 'Diterima')
            ->get();

        $maxMingguTersimpan = (int) ($pendaftarans->flatMap(fn ($p) => $p->nilaiMingguans)->max('minggu_ke') ?? 0);

        $mingguAktif = (int) $request->input(
            'minggu_ke',
            old('minggu_ke', $maxMingguTersimpan > 0 ? $maxMingguTersimpan : 1)
        );
        $mingguAktif = max(1, min(52, $mingguAktif));

        $daftarMinggu = collect(range(1, max(12, $maxMingguTersimpan + 1, $mingguAktif)));

        return view('instruktur.nilai.edit', compact(
            'pelatihan',
            'pendaftarans',
            'mingguAktif',
            'daftarMinggu'
        ));
    }

    public function store(Request $request, Pelatihan $pelatihan)
    {
        $instruktur = Auth::user()->instruktur;

        if (!$instruktur || $pelatihan->instruktur_id !== $instruktur->id) {
            abort(403);
        }

        $validated = $request->validate([
            'minggu_ke' => ['required', 'integer', 'min:1', 'max:52'],
            'nilai' => ['required', 'array', 'min:1'],
            'nilai.*.nilai_sikap' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai.*.nilai_tugas' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai.*.catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'minggu_ke.required' => 'Pilih minggu keberapa terlebih dahulu.',
        ]);

        $mingguKe = (int) $validated['minggu_ke'];

        $pendaftarans = Pendaftaran::with(['nilai', 'nilaiMingguans'])
            ->where('pelatihan_id', $pelatihan->id)
            ->where('status', 'Diterima')
            ->get()
            ->keyBy('id');

        DB::transaction(function () use ($validated, $pendaftarans, $mingguKe) {
            foreach ($validated['nilai'] as $pendaftaranId => $item) {
                $pid = (int) $pendaftaranId;
                $pendaftaran = $pendaftarans->get($pid);

                if (!$pendaftaran) {
                    continue;
                }

                $sudahAdaMingguIni = $pendaftaran->nilaiMingguans->contains('minggu_ke', $mingguKe);
                if ($sudahAdaMingguIni) {
                    continue;
                }

                if (
                    !isset($item['nilai_sikap']) || $item['nilai_sikap'] === '' ||
                    !isset($item['nilai_tugas']) || $item['nilai_tugas'] === ''
                ) {
                    continue;
                }

                $sikap = (float) $item['nilai_sikap'];
                $tugas = (float) $item['nilai_tugas'];
                $nilaiAkhir = round(($sikap * 0.30) + ($tugas * 0.70), 2);

                $catatanInput = isset($item['catatan']) && trim((string) $item['catatan']) !== ''
                    ? trim((string) $item['catatan'])
                    : null;

                $catatanMingguan = $catatanInput
                    ? "M{$mingguKe} (Sikap: " . number_format($sikap, 2) . ", Tugas: " . number_format($tugas, 2) . "): {$catatanInput}"
                    : "M{$mingguKe} (Sikap: " . number_format($sikap, 2) . ", Tugas: " . number_format($tugas, 2) . ")";

                NilaiMingguan::updateOrCreate(
                    [
                        'pendaftaran_id' => $pid,
                        'minggu_ke' => $mingguKe,
                    ],
                    [
                        'nilai_mingguan' => $nilaiAkhir,
                        'catatan' => $catatanMingguan,
                    ]
                );

                $rataMingguan = NilaiMingguan::where('pendaftaran_id', $pid)->avg('nilai_mingguan');
                $rataMingguanBulat = $rataMingguan !== null ? round((float) $rataMingguan, 2) : $nilaiAkhir;

                Nilai::updateOrCreate(
                    ['pendaftaran_id' => $pid],
                    [
                        'nilai_mingguan' => $rataMingguanBulat,
                        'nilai_sikap' => $sikap,
                        'nilai_tugas' => $tugas,
                        'nilai_akhir' => $nilaiAkhir,
                        'catatan' => $catatanInput ?? $pendaftaran->nilai?->catatan,
                    ]
                );
            }
        });

        return redirect()
            ->route('instruktur.nilai.edit', ['pelatihan' => $pelatihan->id, 'minggu_ke' => $mingguKe])
            ->with('reset_form_nilai', true)
            ->with('success', "Data nilai Minggu ke-{$mingguKe} berhasil disimpan.");
    }

    public function destroyMingguan(Pelatihan $pelatihan, $nilaiMingguan)
    {
        $instruktur = Auth::user()->instruktur;

        if (!$instruktur || $pelatihan->instruktur_id !== $instruktur->id) {
            abort(403);
        }

        $mingguanRecord = NilaiMingguan::find($nilaiMingguan);

        if ($mingguanRecord) {
            $pendaftaran = Pendaftaran::with('nilai')
                ->where('id', $mingguanRecord->pendaftaran_id)
                ->where('pelatihan_id', $pelatihan->id)
                ->firstOrFail();

            $mingguDihapus = (int) $mingguanRecord->minggu_ke;

            DB::transaction(function () use ($mingguanRecord, $pendaftaran) {
                $mingguanRecord->delete();

                $sisaMingguan = NilaiMingguan::where('pendaftaran_id', $pendaftaran->id)
                    ->orderByDesc('minggu_ke')
                    ->get();

                if ($pendaftaran->nilai) {
                    if ($sisaMingguan->isEmpty()) {
                        $pendaftaran->nilai->delete();
                    } else {
                        $terbaru = $sisaMingguan->first();
                        $rataBaru = round((float) $sisaMingguan->avg('nilai_mingguan'), 2);
                        $pendaftaran->nilai->update([
                            'nilai_mingguan' => $rataBaru,
                            'nilai_akhir' => round((float) $terbaru->nilai_mingguan, 2),
                        ]);
                    }
                }
            });

            return redirect()
                ->route('instruktur.nilai.edit', ['pelatihan' => $pelatihan->id, 'minggu_ke' => $mingguDihapus])
                ->with('success', "Nilai Minggu ke-{$mingguDihapus} berhasil dihapus.");
        }

        $nilaiUtama = Nilai::where('id', $nilaiMingguan)->firstOrFail();

        return $this->destroyNilai($pelatihan, $nilaiUtama);
    }

    public function destroyNilai(Pelatihan $pelatihan, Nilai $nilai)
    {
        $instruktur = Auth::user()->instruktur;

        if (!$instruktur || $pelatihan->instruktur_id !== $instruktur->id) {
            abort(403);
        }

        $pendaftaran = Pendaftaran::where('id', $nilai->pendaftaran_id)
            ->where('pelatihan_id', $pelatihan->id)
            ->firstOrFail();

        $mingguTerkait = 1;

        DB::transaction(function () use ($nilai, $pendaftaran, &$mingguTerkait) {
            $terakhir = NilaiMingguan::where('pendaftaran_id', $pendaftaran->id)
                ->orderByDesc('minggu_ke')
                ->first();

            if ($terakhir) {
                $mingguTerkait = (int) $terakhir->minggu_ke;
                $terakhir->delete();
            }

            $sisaMingguan = NilaiMingguan::where('pendaftaran_id', $pendaftaran->id)->get();
            if ($sisaMingguan->isEmpty()) {
                $nilai->delete();
            } else {
                $rataBaru = round((float) $sisaMingguan->avg('nilai_mingguan'), 2);
                $nilai->update([
                    'nilai_mingguan' => $rataBaru,
                    'nilai_akhir' => $rataBaru,
                ]);
            }
        });

        return redirect()
            ->route('instruktur.nilai.edit', ['pelatihan' => $pelatihan->id, 'minggu_ke' => $mingguTerkait])
            ->with('success', "Data nilai peserta berhasil dihapus.");
    }
}