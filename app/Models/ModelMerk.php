<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelMerk extends Model
{
    protected $table = 'merk';

    protected $fillable = ['nama_merk'];
}