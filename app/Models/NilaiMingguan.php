<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiMingguan extends Model
{
    use HasFactory;

    protected $table = 'nilai_mingguans';

    protected $fillable = [
        'pendaftaran_id',
        'minggu_ke',
        'nilai_mingguan',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'minggu_ke' => 'integer',
            'nilai_mingguan' => 'float',
        ];
    }

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }
}