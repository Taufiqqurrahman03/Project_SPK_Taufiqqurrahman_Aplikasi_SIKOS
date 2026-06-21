<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalysisHistory extends Model
{
    use HasFactory;

    protected $table = 'analysis_history';
    protected $fillable = [
        'user_id', 'nama_analisis', 'deskripsi', 'total_bobot',
        'best_kos_id', 'best_kos_name', 'best_score'
    ];

    public function details()
    {
        return $this->hasMany(AnalysisDetail::class, 'analysis_id');
    }

    public function bestKos()
    {
        return $this->belongsTo(Kos::class, 'best_kos_id');
    }
    public function weights()
    {
    return $this->hasMany(\App\Models\KriteriaWeight::class, 'analysis_id');
    }
}