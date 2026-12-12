<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggota';
    protected $primaryKey = 'id_anggota';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['id_anggota', 'ID_JENIS', 'NO_INDUK', 'NAMA_ANGGOTA', 'ALAMAT', 'EMAIL', 'TGL_DAFTAR'];
}
