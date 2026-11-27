<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instruktur extends Model
{
    use HasFactory;

    protected $table = 'instrukturs';

    protected $fillable = [
        'user_id',
        'bio',
        'keahlian',
        'no_telepon',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pelatihans()
    {
        return $this->hasMany(Pelatihan::class, 'instruktur_id');
    }
}