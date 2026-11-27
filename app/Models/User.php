<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke Peserta (1 to 1)
    public function peserta()
    {
        return $this->hasOne(Peserta::class, 'user_id');
    }

    // Relasi ke Instruktur (1 to 1)
    public function instruktur()
    {
        return $this->hasOne(Instruktur::class, 'user_id');
    }

    // Halaman awal setelah login, sesuai role
    public function homeRoute(): string
    {
        return match ($this->role) {
            'Admin' => 'admin.kategori.index',
            'Instruktur' => 'instruktur.absensi.index',
            'Peserta' => 'home', // katalog pelatihan
            default => 'login',
        };
    }
}