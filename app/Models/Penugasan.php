<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penugasan extends Model
{
    protected $fillable = [
        'laporan_id', 'petugas_id', 'admin_id',
        'catatan_admin', 'keterangan', 'foto_selesai', 'selesai_at',
    ];

    protected function casts(): array
    {
        return ['selesai_at' => 'datetime'];
    }

    public function laporan() { return $this->belongsTo(Laporan::class); }
    public function petugas() { return $this->belongsTo(User::class, 'petugas_id'); }
    public function admin()   { return $this->belongsTo(User::class, 'admin_id'); }
}
