<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKriteria extends Model
{
    use HasFactory;

    protected $table = 'sub_kriteria'; // 👈 Tambahkan ini

    protected $fillable = ['kriteria_nama', 'nama', 'poin'];

    public function kos()
    {
        return $this->belongsToMany(Kos::class, 'kos_sub_kriteria');
    }
}