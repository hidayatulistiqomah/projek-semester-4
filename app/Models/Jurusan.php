<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;
    protected $table = 'tbl_jurusan';
    // Primary key
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_jurusan',
        'kode_jurusan'
    ];

    /**
     * Relasi ke tabel mahasiswa (one-to-many)
     */
    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'jurusan_id');
    }

    /**
     * Relasi ke tabel prodi (one-to-many)
     */
    public function prodi()
    {
        return $this->hasMany(Prodi::class, 'jurusan_id');
    }
}