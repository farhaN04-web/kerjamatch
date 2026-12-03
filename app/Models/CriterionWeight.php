<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CriterionWeight extends Model
{
    use HasFactory;

    protected $fillable = ['criterion_id', 'weight', 'normalized_weight'];

    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }
}