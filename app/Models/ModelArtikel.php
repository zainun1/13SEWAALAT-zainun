<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelArtikel extends Model
{
    protected $table = 'artikels'; // sesuaikan nama tabel

    protected $fillable = [
        'judul',
        'isi',
        'gambar',
        'kategori_id',
        'tag'
    ];
}