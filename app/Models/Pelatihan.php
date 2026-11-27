<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelatihan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id',
        'instruktur_id',
        'judul',
        'deskripsi',
        'harga',
        'kuota',
        'tanggal_mulai',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function instruktur()
    {
        return $this->belongsTo(Instruktur::class, 'instruktur_id');
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'pelatihan_id');
    }

    // Sesuai ERD: ABSENSIS terhubung ke PENDAFTARANS lewat pendaftaran_id
    public function absensis()
    {
        return $this->hasManyThrough(
            Absensi::class,
            Pendaftaran::class,
            'pelatihan_id',
            'pendaftaran_id',
            'id',
            'id'
        );
    }

    public function nilais()
    {
        return $this->hasManyThrough(
            Nilai::class,
            Pendaftaran::class,
            'pelatihan_id',
            'pendaftaran_id',
            'id',
            'id'
        );
    }
}