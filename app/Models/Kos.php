<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kos extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kos';
    protected $fillable = [
        'user_id', 'nama', 'deskripsi', 'alamat', 'latitude', 'longitude',
        'harga_sewa', 'jarak_kampus', 'ukuran_kamar',
        'fasilitas_score', 'keamanan_score', 'wifi_score', 'fleksibilitas_score',
        'image_path', 'kontak_pemilik', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function subKriterias()
{
    return $this->belongsToMany(SubKriteria::class, 'kos_sub_kriteria');
}
}