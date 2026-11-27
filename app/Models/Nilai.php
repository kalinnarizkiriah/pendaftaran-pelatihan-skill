<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilais';

    protected $fillable = [
        'pendaftaran_id',
        'nilai_mingguan',
        'nilai_sikap',
        'nilai_tugas',
        'nilai_akhir',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nilai_mingguan' => 'float',
            'nilai_sikap' => 'float',
            'nilai_tugas' => 'float',
            'nilai_akhir' => 'float',
        ];
    }

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }
}