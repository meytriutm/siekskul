<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    protected $table = 'ekstrakurikuler';

    protected $primaryKey = 'id_ekskul';

    protected $fillable = [
        'nama_ekskul',
        'id_pembina',
    ];

    public function anggota()
    {
        return $this->hasMany(Anggota::class, 'id_ekskul', 'id_ekskul');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_ekskul', 'id_ekskul');
    }

    public function pembina()
    {
        return $this->belongsTo(Pembina::class, 'id_pembina', 'id_pembina');
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_ekskul', 'id_ekskul');
    }
}