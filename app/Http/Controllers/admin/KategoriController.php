<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instruktur;
use App\Models\Kategori;
use App\Models\Pelatihan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::with(['pelatihans.instruktur.user'])
            ->withCount('pelatihans')
            ->latest()
            ->paginate();

        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        $instrukturs = Instruktur::with('user')->get();

        return view('admin.kategori.create', compact('instrukturs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategoris,nama'],
            'deskripsi' => ['nullable', 'string'],
            'instruktur_id' => ['required', 'exists:instrukturs,id'],
            'harga' => ['nullable', 'numeric', 'min:0'],
            'kuota' => ['nullable', 'integer', 'min:1'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'after:jam_mulai'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
            'instruktur_id.required' => 'Instruktur pengajar wajib dipilih.',
            'instruktur_id.exists' => 'Instruktur yang dipilih tidak valid.',
        ]);

        $alreadyAssigned = Pelatihan::where('instruktur_id', $validated['instruktur_id'])->exists();

        if ($alreadyAssigned) {
            return back()
                ->withInput()
                ->withErrors([
                    'instruktur_id' => 'Instruktur ini sudah menangani pelatihan lain. Satu instruktur hanya dapat memegang satu pelatihan.',
                ]);
        }

        $tanggalMulai = $validated['tanggal_mulai'] ?? now()->addDays(7)->toDateString();
        $tanggalSelesai = $validated['tanggal_selesai'] ?? now()->addDays(37)->toDateString();
        $jamMulai = $validated['jam_mulai'] ?? '09:00';
        $jamSelesai = $validated['jam_selesai'] ?? '12:00';

        DB::transaction(function () use ($validated, $tanggalMulai, $tanggalSelesai, $jamMulai, $jamSelesai) {
            $kategori = Kategori::create([
                'nama' => $validated['nama_kategori'],
                'slug' => Str::slug($validated['nama_kategori']),
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);

            Pelatihan::create([
                'kategori_id' => $kategori->id,
                'instruktur_id' => $validated['instruktur_id'],
                'judul' => $validated['nama_kategori'],
                'deskripsi' => $validated['deskripsi'] ?? 'Program pelatihan terarah untuk kategori ' . $validated['nama_kategori'] . '.',
                'harga' => $validated['harga'] ?? 0,
                'kuota' => $validated['kuota'] ?? 20,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'status' => 'Dibuka',
            ]);
        });

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori dan program pelatihan berhasil ditambahkan serta langsung dibuka di katalog.');
    }

    public function edit(Kategori $kategori)
    {
        $instrukturs = Instruktur::with('user')->get();
        $pelatihan = $kategori->pelatihans()->first();

        return view('admin.kategori.edit', compact('kategori', 'instrukturs', 'pelatihan'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategoris', 'nama')->ignore($kategori->id),
            ],
            'deskripsi' => ['nullable', 'string'],
            'instruktur_id' => ['required', 'exists:instrukturs,id'],
            'harga' => ['nullable', 'numeric', 'min:0'],
            'kuota' => ['nullable', 'integer', 'min:1'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'jam_selesai' => ['nullable', 'date_format:H:i', 'after:jam_mulai'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
            'instruktur_id.required' => 'Instruktur pengajar wajib dipilih.',
            'instruktur_id.exists' => 'Instruktur yang dipilih tidak valid.',
        ]);

        $pelatihan = $kategori->pelatihans()->first();

        $alreadyAssigned = Pelatihan::where('instruktur_id', $validated['instruktur_id'])
            ->when($pelatihan, function ($query) use ($pelatihan) {
                $query->where('id', '!=', $pelatihan->id);
            })
            ->exists();

        if ($alreadyAssigned) {
            return back()
                ->withInput()
                ->withErrors([
                    'instruktur_id' => 'Instruktur ini sudah menangani pelatihan lain. Satu instruktur hanya dapat memegang satu pelatihan.',
                ]);
        }

        $tanggalMulai = $validated['tanggal_mulai'] ?? ($pelatihan->tanggal_mulai ?? now()->addDays(7)->toDateString());
        $tanggalSelesai = $validated['tanggal_selesai'] ?? ($pelatihan->tanggal_selesai ?? now()->addDays(37)->toDateString());
        $jamMulai = $validated['jam_mulai'] ?? ($pelatihan && $pelatihan->jam_mulai ? substr((string) $pelatihan->jam_mulai, 0, 5) : '09:00');
        $jamSelesai = $validated['jam_selesai'] ?? ($pelatihan && $pelatihan->jam_selesai ? substr((string) $pelatihan->jam_selesai, 0, 5) : '12:00');

        DB::transaction(function () use ($kategori, $pelatihan, $validated, $tanggalMulai, $tanggalSelesai, $jamMulai, $jamSelesai) {
            $kategori->update([
                'nama' => $validated['nama_kategori'],
                'slug' => Str::slug($validated['nama_kategori']),
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);

            $dataPelatihan = [
                'kategori_id' => $kategori->id,
                'instruktur_id' => $validated['instruktur_id'],
                'judul' => $validated['nama_kategori'],
                'deskripsi' => $validated['deskripsi'] ?? 'Program pelatihan terarah untuk kategori ' . $validated['nama_kategori'] . '.',
                'harga' => $validated['harga'] ?? ($pelatihan->harga ?? 0),
                'kuota' => $validated['kuota'] ?? ($pelatihan->kuota ?? 20),
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'status' => 'Dibuka',
            ];

            if ($pelatihan) {
                $pelatihan->update($dataPelatihan);
            } else {
                Pelatihan::create($dataPelatihan);
            }
        });

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori dan program pelatihan berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        try {
            DB::transaction(function () use ($kategori) {
                $kategori->pelatihans()->update(['kategori_id' => null]);
                $kategori->delete();
            });
        } catch (QueryException $e) {
            DB::transaction(function () use ($kategori) {
                foreach ($kategori->pelatihans as $pelatihan) {
                    if (method_exists($pelatihan, 'pendaftarans')) {
                        foreach ($pelatihan->pendaftarans as $pendaftaran) {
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
                        }
                    }
                    $pelatihan->delete();
                }

                $kategori->delete();
            });
        }

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}