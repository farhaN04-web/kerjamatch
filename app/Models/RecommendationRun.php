<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecommendationRun extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'total_jobs_evaluated', 'calculated_at'];
    protected function casts(): array {
        return ['calculated_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function results()
    {
        return $this->hasMany(RecommendationResult::class);
    }
}