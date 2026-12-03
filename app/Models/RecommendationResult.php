<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecommendationResult extends Model
{
    use HasFactory;

    protected $fillable = ['recommendation_run_id', 'job_id', 'final_score', 'rank'];

    public function run()
    {
        return $this->belongsTo(RecommendationRun::class, 'recommendation_run_id');
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function details()
    {
        return $this->hasMany(RecommendationDetail::class);
    }
}