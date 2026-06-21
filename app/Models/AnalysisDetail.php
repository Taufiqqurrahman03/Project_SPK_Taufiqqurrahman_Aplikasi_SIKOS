<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalysisDetail extends Model
{
    use HasFactory;

    protected $table = 'analysis_details';

    protected $fillable = [
        'analysis_id',
        'kos_id',
        'q1_weighted_sum',
        'q2_weighted_product',
        'waspas_score',
        'ranking',
        'percentage',
        'normalized_value_1',
        'normalized_value_2',
        'normalized_value_3',
        'normalized_value_4',
        'normalized_value_5',
        'normalized_value_6',
        'normalized_value_7',
    ];

    public function analysis()
    {
        return $this->belongsTo(AnalysisHistory::class, 'analysis_id');
    }

    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }
}