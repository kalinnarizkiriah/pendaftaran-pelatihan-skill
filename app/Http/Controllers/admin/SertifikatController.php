<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SertifikatController extends Controller
{
    private const NILAI_MINIMAL_LULUS = 75;

    public function index()
    {
        $sertifikats = Sertifikat::with(['pendaftaran.peserta.user', 'pendaftaran.pelatihan', 'pendaftaran.nilai'])
            ->latest()
            ->get();

        return view('admin.sertifikat.index', compact('sertifikats'));
    }

    public function create()
    {
        $calonPenerima = Pendaftaran::with(['peserta.user', 'pelatihan', 'nilai'])
            ->where('status', 'Diterima')
            ->whereDoesntHave('sertifikat')
            ->whereHas('nilai', function ($query) {
                $query->where('nilai_akhir', '>=', self::NILAI_MINIMAL_LULUS);
            })
            ->get();

        return view('admin.sertifikat.create', compact('calonPenerima'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pendaftaran_id' => ['required', 'exists:pendaftarans,id'],
            'nomor_sertifikat' => ['nullable', 'string', 'max:100', 'unique:sertifikats,nomor_sertifikat'],
            'tanggal_terbit' => ['nullable', 'date'],
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'file.required' => 'Silakan pilih file gambar sertifikat terlebih dahulu.',
            'file.image' => 'File sertifikat harus berupa gambar.',
            'file.mimes' => 'Format gambar sertifikat harus JPG, JPEG, PNG, atau WEBP.',
            'file.max' => 'Ukuran file gambar sertifikat maksimal 5 MB.',
        ]);

        $pathFile = null;

        try {
            if ($request->hasFile('file')) {
                $pathFile = $request->file('file')->store('sertifikats', 'public');
            }

            DB::transaction(function () use ($validated, $pathFile) {
                $pendaftaran = Pendaftaran::with(['nilai', 'sertifikat'])
                    ->lockForUpdate()
                    ->findOrFail($validated['pendaftaran_id']);

                if ($pendaftaran->status !== 'Diterima') {
                    throw new \RuntimeException('Pendaftaran peserta belum berstatus Diterima.');
                }

                $nilaiAkhir = $pendaftaran->nilai?->nilai_akhir;

                if ($nilaiAkhir === null || $nilaiAkhir < self::NILAI_MINIMAL_LULUS) {
                    throw new \RuntimeException(
                        'Sertifikat hanya dapat diterbitkan untuk peserta dengan nilai akhir minimal ' . self::NILAI_MINIMAL_LULUS . '.'
                    );
                }

                if ($pendaftaran->sertifikat) {
                    throw new \RuntimeException('Sertifikat untuk pendaftaran ini sudah diterbitkan.');
                }

                $nomorSertifikat = !empty($validated['nomor_sertifikat'])
                    ? $validated['nomor_sertifikat']
                    : 'CERT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

                Sertifikat::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'nomor_sertifikat' => $nomorSertifikat,
                    'tanggal_terbit' => $validated['tanggal_terbit'] ?? now()->toDateString(),
                    'file' => $pathFile,
                ]);
            });
        } catch (\Throwable $e) {
            if ($pathFile && \Illuminate\Support\Facades\Storage::disk('public')->exists($pathFile)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($pathFile);
            }

            if ($e instanceof \RuntimeException) {
                return back()
                    ->withInput()
                    ->withErrors(['pendaftaran_id' => $e->getMessage()]);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.sertifikat.index')
            ->with('success', 'Sertifikat berhasil diterbitkan dan file gambar tersimpan.');
    }
}