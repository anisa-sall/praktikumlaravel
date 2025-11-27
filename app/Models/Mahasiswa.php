<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    //kalau hanya menampilkan table secara default itu variable nya $table
    protected $table = 'mahasiswa';

    //karena ada yang mau di insert maka buat proteced lagi dengan variable default $fillable
    protected $fillable = [
        'nim',
        'nama'
    ];
}
