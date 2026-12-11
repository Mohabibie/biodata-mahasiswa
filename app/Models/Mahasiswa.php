<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    //
    protected $fillable = [
        'nim', 'nama', 'jenis_kelamin', 'tempat_lahir',
        'tanggal_lahir', 'prodi', 'email', 'no_hp', 'alamat',
    ];
}
