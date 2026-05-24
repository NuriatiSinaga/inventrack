<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class supplier extends Model
{
    protected $fillable = [
        'nama_perusahaan',
        'nama_kontak',
        'telepon',
        'email',
        'alamat',
        'image',
    ];
}
