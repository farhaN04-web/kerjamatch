<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecommendationDetail extends Model
{
    use HasFactory;

    protected $fillable = ['recommendation_result_id', 'criterion_id', 'raw_value', 'utility_value', 'weighted_score'];

    public function result()
    {
        return $this->belongsTo(RecommendationResult::class, 'recommendation_result_id');
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }
}