<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $fillable = [
        'user_id', 'kategori_id', 'judul', 'deskripsi',
        'lokasi', 'foto', 'status', 'alasan_penolakan',
    ];

    // Daftar status + label + warna badge Bootstrap
    public const STATUS = [
        'menunggu'   => ['label' => 'Menunggu',   'class' => 'st-menunggu'],
        'disetujui'  => ['label' => 'Disetujui',  'class' => 'st-disetujui'],
        'ditugaskan' => ['label' => 'Ditugaskan', 'class' => 'st-ditugaskan'],
        'diproses'   => ['label' => 'Diproses',   'class' => 'st-diproses'],
        'selesai'    => ['label' => 'Selesai',    'class' => 'st-selesai'],
        'ditolak'    => ['label' => 'Ditolak',    'class' => 'st-ditolak'],
    ];

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function penugasan()
    {
        return $this->hasOne(Penugasan::class);
    }

    public function riwayats()
    {
        return $this->hasMany(Riwayat::class)->oldest();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status]['label'] ?? $this->status;
    }

    public function getStatusClassAttribute(): string
    {
        return self::STATUS[$this->status]['class'] ?? 'st-menunggu';
    }

    // Ubah status sekaligus catat ke tabel riwayats
    public function ubahStatus(string $status, ?string $keterangan = null, ?int $userId = null): void
    {
        $this->update(['status' => $status]);

        $this->riwayats()->create([
            'user_id'    => $userId,
            'status'     => $status,
            'keterangan' => $keterangan,
        ]);
    }
}
