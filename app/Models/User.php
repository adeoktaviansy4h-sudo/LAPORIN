<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'phone'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // otomatis di-hash saat disimpan
        ];
    }

    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }

    public function penugasans()
    {
        return $this->hasMany(Penugasan::class, 'petugas_id');
    }

    public function isAdmin(): bool      { return $this->role === 'admin'; }
    public function isPetugas(): bool    { return $this->role === 'petugas'; }
    public function isMasyarakat(): bool { return $this->role === 'masyarakat'; }
}
