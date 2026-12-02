<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun contoh (password semuanya: password123)
        User::create(['name' => 'Admin LAPORIN',  'email' => 'admin@laporin.test',   'password' => 'password123', 'role' => 'admin']);
        User::create(['name' => 'Budi Petugas',   'email' => 'petugas@laporin.test', 'password' => 'password123', 'role' => 'petugas', 'phone' => '081200000001']);
        User::create(['name' => 'Siti Warga',     'email' => 'warga@laporin.test',   'password' => 'password123', 'role' => 'masyarakat', 'phone' => '081200000002']);

        $kategori = [
            ['Jalan Berlubang', 'Lubang, retak, atau amblas pada jalan'],
            ['Lampu Jalan Mati', 'Penerangan jalan umum tidak menyala'],
            ['Tempat Sampah Rusak', 'Tempat sampah umum rusak atau hilang'],
            ['Bangku Taman Rusak', 'Bangku atau fasilitas taman rusak'],
            ['Toilet Umum Bermasalah', 'Toilet umum kotor, rusak, atau tidak berfungsi'],
            ['Fasilitas Umum Lainnya', 'Kerusakan fasilitas umum di luar kategori lain'],
        ];

        foreach ($kategori as [$nama, $desk]) {
            Kategori::create(['nama' => $nama, 'deskripsi' => $desk]);
        }
    }
}
