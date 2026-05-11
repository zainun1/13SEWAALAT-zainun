<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class sewaalatzainun extends Seeder
{
    public function run(): void
    {
        // ================= USER =================
        DB::table('user')->insert([
            [
                'nama' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
            [
                'nama' => 'Petugas',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
            ]
        ]);

        // ================= PENYEWA =================
        DB::table('penyewa')->insert([
            [
                'nama' => 'Rizka',
                'username' => 'rizka',
                'nohp' => '08123456789',
                'password' => Hash::make('123456'),
                'alamat' => 'Medan'
            ]
        ]);

        // ================= KATEGORI =================
        DB::table('kategori')->insert([
            ['nama' => 'Kamera', 'slug' => 'kamera'],
            ['nama' => 'Drone', 'slug' => 'drone'],
            ['nama' => 'Lighting', 'slug' => 'lighting'],
        ]);

        // ================= MERK =================
        DB::table('merk')->insert([
            ['nama' => 'Canon'],
            ['nama' => 'Sony'],
            ['nama' => 'DJI'],
        ]);

        // ================= KONDISI =================
        DB::table('kondisi')->insert([
            ['nama' => 'Baru'],
            ['nama' => 'Bekas'],
        ]);

        // ================= ALAT =================
        DB::table('alat')->insert([
            [
                'nama' => 'Canon EOS 80D',
                'kategori_id' => 1,
                'merk_id' => 1,
                'kondisi_id' => 1,
                'stok' => 5,
                'harga' => 150000,
                'deskripsi' => 'Kamera DSLR untuk fotografi profesional'
            ],
            [
                'nama' => 'DJI Mavic Air',
                'kategori_id' => 2,
                'merk_id' => 3,
                'kondisi_id' => 1,
                'stok' => 3,
                'harga' => 300000,
                'deskripsi' => 'Drone untuk videografi udara'
            ]
        ]);

        // ================= DENDA =================
        DB::table('denda')->insert([
            [
                'nama' => 'Terlambat',
                'jumlah' => 50000
            ]
        ]);

        // ================= ARTIKEL =================
        DB::table('artikel')->insert([
            [
                'judul' => 'Sewa Kamera Murah',
                'slug' => 'sewa-kamera-murah',
                'isi' => 'Kami menyediakan kamera terbaik dengan harga terjangkau.',
                'gambar' => null,
                'kategori_id' => 1
            ],
            [
                'judul' => 'Sewa Drone Profesional',
                'slug' => 'sewa-drone',
                'isi' => 'Drone untuk kebutuhan fotografi dan videografi.',
                'gambar' => null,
                'kategori_id' => 2
            ]
        ]);

        // ================= KOMENTAR =================
        DB::table('komentar')->insert([
            [
                'artikel_id' => 1,
                'nama' => 'Zainun',
                'komentar' => 'Artikel sangat membantu!'
            ]
        ]);
    }
}