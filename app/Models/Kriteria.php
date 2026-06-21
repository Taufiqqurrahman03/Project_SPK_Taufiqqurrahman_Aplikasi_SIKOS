<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $table = 'kriteria';   // 👈 Tambahkan baris ini

    protected $fillable = [
        'nama', 'tipe', 'deskripsi', 'satuan', 'bobot_default',
        'min_value', 'max_value', 'is_active', 'urutan'
    ];
}