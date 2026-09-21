<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembina extends Model
{
    protected $table = 'pembina';

    protected $primaryKey = 'id_pembina';

    protected $fillable = [
        'nama',
        'nip',
    ];

    public function ekstrakurikuler()
    {
        return $this->hasMany(Ekstrakurikuler::class, 'id_pembina', 'id_pembina');
    }
}