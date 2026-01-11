<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InputDataMahasiswa extends Model
{
    //
    protected $fillable = [
        'Nama',
        'NPM',
        'Nomor_Telepon',
        'Program_Studi',
        'Mata_Kuliah',
        'Jam_Kuliah',
        'Saran/Komentar',
    ];
}
