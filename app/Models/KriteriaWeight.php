<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KriteriaWeight extends Model
{
    protected $table = 'kriteria_weights';
    protected $fillable = ['analysis_id', 'kriteria_id', 'bobot'];

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}