<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans';

    protected $fillable = [
        'peserta_id',
        'pelatihan_id',
        'status',
        'tanggal_daftar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_daftar' => 'date',
        ];
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }

    public function pelatihan()
    {
        return $this->belongsTo(Pelatihan::class, 'pelatihan_id');
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'pendaftaran_id');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'pendaftaran_id')->latestOfMany();
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'pendaftaran_id');
    }

    public function nilai()
    {
        return $this->hasOne(Nilai::class, 'pendaftaran_id');
    }

    public function sertifikat()
    {
        return $this->hasOne(Sertifikat::class, 'pendaftaran_id');
    }

    // teks untuk dropdown: "Nama Peserta — Judul Pelatihan"
    public function getLabelAttribute(): string
    {
        return ($this->peserta->user->name ?? '-') . ' — ' . ($this->pelatihan->judul ?? '-');
    }

    public function nilaiMingguans()
{
    return $this->hasMany(NilaiMingguan::class, 'pendaftaran_id')->orderBy('minggu_ke');
}
}