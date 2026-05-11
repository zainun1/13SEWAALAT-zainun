<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelPenyewa extends Model
{
    // 🔥 Nama tabel sesuai migrasi
    protected $table = 'penyewa';

    // 🔥 Primary key
    protected $primaryKey = 'id';

    // 🔥 Kolom yang boleh diisi
    protected $fillable = [
        'nama',
        'username',
        'nohp',
        'password',
        'alamat'
    ];

    // 🔥 Sembunyikan password
    protected $hidden = [
        'password'
    ];

    // 🔥 Aktifkan timestamps
    public $timestamps = true;
}