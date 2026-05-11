<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori'; // nama tabel di database

    protected $fillable = [
        'namakategori',
        'deskripsi',
        'slug'
    ];
}