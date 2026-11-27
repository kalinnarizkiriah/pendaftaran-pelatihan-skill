<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instruktur;
use App\Models\Kategori;
use App\Models\Pelatihan;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;

class PelatihanController extends Controller
{
    /**
     * Tampilkan daftar program pelatihan.
     */
    public function index()
    {
        $pelatihans = Pelatihan::with(['kategori', 'instruktur.user'])
            ->withCount('pendaftarans')
            ->latest()
            ->get();

        return view('admin.pelatihan.index', compact('pelatihans'));
    }

    /**
     * Tampilkan form tambah pelatihan.
     */
    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        $instrukturs = Instruktur::with('user')->get();

        return view('admin.pelatihan.create', compact('kategoris', 'instrukturs'));
    }

    /**
     * Simpan pelatihan baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'instruktur_id' => ['required', 'exists:instrukturs,id'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'kuota' => ['required', 'integer', 'min:1'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'status' => ['required', 'in:Draft,Dibuka,Berjalan,Selesai'],
        ]);

        $alreadyAssigned = Pelatihan::where('instruktur_id', $validated['instruktur_id'])->exists();

        if ($alreadyAssigned) {
            return back()
                ->withInput()
                ->withErrors([
                    'instruktur_id' => 'Instruktur ini sudah menangani pelatihan lain. Satu instruktur hanya dapat memegang satu pelatihan.',
                ]);
        }

        Pelatihan::create($validated);

        return redirect()
            ->route('admin.pelatihan.index')
            ->with('success', 'Data pelatihan berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail pelatihan.
     */
    public function show(Pelatihan $pelatihan)
    {
        $pelatihan->load(['kategori', 'instruktur.user', 'pendaftarans.peserta.user']);

        return view('admin.pelatihan.show', compact('pelatihan'));
    }

    /**
     * Tampilkan form edit pelatihan.
     */
    public function edit(Pelatihan $pelatihan)
    {
        $kategoris = Kategori::orderBy('nama')->get();
        $instrukturs = Instruktur::with('user')->get();

        return view('admin.pelatihan.edit', compact('pelatihan', 'kategoris', 'instrukturs'));
    }

    /**
     * Perbarui data pelatihan di database.
     */
    public function update(Request $request, Pelatihan $pelatihan)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'instruktur_id' => ['required', 'exists:instrukturs,id'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'kuota' => ['required', 'integer', 'min:1'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'status' => ['required', 'in:Draft,Dibuka,Berjalan,Selesai'],
        ]);

        $alreadyAssigned = Pelatihan::where('instruktur_id', $validated['instruktur_id'])
            ->where('id', '!=', $pelatihan->id)
            ->exists();

        if ($alreadyAssigned) {
            return back()
                ->withInput()
                ->withErrors([
                    'instruktur_id' => 'Instruktur ini sudah menangani pelatihan lain. Satu instruktur hanya dapat memegang satu pelatihan.',
                ]);
        }

        $pelatihan->update($validated);

        return redirect()
            ->route('admin.pelatihan.index')
            ->with('success', 'Data pelatihan berhasil diperbarui.');
    }

    /**
     * Hapus data pelatihan dari database.
     */
    public function destroy(Pelatihan $pelatihan)
    {
        if ($pelatihan->pendaftarans()->exists()) {
            return back()->withErrors([
                'judul' => 'Pelatihan tidak dapat dihapus karena sudah memiliki data pendaftaran.',
            ]);
        }

        $pelatihan->delete();

        return redirect()
            ->route('admin.pelatihan.index')
            ->with('success', 'Data pelatihan berhasil dihapus.');
    }

    /**
     * Konfirmasi / perbarui status pendaftaran peserta setelah bayar tunai.
     */
    public function updateStatusPendaftaran(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu,Diterima,Ditolak,Dibatalkan'],
        ]);

        $pelatihan = $pendaftaran->pelatihan;

        if ($validated['status'] === 'Diterima' && $pendaftaran->status !== 'Diterima' && $pelatihan) {
            $jumlahDiterima = Pendaftaran::where('pelatihan_id', $pelatihan->id)
                ->where('status', 'Diterima')
                ->where('id', '!=', $pendaftaran->id)
                ->count();

            if (!is_null($pelatihan->kuota) && $jumlahDiterima >= (int) $pelatihan->kuota) {
                return back()->withErrors([
                    'status' => 'Kuota pelatihan sudah penuh. Tidak dapat menerima peserta tambahan.',
                ]);
            }
        }

        $pendaftaran->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Status pendaftaran peserta berhasil diperbarui menjadi ' . $validated['status'] . '.');
    }
}