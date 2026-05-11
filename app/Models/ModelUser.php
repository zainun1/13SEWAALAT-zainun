<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelUser extends Model
{
    protected $table = 'user'; // sesuaikan dengan database kamu

 protected $fillable = [
    'nama',
    'username',
    'password',
    'role'
];
}