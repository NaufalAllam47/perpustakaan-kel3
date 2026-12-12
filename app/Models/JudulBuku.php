<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JudulBuku extends Model
{
    protected $table = 'judul_buku';
    protected $primaryKey = 'id_judul';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['id_judul', 'ID_PENERBIT', 'ID_KATEGORI', 'ISBN', 'JUDUL', 'TAHUN_TERBIT'];
}
